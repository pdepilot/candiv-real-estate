<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_admin();

$pdo = db();
$msg = '';
$errorMsg = '';

// 1. CSV EXPORT HANDLER
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="candiv-enquiries-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID', 'Client Name', 'Phone', 'Email', 'Enquiry Type', 'Preferred Location', 'Min Budget (NGN)', 'Max Budget (NGN)', 'Message', 'Status', 'IP Address', 'Date Submitted']);

    $stmt = $pdo->query("SELECT id, full_name, phone, email, enquiry_type, preferred_location, min_budget, max_budget, message, status, ip_address, created_at FROM contacts ORDER BY created_at DESC");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($out, [
            $row['id'],
            $row['full_name'],
            $row['phone'],
            $row['email'],
            $row['enquiry_type'],
            $row['preferred_location'] ?? 'Not Specified',
            $row['min_budget'] !== null ? number_format((float)$row['min_budget'], 2) : '',
            $row['max_budget'] !== null ? number_format((float)$row['max_budget'], 2) : '',
            $row['message'],
            ucfirst($row['status']),
            $row['ip_address'] ?? '',
            $row['created_at']
        ]);
    }
    fclose($out);
    exit;
}

// 2. POST ACTIONS (SINGLE & BULK)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf'] ?? null);
    $action = trim((string)($_POST['action'] ?? 'status'));

    if ($action === 'status') {
        $id = (int)($_POST['id'] ?? 0);
        $st = trim((string)($_POST['status'] ?? ''));
        if ($id > 0 && in_array($st, ['new', 'contacted', 'closed', 'spam'], true)) {
            $s = $pdo->prepare('UPDATE contacts SET status=? WHERE id=?');
            $s->execute([$st, $id]);
            $msg = 'Enquiry #' . $id . ' status updated to "' . ucfirst($st) . '".';
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $s = $pdo->prepare('DELETE FROM contacts WHERE id=?');
            $s->execute([$id]);
            $msg = 'Enquiry #' . $id . ' has been permanently deleted.';
        }
    } elseif ($action === 'bulk_status') {
        $ids = $_POST['ids'] ?? [];
        $st = trim((string)($_POST['status'] ?? ''));
        if (is_array($ids) && !empty($ids) && in_array($st, ['new', 'contacted', 'closed', 'spam'], true)) {
            $cleanIds = array_map('intval', $ids);
            $inClause = implode(',', array_fill(0, count($cleanIds), '?'));
            $s = $pdo->prepare("UPDATE contacts SET status=? WHERE id IN ($inClause)");
            $s->execute(array_merge([$st], $cleanIds));
            $msg = count($cleanIds) . ' enquiries successfully marked as "' . ucfirst($st) . '".';
        }
    } elseif ($action === 'bulk_delete') {
        $ids = $_POST['ids'] ?? [];
        if (is_array($ids) && !empty($ids)) {
            $cleanIds = array_map('intval', $ids);
            $inClause = implode(',', array_fill(0, count($cleanIds), '?'));
            $s = $pdo->prepare("DELETE FROM contacts WHERE id IN ($inClause)");
            $s->execute($cleanIds);
            $msg = count($cleanIds) . ' enquiries permanently deleted.';
        }
    }
}

// 3. STATISTICAL TOTALS
$stats = [
    'total'     => (int)$pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn(),
    'new'       => (int)$pdo->query("SELECT COUNT(*) FROM contacts WHERE status='new'")->fetchColumn(),
    'contacted' => (int)$pdo->query("SELECT COUNT(*) FROM contacts WHERE status='contacted'")->fetchColumn(),
    'closed'    => (int)$pdo->query("SELECT COUNT(*) FROM contacts WHERE status='closed'")->fetchColumn(),
    'spam'      => (int)$pdo->query("SELECT COUNT(*) FROM contacts WHERE status='spam'")->fetchColumn(),
];

// 4. FILTERING & QUERY BUILDING
$filterStatus = trim((string)($_GET['status'] ?? ''));
$filterType = trim((string)($_GET['type'] ?? ''));
$search = trim((string)($_GET['q'] ?? ''));

$sql = "SELECT * FROM contacts WHERE 1=1";
$params = [];

if ($filterStatus !== '' && in_array($filterStatus, ['new', 'contacted', 'closed', 'spam'], true)) {
    $sql .= " AND status=?";
    $params[] = $filterStatus;
}

if ($filterType !== '') {
    $sql .= " AND enquiry_type=?";
    $params[] = $filterType;
}

if ($search !== '') {
    $sql .= " AND (full_name LIKE ? OR phone LIKE ? OR email LIKE ? OR preferred_location LIKE ? OR message LIKE ?)";
    $term = "%$search%";
    $params = array_merge($params, [$term, $term, $term, $term, $term]);
}

$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// Distinct enquiry types for filter dropdown
$enquiryTypes = $pdo->query("SELECT DISTINCT enquiry_type FROM contacts WHERE enquiry_type IS NOT NULL AND enquiry_type != '' ORDER BY enquiry_type ASC")->fetchAll(PDO::FETCH_COLUMN);

$currentPage = 'contacts';
$pageTitle = 'Website Enquiries & Leads';

require_once __DIR__ . '/includes/header.php';
?>

<section class="view active" id="view-contacts">
  <!-- PAGE HEADER -->
  <div class="page-head">
    <div>
      <h1>Website Enquiries & Leads</h1>
      <p>Track client inquiries, consultation requests, budget ranges, and customer communication history.</p>
    </div>
    <div class="page-head-actions">
      <a href="admin-contacts?export=csv" class="btn btn-ghost" title="Export all enquiries to CSV spreadsheet">
        <i class="bi bi-file-earmark-spreadsheet text-success"></i> Export CSV
      </a>
      <a href="../contact" target="_blank" class="btn btn-ghost" title="View frontend contact page">
        <i class="bi bi-box-arrow-up-right"></i> Open Public Contact Form
      </a>
    </div>
  </div>

  <!-- ALERTS -->
  <?php if (!empty($msg)): ?>
    <div class="alert alert-success d-flex align-items-center mb-4 border-0 shadow-sm" style="background:var(--green-soft);color:var(--green);border-left:4px solid var(--green)!important;border-radius:0;">
      <i class="bi bi-check-circle-fill me-2 fs-5"></i>
      <div><?= h($msg) ?></div>
    </div>
  <?php endif; ?>

  <?php if (!empty($errorMsg)): ?>
    <div class="alert alert-danger d-flex align-items-center mb-4 border-0 shadow-sm" style="background:var(--error-soft);color:var(--error);border-left:4px solid var(--error)!important;border-radius:0;">
      <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
      <div><?= h($errorMsg) ?></div>
    </div>
  <?php endif; ?>

  <!-- STATS GRID -->
  <div class="stat-grid mb-4">
    <!-- TOTAL ENQUIRIES -->
    <div class="stat-card">
      <div class="stat-card-top">
        <span class="stat-icon"><i class="bi bi-inbox-fill"></i></span>
        <span class="stat-tag">Total Leads</span>
      </div>
      <span class="stat-value"><?= number_format($stats['total']) ?></span>
      <span class="stat-label">Total Inquiries</span>
      <span class="stat-foot"><i class="bi bi-archive"></i> Cumulative customer leads</span>
    </div>

    <!-- NEW / UNREAD -->
    <div class="stat-card">
      <div class="stat-card-top">
        <span class="stat-icon gold"><i class="bi bi-bell-fill"></i></span>
        <span class="stat-tag" style="background:var(--gold-pale);color:var(--gold);font-weight:700;">Action Required</span>
      </div>
      <span class="stat-value text-warning" style="color:var(--gold)!important;"><?= number_format($stats['new']) ?></span>
      <span class="stat-label">New / Pending</span>
      <span class="stat-foot"><i class="bi bi-clock-history"></i> Awaiting advisory follow-up</span>
    </div>

    <!-- CONTACTED / IN PROGRESS -->
    <div class="stat-card">
      <div class="stat-card-top">
        <span class="stat-icon"><i class="bi bi-chat-dots-fill"></i></span>
        <span class="stat-tag">In Follow-Up</span>
      </div>
      <span class="stat-value"><?= number_format($stats['contacted']) ?></span>
      <span class="stat-label">Client Contacted</span>
      <span class="stat-foot"><i class="bi bi-telephone-outbound"></i> Active consultations</span>
    </div>

    <!-- CLOSED / CONVERTED -->
    <div class="stat-card">
      <div class="stat-card-top">
        <span class="stat-icon" style="background:var(--green-soft);color:var(--green);"><i class="bi bi-check-circle-fill"></i></span>
        <span class="stat-tag" style="background:var(--green-soft);color:var(--green);">Completed</span>
      </div>
      <span class="stat-value" style="color:var(--green)!important;"><?= number_format($stats['closed']) ?></span>
      <span class="stat-label">Closed / Converted</span>
      <span class="stat-foot"><i class="bi bi-shield-check"></i> Resolved lead requests</span>
    </div>
  </div>

  <!-- BULK ACTION BAR -->
  <div id="bulkActionBar" class="card-box mb-3 d-none" style="background:var(--navy);color:#fff;padding:14px 20px;border-left:4px solid var(--gold);">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-check-square-fill text-warning fs-5"></i>
        <span><strong id="selectedCountBadge">0</strong> enquiries selected</span>
      </div>
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <button type="button" class="btn btn-ghost btn-sm" style="color:#fff;border-color:rgba(255,255,255,.3);" onclick="executeBulkAction('contacted')">
          <i class="bi bi-check2"></i> Mark Contacted
        </button>
        <button type="button" class="btn btn-ghost btn-sm" style="color:#fff;border-color:rgba(255,255,255,.3);" onclick="executeBulkAction('closed')">
          <i class="bi bi-check2-all"></i> Mark Closed
        </button>
        <button type="button" class="btn btn-ghost btn-sm" style="color:#fff;border-color:rgba(255,255,255,.3);" onclick="executeBulkAction('spam')">
          <i class="bi bi-slash-circle"></i> Mark Spam
        </button>
        <button type="button" class="btn btn-sm btn-danger" onclick="executeBulkDelete()">
          <i class="bi bi-trash"></i> Delete Selected
        </button>
        <button type="button" class="btn btn-ghost btn-sm text-white-50" id="clearSelectionBtn">
          Clear
        </button>
      </div>
    </div>
  </div>

  <!-- MAIN CARD BOX -->
  <div class="card-box">
    <!-- TOOLBAR & FILTERS -->
    <div class="toolbar flex-wrap gap-3">
      <div class="search-box">
        <i class="bi bi-search"></i>
        <label class="visually-hidden" for="tableSearch">Search enquiries</label>
        <input type="search" id="tableSearch" value="<?= h($search) ?>" placeholder="Search client name, phone, email, location, message..." />
      </div>

      <div class="d-flex align-items-center gap-2 flex-wrap">
        <!-- STATUS FILTER -->
        <label class="visually-hidden" for="statusFilter">Filter by status</label>
        <select class="filter-select" id="statusFilter">
          <option value="">All Statuses (<?= $stats['total'] ?>)</option>
          <option value="new" <?= $filterStatus === 'new' ? 'selected' : '' ?>>New / Unread (<?= $stats['new'] ?>)</option>
          <option value="contacted" <?= $filterStatus === 'contacted' ? 'selected' : '' ?>>Contacted (<?= $stats['contacted'] ?>)</option>
          <option value="closed" <?= $filterStatus === 'closed' ? 'selected' : '' ?>>Closed (<?= $stats['closed'] ?>)</option>
          <option value="spam" <?= $filterStatus === 'spam' ? 'selected' : '' ?>>Spam (<?= $stats['spam'] ?>)</option>
        </select>

        <!-- ENQUIRY TYPE FILTER -->
        <label class="visually-hidden" for="typeFilter">Filter by type</label>
        <select class="filter-select" id="typeFilter">
          <option value="">All Enquiry Types</option>
          <?php foreach ($enquiryTypes as $et): ?>
            <option value="<?= h($et) ?>" <?= $filterType === $et ? 'selected' : '' ?>><?= h($et) ?></option>
          <?php endforeach; ?>
        </select>

        <?php if ($filterStatus !== '' || $filterType !== '' || $search !== ''): ?>
          <a href="admin-contacts" class="btn btn-ghost btn-sm" title="Clear all active filters">
            <i class="bi bi-x-circle"></i> Reset
          </a>
        <?php endif; ?>
      </div>

      <span class="toolbar-count ms-auto">
        <strong id="itemCount"><?= count($rows) ?></strong> enquiries found
      </span>
    </div>

    <!-- TABLE -->
    <div class="table-responsive">
      <table class="table-clean" id="dataTable">
        <thead>
          <tr>
            <th scope="col" style="width:36px;">
              <input type="checkbox" id="selectAllCheckbox" title="Select all enquiries" class="form-check-input" style="cursor:pointer;">
            </th>
            <th scope="col">Client Details</th>
            <th scope="col">Enquiry Type</th>
            <th scope="col">Location & Budget</th>
            <th scope="col">Message Content</th>
            <th scope="col">Date Submitted</th>
            <th scope="col">Status</th>
            <th scope="col" class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rows)): ?>
            <tr class="row-empty">
              <td colspan="8" class="text-center py-5 text-muted">
                <i class="bi bi-inbox d-block fs-2 mb-2 text-warning"></i>
                No enquiries found matching your criteria. Messages sent through the website will appear here in real time.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($rows as $r): ?>
              <?php
                $st = strtolower($r['status']);
                $cClass = 'status-pending';
                if ($st === 'contacted') $cClass = 'status-contacted';
                elseif ($st === 'closed') $cClass = 'status-closed';
                elseif ($st === 'spam') $cClass = 'status-spam';

                // Format phone for WhatsApp
                $cleanPhone = preg_replace('/[^0-9]/', '', (string)$r['phone']);
                if (str_starts_with($cleanPhone, '0') && strlen($cleanPhone) === 11) {
                    $cleanPhone = '234' . substr($cleanPhone, 1);
                }
                $waText = urlencode("Hello " . $r['full_name'] . ", this is CANDIV Real Estate following up on your enquiry regarding " . $r['enquiry_type'] . ".");
                $waLink = "https://wa.me/{$cleanPhone}?text={$waText}";

                // Initials for avatar
                $parts = explode(' ', trim($r['full_name']));
                $initials = strtoupper(substr($parts[0] ?? 'C', 0, 1) . substr($parts[1] ?? '', 0, 1));
                if (strlen($initials) === 1) $initials .= strtoupper(substr($parts[0] ?? 'C', 1, 1));
              ?>
              <tr data-status="<?= h($st) ?>" data-type="<?= h($r['enquiry_type']) ?>" id="contact-row-<?= $r['id'] ?>">
                <td>
                  <input type="checkbox" class="row-checkbox form-check-input" value="<?= $r['id'] ?>" style="cursor:pointer;">
                </td>
                <td>
                  <div class="cell-person">
                    <span class="avatar <?= $st === 'new' ? 'gold' : '' ?>"><?= h($initials) ?></span>
                    <div>
                      <span class="cell-strong d-flex align-items-center gap-1">
                        <?= h($r['full_name']) ?>
                        <?php if ($st === 'new'): ?>
                          <span class="badge bg-warning text-dark" style="font-size:9.5px;padding:2px 6px;">NEW</span>
                        <?php endif; ?>
                      </span>
                      <span class="cell-sub">
                        <a href="tel:<?= h($r['phone']) ?>" title="Call client"><i class="bi bi-telephone-fill me-1 text-muted"></i><?= h($r['phone']) ?></a><br>
                        <a href="mailto:<?= h($r['email']) ?>" title="Email client"><i class="bi bi-envelope-fill me-1 text-muted"></i><?= h($r['email']) ?></a>
                      </span>
                    </div>
                  </div>
                </td>
                <td>
                  <span class="badge bg-light text-dark border text-capitalize" style="font-size:11.5px;font-weight:600;padding:5px 9px;">
                    <i class="bi bi-tag-fill me-1 text-warning"></i><?= h($r['enquiry_type']) ?>
                  </span>
                </td>
                <td>
                  <div class="d-flex flex-column gap-1">
                    <span class="cell-sub"><i class="bi bi-geo-alt-fill text-muted me-1"></i><?= h($r['preferred_location'] ?: 'Not Specified') ?></span>
                    <?php if ($r['min_budget'] !== null || $r['max_budget'] !== null): ?>
                      <span class="cell-mono small" style="color:var(--navy);font-weight:600;">
                        ₦<?= ($r['min_budget'] !== null ? number_format((float)$r['min_budget']) : '0') ?> &ndash;
                        ₦<?= ($r['max_budget'] !== null ? number_format((float)$r['max_budget']) : 'Open') ?>
                      </span>
                    <?php else: ?>
                      <span class="text-muted small">Budget: Open</span>
                    <?php endif; ?>
                  </div>
                </td>
                <td style="max-width:300px;">
                  <div style="font-size:12.5px;color:var(--ink-soft);line-height:1.5;max-height:55px;overflow:hidden;text-overflow:ellipsis;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;" title="<?= h($r['message']) ?>">
                    <?= h($r['message']) ?>
                  </div>
                </td>
                <td>
                  <span class="cell-mono small"><?= date('d M Y', strtotime($r['created_at'])) ?></span>
                  <span class="cell-sub"><?= date('h:i A', strtotime($r['created_at'])) ?></span>
                </td>
                <td>
                  <span class="status <?= $cClass ?>">
                    <i class="bi bi-dot"></i> <?= ucfirst(h($r['status'])) ?>
                  </span>
                </td>
                <td class="text-end">
                  <div class="d-inline-flex align-items-center gap-1">
                    <!-- DETAILS MODAL TRIGGER -->
                    <button type="button" class="btn btn-ghost btn-xs btn-icon" title="View Full Details" onclick='openContactModal(<?= json_encode($r, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                      <i class="bi bi-eye"></i>
                    </button>

                    <!-- WHATSAPP QUICK CHAT -->
                    <?php if (!empty($cleanPhone)): ?>
                      <a href="<?= h($waLink) ?>" target="_blank" class="btn btn-ghost btn-xs btn-icon text-success" title="Chat on WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                      </a>
                    <?php endif; ?>

                    <!-- QUICK STATUS DROPDOWN -->
                    <div class="dropdown d-inline-block">
                      <button class="btn btn-ghost btn-xs btn-icon" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Change Status">
                        <i class="bi bi-arrow-repeat"></i>
                      </button>
                      <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="font-size:12px;border-radius:0;">
                        <li><h6 class="dropdown-header text-uppercase" style="font-size:10px;letter-spacing:1px;">Change Status</h6></li>
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="quickUpdateStatus(<?= $r['id'] ?>, 'new')"><i class="bi bi-bell me-1 text-warning"></i> Set as New</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="quickUpdateStatus(<?= $r['id'] ?>, 'contacted')"><i class="bi bi-chat-dots me-1 text-primary"></i> Set as Contacted</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="quickUpdateStatus(<?= $r['id'] ?>, 'closed')"><i class="bi bi-check-circle me-1 text-success"></i> Set as Closed</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="quickUpdateStatus(<?= $r['id'] ?>, 'spam')"><i class="bi bi-slash-circle me-1 text-danger"></i> Set as Spam</a></li>
                      </ul>
                    </div>

                    <!-- DELETE SINGLE -->
                    <button type="button" class="btn btn-ghost btn-xs btn-icon text-danger" title="Delete Enquiry" onclick="confirmDeleteSingle(<?= $r['id'] ?>, '<?= addslashes(h($r['full_name'])) ?>')">
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- HIDDEN SINGLE ACTION FORM -->
<form id="singleActionForm" method="post" style="display:none;">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <input type="hidden" name="action" id="singleAction">
  <input type="hidden" name="id" id="singleActionId">
  <input type="hidden" name="status" id="singleActionStatus">
</form>

<!-- HIDDEN BULK ACTION FORM -->
<form id="bulkActionForm" method="post" style="display:none;">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <input type="hidden" name="action" id="bulkAction">
  <input type="hidden" name="status" id="bulkStatus">
  <div id="bulkIdsContainer"></div>
</form>

<!-- ENQUIRY DETAILS MODAL -->
<div class="modal fade" id="contactDetailModal" tabindex="-1" aria-labelledby="contactDetailModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content" style="border:1px solid var(--hairline);border-radius:0;background:var(--ivory);">
      <div class="modal-header" style="border-bottom:1px solid var(--hairline-soft);padding:18px 22px;">
        <h5 class="modal-title" id="contactDetailModalTitle" style="font-family:'Cormorant Garamond',serif;font-size:1.35rem;color:var(--navy);">
          <i class="bi bi-envelope-open-fill me-1 text-warning"></i> Customer Enquiry Details
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="contactDetailBody" style="padding:22px;"></div>
      <div class="modal-footer" style="border-top:1px solid var(--hairline-soft);padding:14px 22px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
        <div class="d-flex align-items-center gap-2">
          <label for="modalStatusSelect" class="small fw-semibold text-muted text-uppercase" style="font-size:11px;">Update Status:</label>
          <select id="modalStatusSelect" class="form-select form-select-sm" style="width:130px;font-size:12px;">
            <option value="new">New</option>
            <option value="contacted">Contacted</option>
            <option value="closed">Closed</option>
            <option value="spam">Spam</option>
          </select>
          <button type="button" class="btn btn-navy btn-sm" id="modalSaveStatusBtn">Save</button>
        </div>
        <div class="d-flex gap-2">
          <a href="#" id="modalWaBtn" target="_blank" class="btn btn-success btn-sm"><i class="bi bi-whatsapp"></i> WhatsApp</a>
          <a href="#" id="modalEmailBtn" class="btn btn-navy btn-sm"><i class="bi bi-envelope"></i> Send Email</a>
          <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// CURRENT ACTIVE MODAL DATA
let currentModalContact = null;

// OPEN DETAIL MODAL
function openContactModal(data) {
  currentModalContact = data;
  const body = document.getElementById('contactDetailBody');
  const waBtn = document.getElementById('modalWaBtn');
  const emailBtn = document.getElementById('modalEmailBtn');
  const statusSelect = document.getElementById('modalStatusSelect');

  statusSelect.value = data.status;

  // Format WhatsApp
  let cleanPhone = String(data.phone).replace(/[^0-9]/g, '');
  if (cleanPhone.startsWith('0') && cleanPhone.length === 11) {
    cleanPhone = '234' + cleanPhone.substring(1);
  }
  const waMsg = encodeURIComponent("Hello " + data.full_name + ", this is CANDIV Real Estate following up on your enquiry regarding " + data.enquiry_type + ".");
  waBtn.href = "https://wa.me/" + cleanPhone + "?text=" + waMsg;
  emailBtn.href = "mailto:" + data.email + "?subject=" + encodeURIComponent("CANDIV Real Estate - Response to your enquiry: " + data.enquiry_type);

  // Budget formatting
  let budgetText = "Open / Flexible";
  if (data.min_budget !== null || data.max_budget !== null) {
    budgetText = "₦" + (data.min_budget ? Number(data.min_budget).toLocaleString('en-NG') : '0') + " – ₦" + (data.max_budget ? Number(data.max_budget).toLocaleString('en-NG') : 'Open');
  }

  // Initials
  const parts = String(data.full_name).trim().split(' ');
  let initials = (parts[0] ? parts[0][0] : 'C') + (parts[1] ? parts[1][0] : '');
  if (initials.length === 1 && parts[0].length > 1) initials += parts[0][1];
  initials = initials.toUpperCase();

  body.innerHTML = `
    <div class="d-flex align-items-center justify-content-between p-3 mb-3 border" style="background:#fff;">
      <div class="d-flex align-items-center gap-3">
        <span class="avatar gold" style="width:48px;height:48px;font-size:1.1rem;">${initials}</span>
        <div>
          <h4 style="font-family:'Cormorant Garamond',serif;font-size:1.45rem;color:var(--navy);margin:0;">${data.full_name}</h4>
          <span class="text-muted small">Submitted on ${new Date(data.created_at).toLocaleString('en-US', { dateStyle: 'medium', timeStyle: 'short' })}</span>
        </div>
      </div>
      <div>
        <span class="status status-${data.status}"><i class="bi bi-dot"></i> ${data.status.toUpperCase()}</span>
      </div>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-sm-6">
        <div class="p-3 bg-light border h-100">
          <span class="text-uppercase text-muted small d-block mb-1" style="font-size:11px;letter-spacing:1px;">Telephone</span>
          <strong><a href="tel:${data.phone}" class="text-dark"><i class="bi bi-telephone-fill text-warning me-1"></i>${data.phone}</a></strong>
        </div>
      </div>
      <div class="col-sm-6">
        <div class="p-3 bg-light border h-100">
          <span class="text-uppercase text-muted small d-block mb-1" style="font-size:11px;letter-spacing:1px;">Email Address</span>
          <strong><a href="mailto:${data.email}" class="text-dark"><i class="bi bi-envelope-fill text-warning me-1"></i>${data.email}</a></strong>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="p-3 bg-light border h-100">
          <span class="text-uppercase text-muted small d-block mb-1" style="font-size:11px;letter-spacing:1px;">Enquiry Type</span>
          <span class="badge bg-dark text-capitalize">${data.enquiry_type}</span>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="p-3 bg-light border h-100">
          <span class="text-uppercase text-muted small d-block mb-1" style="font-size:11px;letter-spacing:1px;">Preferred Location</span>
          <strong>${data.preferred_location || 'Not Specified'}</strong>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="p-3 bg-light border h-100">
          <span class="text-uppercase text-muted small d-block mb-1" style="font-size:11px;letter-spacing:1px;">Budget Range</span>
          <strong style="color:var(--gold);">${budgetText}</strong>
        </div>
      </div>
    </div>

    <div class="mb-2">
      <h6 class="text-uppercase text-muted small" style="letter-spacing:1px;font-size:11px;">Enquiry Message & Requirements:</h6>
      <div class="p-3 border" style="background:#fff;font-size:13.5px;line-height:1.7;white-space:pre-wrap;color:var(--ink);">${data.message}</div>
    </div>
    ${data.ip_address ? `<div class="text-end text-muted small mt-2" style="font-size:11px;">Client IP: ${data.ip_address}</div>` : ''}
  `;

  const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('contactDetailModal'));
  modal.show();
}

// SAVE STATUS FROM MODAL
document.getElementById('modalSaveStatusBtn')?.addEventListener('click', function() {
  if (!currentModalContact) return;
  const newStatus = document.getElementById('modalStatusSelect').value;
  quickUpdateStatus(currentModalContact.id, newStatus);
});

// QUICK STATUS UPDATE
function quickUpdateStatus(id, newStatus) {
  document.getElementById('singleAction').value = 'status';
  document.getElementById('singleActionId').value = id;
  document.getElementById('singleActionStatus').value = newStatus;
  document.getElementById('singleActionForm').submit();
}

// DELETE CONFIRMATION
function confirmDeleteSingle(id, name) {
  if (confirm(`Are you sure you want to permanently delete the enquiry from "${name}"?`)) {
    document.getElementById('singleAction').value = 'delete';
    document.getElementById('singleActionId').value = id;
    document.getElementById('singleActionForm').submit();
  }
}

// BULK CHECKBOX LOGIC
document.addEventListener('DOMContentLoaded', function () {
  const selectAll = document.getElementById('selectAllCheckbox');
  const rowBoxes = document.querySelectorAll('.row-checkbox');
  const bulkBar = document.getElementById('bulkActionBar');
  const countBadge = document.getElementById('selectedCountBadge');
  const clearBtn = document.getElementById('clearSelectionBtn');

  function updateBulkBar() {
    const checked = document.querySelectorAll('.row-checkbox:checked').length;
    if (checked > 0) {
      bulkBar.classList.remove('d-none');
      countBadge.textContent = checked;
    } else {
      bulkBar.classList.add('d-none');
      selectAll.checked = false;
    }
  }

  selectAll?.addEventListener('change', function () {
    rowBoxes.forEach(cb => {
      // Only select visible rows if filtered
      const row = cb.closest('tr');
      if (row.style.display !== 'none') {
        cb.checked = selectAll.checked;
      }
    });
    updateBulkBar();
  });

  rowBoxes.forEach(cb => {
    cb.addEventListener('change', updateBulkBar);
  });

  clearBtn?.addEventListener('click', function () {
    rowBoxes.forEach(cb => cb.checked = false);
    if (selectAll) selectAll.checked = false;
    updateBulkBar();
  });
});

// BULK ACTIONS EXECUTION
function executeBulkAction(status) {
  const checked = document.querySelectorAll('.row-checkbox:checked');
  if (!checked.length) return;

  const container = document.getElementById('bulkIdsContainer');
  container.innerHTML = '';
  checked.forEach(cb => {
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'ids[]';
    input.value = cb.value;
    container.appendChild(input);
  });

  document.getElementById('bulkAction').value = 'bulk_status';
  document.getElementById('bulkStatus').value = status;
  document.getElementById('bulkActionForm').submit();
}

function executeBulkDelete() {
  const checked = document.querySelectorAll('.row-checkbox:checked');
  if (!checked.length) return;

  if (confirm(`Are you sure you want to permanently delete the ${checked.length} selected enquiries?`)) {
    const container = document.getElementById('bulkIdsContainer');
    container.innerHTML = '';
    checked.forEach(cb => {
      const input = document.createElement('input');
      input.type = 'hidden';
      input.name = 'ids[]';
      input.value = cb.value;
      container.appendChild(input);
    });

    document.getElementById('bulkAction').value = 'bulk_delete';
    document.getElementById('bulkActionForm').submit();
  }
}

// APPLY SERVER FILTERS
function applyServerFilters() {
  const status = document.getElementById('statusFilter').value;
  const type = document.getElementById('typeFilter').value;
  const q = document.getElementById('tableSearch').value.trim();

  const params = new URLSearchParams();
  if (status) params.set('status', status);
  if (type) params.set('type', type);
  if (q) params.set('q', q);

  location.search = params.toString();
}

// INSTANT CLIENT SEARCH ENTER KEY
document.getElementById('tableSearch')?.addEventListener('keydown', function(e) {
  if (e.key === 'Enter') {
    e.preventDefault();
    applyServerFilters();
  }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
