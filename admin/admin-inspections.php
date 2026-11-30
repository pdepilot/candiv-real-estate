<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_admin();

$pdo = db();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf'] ?? null);
    $id = (int)($_POST['id'] ?? 0);
    $st = trim($_POST['status'] ?? '');
    if ($id > 0 && in_array($st, ['new', 'confirmed', 'completed', 'cancelled'], true)) {
        $s = $pdo->prepare('UPDATE inspections SET status=? WHERE id=?');
        $s->execute([$st, $id]);
        $msg = 'Inspection status updated to "' . ucfirst($st) . '".';
    }
}

$rows = $pdo->query('SELECT * FROM inspections ORDER BY created_at DESC')->fetchAll();

$currentPage = 'inspections';
$pageTitle = 'Inspection Requests';

require_once __DIR__ . '/includes/header.php';
?>

<section class="view active" id="view-inspections">
  <!-- PAGE HEAD -->
  <div class="page-head">
    <div>
      <h1>Inspection Bookings</h1>
      <p>Manage scheduled property visits, attendees, inspection types and appointment confirmations.</p>
    </div>
    <div class="page-head-actions">
      <a href="../book-inspection" target="_blank" class="btn btn-ghost">
        <i class="bi bi-box-arrow-up-right"></i> Open Booking Page
      </a>
    </div>
  </div>

  <?php if (!empty($msg)): ?>
    <div class="alert alert-success d-flex align-items-center mb-4 border-0 shadow-sm" style="background:var(--green-soft);color:var(--green);border-left:4px solid var(--green)!important;border-radius:0;">
      <i class="bi bi-check-circle-fill me-2 fs-5"></i>
      <div><?= h($msg) ?></div>
    </div>
  <?php endif; ?>

  <!-- CARD BOX & TOOLBAR -->
  <div class="card-box">
    <div class="toolbar">
      <div class="search-box">
        <i class="bi bi-search"></i>
        <label class="visually-hidden" for="tableSearch">Search inspections</label>
        <input type="search" id="tableSearch" placeholder="Search client name, phone, email, property, location..." />
      </div>

      <label class="visually-hidden" for="statusFilter">Filter by status</label>
      <select class="filter-select" id="statusFilter">
        <option value="">All Statuses</option>
        <option value="new">New</option>
        <option value="confirmed">Confirmed</option>
        <option value="completed">Completed</option>
        <option value="cancelled">Cancelled</option>
      </select>

      <span class="toolbar-count"><strong id="itemCount"><?= count($rows) ?></strong> inspections found</span>
    </div>

    <!-- TABLE -->
    <div class="table-responsive">
      <table class="table-clean" id="dataTable">
        <thead>
          <tr>
            <th scope="col">Client Details</th>
            <th scope="col">Property Target</th>
            <th scope="col">Location</th>
            <th scope="col">Preferred Schedule</th>
            <th scope="col">Visit Type & Attendees</th>
            <th scope="col">Client Notes</th>
            <th scope="col">Status</th>
            <th scope="col" class="text-end">Update Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rows)): ?>
            <tr class="row-empty">
              <td colspan="8" class="text-center py-5 text-muted">
                <i class="bi bi-inbox d-block fs-2 mb-2 text-warning"></i>
                No inspection requests registered yet. Client inspection bookings will appear here.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($rows as $r): ?>
              <?php
                $st = strtolower($r['status']);
                $iClass = 'status-pending';
                if ($st === 'confirmed') $iClass = 'status-confirmed';
                elseif ($st === 'completed') $iClass = 'status-completed';
                elseif ($st === 'cancelled') $iClass = 'status-cancelled';
              ?>
              <tr data-status="<?= h($st) ?>">
                <td>
                  <div class="cell-person">
                    <span class="avatar"><?= strtoupper(substr($r['full_name'], 0, 2)) ?></span>
                    <div>
                      <span class="cell-strong"><?= h($r['full_name']) ?></span>
                      <span class="cell-sub">
                        <a href="tel:<?= h($r['phone']) ?>"><i class="bi bi-telephone-fill me-1 text-muted"></i><?= h($r['phone']) ?></a><br>
                        <a href="mailto:<?= h($r['email']) ?>"><i class="bi bi-envelope-fill me-1 text-muted"></i><?= h($r['email']) ?></a>
                      </span>
                    </div>
                  </div>
                </td>
                <td>
                  <span class="cell-strong"><?= h($r['property_reference'] ?: ($r['property_type'] ?: 'Standard Visit')) ?></span>
                  <?php if (!empty($r['property_type'])): ?>
                    <span class="cell-sub text-capitalize"><?= h($r['property_type']) ?></span>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="small text-muted"><i class="bi bi-geo-alt me-1 text-danger"></i><?= h($r['location']) ?></span>
                </td>
                <td>
                  <span class="cell-mono"><i class="bi bi-calendar3 me-1 text-primary"></i><?= h($r['preferred_date']) ?></span>
                  <span class="cell-sub"><i class="bi bi-clock me-1 text-warning"></i><?= h($r['preferred_time']) ?></span>
                </td>
                <td>
                  <span class="cell-strong"><?= h($r['inspection_type'] ?? 'Physical Inspection') ?></span>
                  <span class="cell-sub"><i class="bi bi-people me-1"></i><?= (int)($r['attendees'] ?? 1) ?> Person(s)</span>
                </td>
                <td style="max-width:240px;">
                  <div style="font-size:12px;color:var(--ink-soft);line-height:1.4;white-space:pre-wrap;max-height:75px;overflow-y:auto;">
                    <?= h($r['message'] ?: '—') ?>
                  </div>
                </td>
                <td>
                  <span class="status <?= $iClass ?>">
                    <i class="bi bi-dot"></i> <?= ucfirst(h($r['status'])) ?>
                  </span>
                </td>
                <td class="text-end">
                  <form method="post" class="d-inline-flex align-items-center gap-1">
                    <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
                    <input type="hidden" name="id" value="<?= $r['id'] ?>">
                    <select name="status" class="form-select form-select-sm" style="width:115px;padding:5px 8px;font-size:11.5px;">
                      <option value="new" <?= $st === 'new' ? 'selected' : '' ?>>New</option>
                      <option value="confirmed" <?= $st === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                      <option value="completed" <?= $st === 'completed' ? 'selected' : '' ?>>Completed</option>
                      <option value="cancelled" <?= $st === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                    <button type="submit" class="btn btn-navy btn-xs">Save</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
