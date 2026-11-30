<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/includes/mailer.php';
require_admin();

$pdo = db();
$msg = '';
$msgType = 'success';

function email_recipients(PDO $pdo): array
{
    $people = [];
    $push = static function (array &$people, string $email, string $name, string $source): void {
        $email = strtolower(trim($email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return;
        }
        if (!isset($people[$email])) {
            $people[$email] = ['email' => $email, 'name' => trim($name), 'sources' => []];
        }
        if ($name !== '' && $people[$email]['name'] === '') {
            $people[$email]['name'] = trim($name);
        }
        if (!in_array($source, $people[$email]['sources'], true)) {
            $people[$email]['sources'][] = $source;
        }
    };

    try {
        foreach ($pdo->query('SELECT full_name, email FROM contacts ORDER BY created_at DESC') as $row) {
            $push($people, (string)$row['email'], (string)$row['full_name'], 'Enquiry');
        }
    } catch (Throwable $e) {
    }
    try {
        foreach ($pdo->query('SELECT full_name, email FROM inspections ORDER BY created_at DESC') as $row) {
            $push($people, (string)$row['email'], (string)$row['full_name'], 'Inspection');
        }
    } catch (Throwable $e) {
    }
    try {
        foreach ($pdo->query("SELECT owner_name, owner_email FROM properties WHERE owner_email IS NOT NULL AND owner_email <> '' ORDER BY created_at DESC") as $row) {
            $push($people, (string)$row['owner_email'], (string)($row['owner_name'] ?? ''), 'Property owner');
        }
    } catch (Throwable $e) {
    }

    $list = array_values($people);
    usort($list, static fn(array $a, array $b): int => strcasecmp($a['name'] !== '' ? $a['name'] : $a['email'], $b['name'] !== '' ? $b['name'] : $b['email']));
    return $list;
}

function collect_outgoing_recipients(array $directory): array
{
    $found = [];
    $add = static function (array &$found, string $email, string $name): void {
        $email = strtolower(trim($email));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return;
        }
        $found[$email] = ['email' => $email, 'name' => trim($name)];
    };

    $manual = (string)($_POST['manual_email'] ?? '');
    $manualName = trim((string)($_POST['manual_name'] ?? ''));
    foreach (preg_split('/[,\s;]+/', $manual) ?: [] as $piece) {
        if ($piece !== '') {
            $add($found, $piece, $manualName);
        }
    }

    $byEmail = [];
    foreach ($directory as $person) {
        $byEmail[$person['email']] = $person['name'];
    }
    foreach ((array)($_POST['selected'] ?? []) as $email) {
        $email = strtolower(trim((string)$email));
        $add($found, $email, $byEmail[$email] ?? '');
    }
    return array_values($found);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf'] ?? null);
    $action = (string)($_POST['action'] ?? '');
    $subject = trim((string)($_POST['subject'] ?? ''));
    $body = trim((string)($_POST['body'] ?? ''));
    $templateId = (int)($_POST['template_id'] ?? 0);

    if ($action === 'save_template') {
        if ($subject === '' || $body === '') {
            $msg = 'Add a subject and a message before saving the template.';
            $msgType = 'danger';
        } elseif ($templateId > 0) {
            $upd = $pdo->prepare('UPDATE email_templates SET subject=?, body=? WHERE id=?');
            $upd->execute([$subject, $body, $templateId]);
            $msg = 'Template saved. You can keep editing it or send it now.';
        } else {
            $name = trim((string)($_POST['template_name'] ?? ''));
            if ($name === '') {
                $msg = 'Name the new template before saving it.';
                $msgType = 'danger';
            } else {
                $ins = $pdo->prepare('INSERT INTO email_templates (name, subject, body) VALUES (?,?,?)');
                $ins->execute([$name, $subject, $body]);
                $templateId = (int)$pdo->lastInsertId();
                $msg = 'Template “' . $name . '” was added.';
            }
        }
    } elseif ($action === 'send') {
        if ($subject === '' || $body === '') {
            $msg = 'Add a subject and a message before sending.';
            $msgType = 'danger';
        } else {
            $directory = email_recipients($pdo);
            $recipients = collect_outgoing_recipients($directory);
            if ($recipients === []) {
                $msg = 'Choose at least one person, or type an email address.';
                $msgType = 'danger';
            } elseif (count($recipients) > 40) {
                $msg = 'Send to 40 people or fewer at a time.';
                $msgType = 'danger';
            } else {
                $log = $pdo->prepare('INSERT INTO email_messages (template_id, recipient_name, recipient_email, subject, body, status, error_message, sent_by) VALUES (?,?,?,?,?,?,?,?)');
                $sent = 0;
                $failed = 0;
                foreach ($recipients as $person) {
                    $personalSubject = candiv_apply_tokens($subject, $person['name'], $person['email']);
                    $error = candiv_send_email($person['email'], $person['name'], $personalSubject, $body);
                    $ok = $error === null;
                    $log->execute([
                        $templateId > 0 ? $templateId : null,
                        $person['name'] !== '' ? $person['name'] : null,
                        $person['email'],
                        $personalSubject,
                        candiv_apply_tokens($body, $person['name'], $person['email']),
                        $ok ? 'sent' : 'failed',
                        $ok ? null : mb_substr($error, 0, 250),
                        $_SESSION['admin_id'] ?? null,
                    ]);
                    if ($ok) {
                        $sent++;
                    } else {
                        $failed++;
                    }
                }
                if ($failed === 0) {
                    $msg = $sent === 1 ? 'Email sent.' : $sent . ' emails sent.';
                } elseif ($sent === 0) {
                    $msg = 'The message could not be sent. The mail server did not accept it. The attempt is saved below.';
                    $msgType = 'danger';
                } else {
                    $msg = $sent . ' sent, ' . $failed . ' could not be delivered. See the log below.';
                    $msgType = 'danger';
                }
            }
        }
    }
}

$templates = $pdo->query('SELECT id, name, subject, body FROM email_templates ORDER BY name ASC')->fetchAll();
$directory = email_recipients($pdo);
$history = $pdo->query('SELECT recipient_name, recipient_email, subject, status, error_message, created_at FROM email_messages ORDER BY id DESC LIMIT 30')->fetchAll();

$selectedTemplate = $templateId ?? (int)($templates[0]['id'] ?? 0);
$draftSubject = $subject ?? '';
$draftBody = $body ?? '';
if ($draftSubject === '' && $draftBody === '' && $templates) {
    foreach ($templates as $template) {
        if ((int)$template['id'] === $selectedTemplate) {
            $draftSubject = $template['subject'];
            $draftBody = $template['body'];
            break;
        }
    }
}

$currentPage = 'emails';
$pageTitle = 'Email Center';
require_once __DIR__ . '/includes/header.php';
?>

<section class="view active" id="view-emails">
  <div class="page-head">
    <div>
      <h1>Email Center</h1>
      <p>Write a message, or start from a template, then send it to one person or a group. Every email carries the CANDIV logo and company details.</p>
    </div>
  </div>

  <?php if ($msg !== ''): ?>
    <div class="alert d-flex align-items-center mb-4 border-0" style="<?= $msgType === 'success' ? 'background:var(--green-soft);color:var(--green);' : 'background:var(--error-soft);color:var(--error);' ?>border-radius:0;">
      <i class="bi <?= $msgType === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' ?> me-2"></i>
      <div><?= h($msg) ?></div>
    </div>
  <?php endif; ?>

  <form method="post" id="emailCenterForm">
    <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
    <div class="row g-4">
      <div class="col-xl-7">
        <div class="card-box mb-4">
          <div class="card-box-head">
            <h2><i class="bi bi-envelope-paper"></i> Message</h2>
            <span class="head-sub">Use {{name}} and {{email}} where the person’s details should appear</span>
          </div>
          <div class="card-box-body">
            <div class="row g-3 mb-3">
              <div class="col-md-7">
                <label class="form-label" for="templateId">Template</label>
                <select class="form-select" id="templateId" name="template_id">
                  <option value="0">Write without a template</option>
                  <?php foreach ($templates as $template): ?>
                    <option value="<?= (int)$template['id'] ?>" <?= (int)$template['id'] === $selectedTemplate ? 'selected' : '' ?>><?= h($template['name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-5" id="newTemplateNameWrap" <?= $selectedTemplate > 0 ? 'hidden' : '' ?>>
                <label class="form-label" for="templateName">New template name</label>
                <input type="text" class="form-control" id="templateName" name="template_name" maxlength="120" placeholder="e.g. Viewing reminder">
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label" for="emailSubject">Subject</label>
              <input type="text" class="form-control" id="emailSubject" name="subject" maxlength="255" required value="<?= h($draftSubject) ?>">
            </div>
            <div class="mb-3">
              <label class="form-label" for="emailBody">Message</label>
              <textarea class="form-control" id="emailBody" name="body" rows="12" required><?= h($draftBody) ?></textarea>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <button type="submit" class="btn btn-gold" name="action" value="send">
                <i class="bi bi-send-fill"></i> Send email
              </button>
              <button type="submit" class="btn btn-navy" name="action" value="save_template">
                <i class="bi bi-save"></i> Save template
              </button>
            </div>
          </div>
        </div>

        <div class="card-box">
          <div class="card-box-head">
            <h2><i class="bi bi-people"></i> Recipients</h2>
            <span class="head-sub"><?= count($directory) ?> saved contacts</span>
          </div>
          <div class="card-box-body">
            <div class="row g-3 mb-3">
              <div class="col-md-5">
                <label class="form-label" for="manualName">Name</label>
                <input type="text" class="form-control" id="manualName" name="manual_name" maxlength="140" placeholder="Optional">
              </div>
              <div class="col-md-7">
                <label class="form-label" for="manualEmail">Email address</label>
                <input type="text" class="form-control" id="manualEmail" name="manual_email" placeholder="name@example.com">
              </div>
            </div>
            <?php if ($directory): ?>
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="form-label mb-0">Or choose from enquiries, inspections, and owners</span>
                <button type="button" class="btn btn-ghost btn-xs" id="toggleRecipients">Select all</button>
              </div>
              <div style="max-height:280px;overflow:auto;border:1px solid var(--hairline);">
                <?php foreach ($directory as $person): ?>
                  <label class="d-flex align-items-start gap-2 px-3 py-2 border-bottom" style="border-color:var(--hairline-soft)!important;cursor:pointer;">
                    <input class="form-check-input mt-1 recipient-check" type="checkbox" name="selected[]" value="<?= h($person['email']) ?>">
                    <span>
                      <span class="d-block" style="color:var(--navy);font-weight:600;"><?= h($person['name'] !== '' ? $person['name'] : $person['email']) ?></span>
                      <span class="d-block small text-muted"><?= h($person['email']) ?> · <?= h(implode(', ', $person['sources'])) ?></span>
                    </span>
                  </label>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <p class="text-muted mb-0">No saved contacts yet. Type an email address above.</p>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="col-xl-5">
        <div class="card-box">
          <div class="card-box-head">
            <h2><i class="bi bi-eye"></i> How the email will look</h2>
          </div>
          <div class="card-box-body" style="background:var(--cream);">
            <div id="emailPreview" style="max-width:460px;margin:0 auto;background:#fdfbf6;border:1px solid var(--hairline);">
              <div style="background:#071722;text-align:center;padding:22px 16px;">
                <img src="../img/candivlogo.png" alt="CANDIV Real Estate" style="width:240px;max-width:88%;height:auto;">
              </div>
              <div style="height:4px;background:#d6b46a;"></div>
              <div id="emailPreviewBody" style="padding:22px 20px;font-family:Georgia,serif;font-size:15px;line-height:1.7;color:#17242d;"></div>
              <div style="background:#071722;color:#f6efe0;padding:16px 20px;font-family:'DM Sans',sans-serif;font-size:12px;line-height:1.6;">
                <div style="font-family:'Cormorant Garamond',serif;letter-spacing:.14em;color:#e2c888;margin-bottom:6px;">CANDIV REAL ESTATE</div>
                <div>Owerri, Imo State, Nigeria</div>
                <div>+234 707 146 0320</div>
                <div>candivgroup@gmail.com</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>

  <div class="card-box mt-4">
    <div class="card-box-head">
      <h2><i class="bi bi-clock-history"></i> Recent emails</h2>
    </div>
    <div class="table-responsive">
      <table class="table table-clean mb-0">
        <thead>
          <tr>
            <th>When</th>
            <th>To</th>
            <th>Subject</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$history): ?>
            <tr class="row-empty"><td colspan="4" class="text-muted">No emails sent yet.</td></tr>
          <?php else: ?>
            <?php foreach ($history as $row): ?>
              <tr>
                <td data-label="When"><?= h(date('d M Y, H:i', strtotime((string)$row['created_at']))) ?></td>
                <td data-label="To">
                  <span class="cell-strong"><?= h($row['recipient_name'] ?: $row['recipient_email']) ?></span>
                  <span class="cell-sub"><?= h($row['recipient_email']) ?></span>
                </td>
                <td data-label="Subject"><?= h($row['subject']) ?></td>
                <td data-label="Status">
                  <?php if ($row['status'] === 'sent'): ?>
                    <span class="status status-active">Sent</span>
                  <?php else: ?>
                    <span class="status status-archived">Not sent</span>
                    <?php if (!empty($row['error_message'])): ?>
                      <span class="cell-sub"><?= h($row['error_message']) ?></span>
                    <?php endif; ?>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<script>
(function () {
  var templates = <?= json_encode($templates, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
  var select = document.getElementById('templateId');
  var subject = document.getElementById('emailSubject');
  var body = document.getElementById('emailBody');
  var nameWrap = document.getElementById('newTemplateNameWrap');
  var preview = document.getElementById('emailPreviewBody');

  function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, function (char) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char];
    });
  }

  function renderPreview() {
    var text = body.value.replace(/\{\{name\}\}/g, 'there').replace(/\{\{email\}\}/g, 'name@example.com');
    var parts = text.split(/\r\n|\n|\r/);
    preview.innerHTML = parts.map(function (line) {
      var trimmed = line.trim();
      if (!trimmed) return '<div style="height:12px"></div>';
      return '<p style="margin:0 0 14px">' + escapeHtml(trimmed) + '</p>';
    }).join('');
  }

  select.addEventListener('change', function () {
    var id = select.value;
    nameWrap.hidden = id !== '0';
    var match = templates.find(function (item) { return String(item.id) === id; });
    if (match) {
      subject.value = match.subject;
      body.value = match.body;
    }
    renderPreview();
  });

  subject.addEventListener('input', renderPreview);
  body.addEventListener('input', renderPreview);
  renderPreview();

  var toggle = document.getElementById('toggleRecipients');
  if (toggle) {
    toggle.addEventListener('click', function () {
      var boxes = document.querySelectorAll('.recipient-check');
      var check = Array.prototype.some.call(boxes, function (box) { return !box.checked; });
      boxes.forEach(function (box) { box.checked = check; });
      toggle.textContent = check ? 'Clear all' : 'Select all';
    });
  }
})();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
