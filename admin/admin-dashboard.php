<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_admin();

$pdo = db();

// Key Counts
$counts = [
    'properties'  => (int)$pdo->query("SELECT COUNT(*) FROM properties WHERE status IN ('active','draft')")->fetchColumn(),
    'submissions' => (int)$pdo->query("SELECT COUNT(*) FROM properties WHERE status='pending'")->fetchColumn(),
    'active'      => (int)$pdo->query("SELECT COUNT(*) FROM properties WHERE status='active'")->fetchColumn(),
    'draft'       => (int)$pdo->query("SELECT COUNT(*) FROM properties WHERE status='draft'")->fetchColumn(),
    'sold'        => (int)$pdo->query("SELECT COUNT(*) FROM properties WHERE status='sold'")->fetchColumn(),
    'rented'      => (int)$pdo->query("SELECT COUNT(*) FROM properties WHERE status='rented'")->fetchColumn(),
    'contacts'    => (int)$pdo->query("SELECT COUNT(*) FROM contacts WHERE status='new'")->fetchColumn(),
    'total_contacts' => (int)$pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn(),
    'inspections' => (int)$pdo->query("SELECT COUNT(*) FROM inspections WHERE status='new'")->fetchColumn(),
    'total_inspections' => (int)$pdo->query("SELECT COUNT(*) FROM inspections")->fetchColumn(),
    'featured'    => (int)$pdo->query("SELECT COUNT(*) FROM properties WHERE featured=1 AND status='active'")->fetchColumn(),
    'admins'      => (int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn(),
];

// Active portfolio monetary value
$portfolioValue = (float)$pdo->query("SELECT COALESCE(SUM(price),0) FROM properties WHERE status='active'")->fetchColumn();

// Recent contacts, inspections, and properties
$contacts = $pdo->query('SELECT * FROM contacts ORDER BY created_at DESC LIMIT 6')->fetchAll();
$inspections = $pdo->query('SELECT * FROM inspections ORDER BY created_at DESC LIMIT 6')->fetchAll();
$props = $pdo->query('SELECT * FROM properties ORDER BY created_at DESC LIMIT 6')->fetchAll();

// Monthly listing & enquiry data for past 6 months
$monthsData = [];
for ($i = 5; $i >= 0; $i--) {
    $mLabel = date('M', strtotime("-$i months"));
    $mYm = date('Y-m', strtotime("-$i months"));
    
    // Count properties
    $pStmt = $pdo->prepare("SELECT COUNT(*) FROM properties WHERE DATE_FORMAT(created_at, '%Y-%m') = ?");
    $pStmt->execute([$mYm]);
    $pCount = (int)$pStmt->fetchColumn();

    // Count inquiries
    $cStmt = $pdo->prepare("SELECT COUNT(*) FROM contacts WHERE DATE_FORMAT(created_at, '%Y-%m') = ?");
    $cStmt->execute([$mYm]);
    $cCount = (int)$cStmt->fetchColumn();

    $monthsData[] = [
        'month'      => $mLabel,
        'properties' => $pCount,
        'inquiries'  => $cCount,
    ];
}

$currentPage = 'dashboard';
$pageTitle = 'Dashboard';

require_once __DIR__ . '/includes/header.php';
?>

<section class="view active" id="view-dashboard">
  <!-- PAGE HEADER -->
  <div class="page-head">
    <div>
      <h1>Admin dashboard <span class="demo-pill"><i class="bi bi-shield-check"></i> Live System</span></h1>
      <p>Overview of properties, inquiries, scheduled inspections and platform activity.</p>
    </div>
    <div class="page-head-actions">
      <a href="admin-properties" class="btn btn-ghost">
        <i class="bi bi-buildings"></i> All Properties
      </a>
      <a href="upload-property" class="btn btn-gold">
        <i class="bi bi-plus-lg"></i> Upload Property
      </a>
    </div>
  </div>

  <!-- SYSTEM BANNER -->
  <div class="info-note">
    <i class="bi bi-info-circle"></i>
    <div>
      <strong>CANDIV Administration Console.</strong> All listings, enquiries and inspection records are synchronized in real time with your MySQL database. Manage portfolio listings, track new client submissions, and monitor system diagnostics below.
    </div>
  </div>

  <?php if ($counts['submissions'] > 0): ?>
    <div class="alert alert-warning d-flex align-items-center justify-content-between p-3 mb-4 rounded-3 border-warning shadow-sm">
      <div class="d-flex align-items-center gap-3">
        <i class="bi bi-patch-exclamation-fill fs-3 text-warning"></i>
        <div>
          <strong class="d-block text-dark">Action Required: <?= $counts['submissions'] ?> Property Submission<?= $counts['submissions'] > 1 ? 's' : '' ?> Awaiting Verification</strong>
          <span class="text-muted small">Public users have listed properties requiring deed inspection and legal review before going live.</span>
        </div>
      </div>
      <a href="admin-submissions?status=pending" class="btn btn-sm btn-dark text-warning fw-bold px-3 py-2 text-nowrap">
        <i class="bi bi-shield-check me-1"></i> Review Submissions
      </a>
    </div>
  <?php endif; ?>

  <!-- STATS GRID -->
  <div class="stat-grid">
    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-icon"><i class="bi bi-buildings"></i></span>
        <span class="stat-tag">Inventory</span>
      </div>
      <span class="stat-value"><?= $counts['properties'] ?></span>
      <span class="stat-label">Total Properties</span>
      <span class="stat-foot"><i class="bi bi-star-fill text-warning"></i> <?= $counts['featured'] ?> featured listings</span>
    </div>

    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-icon gold"><i class="bi bi-envelope-paper-fill"></i></span>
        <span class="stat-tag">Inquiries</span>
      </div>
      <span class="stat-value"><?= $counts['contacts'] ?></span>
      <span class="stat-label">New Enquiries</span>
      <span class="stat-foot"><i class="bi bi-clock-history"></i> <?= $counts['total_contacts'] ?> total enquiries received</span>
    </div>

    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-icon navy"><i class="bi bi-calendar-check-fill"></i></span>
        <span class="stat-tag">Inspections</span>
      </div>
      <span class="stat-value"><?= $counts['inspections'] ?></span>
      <span class="stat-label">Pending Inspections</span>
      <span class="stat-foot"><i class="bi bi-geo-alt-fill"></i> <?= $counts['total_inspections'] ?> total visits scheduled</span>
    </div>

    <div class="stat-card">
      <div class="stat-top">
        <span class="stat-icon green"><i class="bi bi-wallet2"></i></span>
        <span class="stat-tag">Portfolio</span>
      </div>
      <span class="stat-value" style="font-size:1.8rem;">₦<?= number_format($portfolioValue) ?></span>
      <span class="stat-label">Active Portfolio Value</span>
      <span class="stat-foot green"><i class="bi bi-check-circle-fill"></i> <?= $counts['active'] ?> active on website</span>
    </div>
  </div>

  <!-- CHARTS ROW -->
  <div class="row g-3 mb-4">
    <div class="col-lg-7">
      <div class="card-box h-100">
        <div class="card-box-head">
          <h2><i class="bi bi-bar-chart-fill"></i> Activity Overview</h2>
          <span class="head-sub">Past 6 Months Activity</span>
        </div>
        <div class="card-box-body">
          <div class="chart-legend">
            <span><i class="swatch swatch-sky"></i> New Properties</span>
            <span><i class="swatch swatch-navy"></i> Client Enquiries</span>
          </div>
          <div class="bar-chart" id="activityBarChart" role="img" aria-label="Monthly property and inquiry statistics"></div>
          <div class="bar-labels" id="activityBarLabels"></div>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card-box h-100">
        <div class="card-box-head">
          <h2><i class="bi bi-pie-chart-fill"></i> Listing Status Distribution</h2>
          <a href="admin-properties" class="btn-link-soft">Manage <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="card-box-body">
          <div class="donut-wrap">
            <div class="donut" id="candivStatusDonut" role="img" aria-label="Property Status Donut Chart">
              <div class="donut-center">
                <strong id="donutTotalCount">0</strong>
                <span>Properties</span>
              </div>
            </div>
            <div class="donut-legend" id="donutStatusLegend"></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- RECENT PROPERTIES & LATEST CONTACTS ROW -->
  <div class="row g-3 mb-4">
    <!-- RECENT PROPERTIES -->
    <div class="col-lg-7">
      <div class="card-box h-100">
        <div class="card-box-head">
          <h2><i class="bi bi-buildings"></i> Recent Property Listings</h2>
          <a href="admin-properties" class="btn-link-soft">View all properties <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="table-responsive">
          <table class="table-clean">
            <thead>
              <tr>
                <th scope="col">Property</th>
                <th scope="col">Type</th>
                <th scope="col">Price</th>
                <th scope="col">Status</th>
                <th scope="col" class="text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($props)): ?>
                <tr>
                  <td colspan="5" class="text-center py-4 text-muted">
                    <i class="bi bi-inbox d-block fs-3 mb-2 text-warning"></i>
                    No properties uploaded yet. <a href="upload-property" class="text-decoration-underline">Upload the first property</a>.
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($props as $p): ?>
                  <tr>
                    <td>
                      <div class="prop-cell">
                        <?php if (!empty($p['cover_image']) && file_exists(__DIR__ . '/../' . $p['cover_image'])): ?>
                          <img src="../<?= h($p['cover_image']) ?>" alt="" class="prop-thumb" />
                        <?php else: ?>
                          <div class="prop-thumb-ph"><i class="bi bi-house"></i></div>
                        <?php endif; ?>
                        <div>
                          <span class="cell-strong"><?= h($p['title']) ?></span>
                          <span class="cell-sub"><i class="bi bi-geo-alt"></i> <?= h($p['location']) ?> &middot; Ref: <?= h($p['reference_no']) ?></span>
                        </div>
                      </div>
                    </td>
                    <td>
                      <span class="text-capitalize small fw-medium"><?= h($p['property_type']) ?></span>
                      <span class="cell-sub text-capitalize"><?= h($p['listing_type']) ?></span>
                    </td>
                    <td>
                      <span class="cell-mono">₦<?= number_format((float)$p['price']) ?></span>
                    </td>
                    <td>
                      <?php
                        $st = strtolower($p['status']);
                        $statusClass = 'status-active';
                        if ($st === 'draft') $statusClass = 'status-draft';
                        elseif ($st === 'sold') $statusClass = 'status-sold';
                        elseif ($st === 'rented') $statusClass = 'status-rented';
                        elseif ($st === 'archived') $statusClass = 'status-archived';
                      ?>
                      <span class="status <?= $statusClass ?>">
                        <i class="bi bi-dot"></i> <?= ucfirst(h($p['status'])) ?>
                      </span>
                    </td>
                    <td class="text-end">
                      <a href="../property-details?id=<?= $p['id'] ?>" target="_blank" class="btn btn-ghost btn-xs" title="Preview Public Page">
                        <i class="bi bi-box-arrow-up-right"></i>
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- RECENT ENQUIRIES -->
    <div class="col-lg-5">
      <div class="card-box h-100">
        <div class="card-box-head">
          <h2><i class="bi bi-envelope-paper"></i> Latest Enquiries</h2>
          <a href="admin-contacts" class="btn-link-soft">View all <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="table-responsive">
          <table class="table-clean">
            <thead>
              <tr>
                <th scope="col">Client</th>
                <th scope="col">Enquiry</th>
                <th scope="col">Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($contacts)): ?>
                <tr>
                  <td colspan="3" class="text-center py-4 text-muted">
                    <i class="bi bi-inbox d-block fs-3 mb-2 text-warning"></i>
                    No customer enquiries yet.
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($contacts as $c): ?>
                  <tr>
                    <td>
                      <div class="cell-person">
                        <span class="avatar"><?= strtoupper(substr($c['full_name'], 0, 2)) ?></span>
                        <div>
                          <span class="cell-strong"><?= h($c['full_name']) ?></span>
                          <span class="cell-sub"><a href="tel:<?= h($c['phone']) ?>"><?= h($c['phone']) ?></a></span>
                        </div>
                      </div>
                    </td>
                    <td>
                      <span class="cell-strong"><?= h($c['enquiry_type']) ?></span>
                      <span class="cell-sub"><?= date('d M Y', strtotime($c['created_at'])) ?></span>
                    </td>
                    <td>
                      <?php
                        $cSt = strtolower($c['status']);
                        $cClass = 'status-pending';
                        if ($cSt === 'contacted') $cClass = 'status-contacted';
                        elseif ($cSt === 'closed') $cClass = 'status-closed';
                        elseif ($cSt === 'spam') $cClass = 'status-spam';
                      ?>
                      <span class="status <?= $cClass ?>">
                        <i class="bi bi-dot"></i> <?= ucfirst(h($c['status'])) ?>
                      </span>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- RECENT INSPECTIONS ROW -->
  <div class="card-box mb-4">
    <div class="card-box-head">
      <h2><i class="bi bi-calendar-check"></i> Latest Inspection Appointments</h2>
      <a href="admin-inspections" class="btn-link-soft">View all inspections <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="table-responsive">
      <table class="table-clean">
        <thead>
          <tr>
            <th scope="col">Client Name</th>
            <th scope="col">Contact</th>
            <th scope="col">Property Target</th>
            <th scope="col">Preferred Schedule</th>
            <th scope="col">Location</th>
            <th scope="col">Status</th>
            <th scope="col" class="text-end">Manage</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($inspections)): ?>
            <tr>
              <td colspan="7" class="text-center py-4 text-muted">
                <i class="bi bi-inbox d-block fs-3 mb-2 text-warning"></i>
                No inspection requests registered yet.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($inspections as $ins): ?>
              <tr>
                <td>
                  <span class="cell-strong"><?= h($ins['full_name']) ?></span>
                  <span class="cell-sub"><?= (int)($ins['attendees'] ?? 1) ?> Attendee(s)</span>
                </td>
                <td>
                  <span class="cell-strong"><a href="tel:<?= h($ins['phone']) ?>"><?= h($ins['phone']) ?></a></span>
                  <span class="cell-sub"><a href="mailto:<?= h($ins['email']) ?>"><?= h($ins['email']) ?></a></span>
                </td>
                <td>
                  <span class="cell-strong"><?= h($ins['property_reference'] ?: ($ins['property_type'] ?? 'Property Visit')) ?></span>
                  <span class="cell-sub"><?= h($ins['inspection_type'] ?? 'Physical Inspection') ?></span>
                </td>
                <td>
                  <span class="cell-mono"><i class="bi bi-calendar3 me-1"></i> <?= h($ins['preferred_date']) ?></span>
                  <span class="cell-sub"><i class="bi bi-clock me-1"></i> <?= h($ins['preferred_time']) ?></span>
                </td>
                <td>
                  <span class="small text-muted"><i class="bi bi-geo-alt me-1"></i> <?= h($ins['location']) ?></span>
                </td>
                <td>
                  <?php
                    $iSt = strtolower($ins['status']);
                    $iClass = 'status-pending';
                    if ($iSt === 'confirmed') $iClass = 'status-confirmed';
                    elseif ($iSt === 'completed') $iClass = 'status-completed';
                    elseif ($iSt === 'cancelled') $iClass = 'status-cancelled';
                  ?>
                  <span class="status <?= $iClass ?>">
                    <i class="bi bi-dot"></i> <?= ucfirst(h($ins['status'])) ?>
                  </span>
                </td>
                <td class="text-end">
                  <a href="admin-inspections" class="btn btn-ghost btn-xs">Update Status</a>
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
document.addEventListener('DOMContentLoaded', function () {
  // Render status distribution donut chart
  var slices = [
    { label: 'Active', value: <?= $counts['active'] ?>, color: '#2e7d5b' },
    { label: 'Draft', value: <?= $counts['draft'] ?>, color: '#8a8378' },
    { label: 'Sold', value: <?= $counts['sold'] ?>, color: '#d6b46a' },
    { label: 'Rented', value: <?= $counts['rented'] ?>, color: '#0b2735' }
  ];
  if (window.renderCandivDonut) {
    window.renderCandivDonut('candivStatusDonut', 'donutTotalCount', 'donutStatusLegend', slices);
  }

  // Render activity bar chart
  var monthlyData = <?= json_encode($monthsData) ?>;
  if (window.renderCandivBarChart) {
    window.renderCandivBarChart('activityBarChart', 'activityBarLabels', monthlyData);
  }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
