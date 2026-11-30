<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_admin();

$pdo = db();
$msg = '';
$errorMsg = '';

$blogImgDir = __DIR__ . '/../uploads/blog';
if (!is_dir($blogImgDir)) {
    @mkdir($blogImgDir, 0777, true);
}

// 1. POST ACTIONS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf'] ?? null);
    $action = trim((string)($_POST['action'] ?? ''));

    // CREATE ARTICLE
    if ($action === 'create') {
        $title = trim((string)($_POST['title'] ?? ''));
        $category = trim((string)($_POST['category'] ?? 'Property Guide'));
        $author = trim((string)($_POST['author_name'] ?? 'CANDIV Editorial'));
        $readTime = trim((string)($_POST['read_time'] ?? '5 min read'));
        $excerpt = trim((string)($_POST['excerpt'] ?? ''));
        $content = trim((string)($_POST['content'] ?? ''));
        $status = in_array($_POST['status'] ?? '', ['published', 'draft', 'archived'], true) ? $_POST['status'] : 'published';
        $featured = !empty($_POST['featured']) ? 1 : 0;

        if ($title === '' || $content === '') {
            $errorMsg = 'Title and content are required fields.';
        } else {
            // Slug generation
            $slugBase = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
            if ($slugBase === '') $slugBase = 'article-' . time();
            $slug = $slugBase;
            $slugCheck = $pdo->prepare("SELECT COUNT(*) FROM blog_posts WHERE slug = ?");
            $slugCheck->execute([$slug]);
            if ((int)$slugCheck->fetchColumn() > 0) {
                $slug = $slugBase . '-' . time();
            }

            // Excerpt fallback
            if ($excerpt === '') {
                $excerpt = substr(strip_tags($content), 0, 180) . '...';
            }

            // Handle featured image upload
            $imgPath = null;
            if (!empty($_FILES['featured_image']['name']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                    $newFile = 'blog_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                    if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $blogImgDir . '/' . $newFile)) {
                        $imgPath = 'uploads/blog/' . $newFile;
                    }
                }
            }
            if (!$imgPath && !empty($_POST['featured_image_url'])) {
                $imgPath = trim((string)$_POST['featured_image_url']);
            }
            if (!$imgPath) {
                $imgPath = 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1200&q=88';
            }

            $stmt = $pdo->prepare("INSERT INTO blog_posts (title, slug, category, excerpt, content, featured_image, author_name, read_time, status, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $slug, $category, $excerpt, $content, $imgPath, $author, $readTime, $status, $featured]);
            $msg = 'Article "' . $title . '" published successfully!';
        }
    }

    // EDIT ARTICLE
    elseif ($action === 'edit') {
        $id = (int)($_POST['id'] ?? 0);
        $title = trim((string)($_POST['title'] ?? ''));
        $category = trim((string)($_POST['category'] ?? 'Property Guide'));
        $author = trim((string)($_POST['author_name'] ?? 'CANDIV Editorial'));
        $readTime = trim((string)($_POST['read_time'] ?? '5 min read'));
        $excerpt = trim((string)($_POST['excerpt'] ?? ''));
        $content = trim((string)($_POST['content'] ?? ''));
        $status = in_array($_POST['status'] ?? '', ['published', 'draft', 'archived'], true) ? $_POST['status'] : 'published';
        $featured = !empty($_POST['featured']) ? 1 : 0;

        if ($id <= 0 || $title === '' || $content === '') {
            $errorMsg = 'Invalid article ID, title or content.';
        } else {
            // Check existing
            $cur = $pdo->prepare("SELECT featured_image FROM blog_posts WHERE id = ?");
            $cur->execute([$id]);
            $currImg = $cur->fetchColumn();

            // Handle new image upload
            $imgPath = $currImg;
            if (!empty($_FILES['featured_image']['name']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
                $ext = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
                    $newFile = 'blog_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                    if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $blogImgDir . '/' . $newFile)) {
                        $imgPath = 'uploads/blog/' . $newFile;
                        // Clean up old file if local
                        if ($currImg && str_starts_with($currImg, 'uploads/blog/')) {
                            @unlink(__DIR__ . '/../' . $currImg);
                        }
                    }
                }
            } elseif (!empty($_POST['featured_image_url'])) {
                $imgPath = trim((string)$_POST['featured_image_url']);
            }

            if ($excerpt === '') {
                $excerpt = substr(strip_tags($content), 0, 180) . '...';
            }

            $stmt = $pdo->prepare("UPDATE blog_posts SET title=?, category=?, excerpt=?, content=?, featured_image=?, author_name=?, read_time=?, status=?, featured=? WHERE id=?");
            $stmt->execute([$title, $category, $excerpt, $content, $imgPath, $author, $readTime, $status, $featured, $id]);
            $msg = 'Article updated successfully.';
        }
    }

    // TOGGLE STATUS
    elseif ($action === 'toggle_status') {
        $id = (int)($_POST['id'] ?? 0);
        $newStatus = in_array($_POST['status'] ?? '', ['published', 'draft', 'archived'], true) ? $_POST['status'] : 'published';
        if ($id > 0) {
            $s = $pdo->prepare("UPDATE blog_posts SET status=? WHERE id=?");
            $s->execute([$newStatus, $id]);
            $msg = 'Article #' . $id . ' status changed to "' . ucfirst($newStatus) . '".';
        }
    }

    // TOGGLE FEATURED
    elseif ($action === 'toggle_featured') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $s = $pdo->prepare("UPDATE blog_posts SET featured = (1 - featured) WHERE id=?");
            $s->execute([$id]);
            $msg = 'Featured status updated.';
        }
    }

    // DELETE ARTICLE
    elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $cur = $pdo->prepare("SELECT featured_image FROM blog_posts WHERE id = ?");
            $cur->execute([$id]);
            $img = $cur->fetchColumn();
            if ($img && str_starts_with($img, 'uploads/blog/')) {
                @unlink(__DIR__ . '/../' . $img);
            }
            $s = $pdo->prepare("DELETE FROM blog_posts WHERE id=?");
            $s->execute([$id]);
            $msg = 'Article #' . $id . ' has been permanently deleted.';
        }
    }

    // BULK STATUS
    elseif ($action === 'bulk_status') {
        $ids = $_POST['ids'] ?? [];
        $st = in_array($_POST['status'] ?? '', ['published', 'draft', 'archived'], true) ? $_POST['status'] : 'published';
        if (is_array($ids) && !empty($ids)) {
            $cleanIds = array_map('intval', $ids);
            $inClause = implode(',', array_fill(0, count($cleanIds), '?'));
            $s = $pdo->prepare("UPDATE blog_posts SET status=? WHERE id IN ($inClause)");
            $s->execute(array_merge([$st], $cleanIds));
            $msg = count($cleanIds) . ' articles updated to "' . ucfirst($st) . '".';
        }
    }

    // BULK DELETE
    elseif ($action === 'bulk_delete') {
        $ids = $_POST['ids'] ?? [];
        if (is_array($ids) && !empty($ids)) {
            $cleanIds = array_map('intval', $ids);
            $inClause = implode(',', array_fill(0, count($cleanIds), '?'));
            // Remove images
            $cur = $pdo->query("SELECT featured_image FROM blog_posts WHERE id IN (" . implode(',', $cleanIds) . ")");
            while ($row = $cur->fetch()) {
                if (!empty($row['featured_image']) && str_starts_with($row['featured_image'], 'uploads/blog/')) {
                    @unlink(__DIR__ . '/../' . $row['featured_image']);
                }
            }
            $s = $pdo->prepare("DELETE FROM blog_posts WHERE id IN ($inClause)");
            $s->execute($cleanIds);
            $msg = count($cleanIds) . ' articles permanently deleted.';
        }
    }
}

// 2. STATISTICS
$stats = [
    'total'     => (int)$pdo->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn(),
    'published' => (int)$pdo->query("SELECT COUNT(*) FROM blog_posts WHERE status='published'")->fetchColumn(),
    'draft'     => (int)$pdo->query("SELECT COUNT(*) FROM blog_posts WHERE status='draft'")->fetchColumn(),
    'featured'  => (int)$pdo->query("SELECT COUNT(*) FROM blog_posts WHERE featured=1")->fetchColumn(),
    'views'     => (int)$pdo->query("SELECT COALESCE(SUM(views_count), 0) FROM blog_posts")->fetchColumn(),
];

// 3. FILTERING & QUERIES
$filterStatus = trim((string)($_GET['status'] ?? ''));
$filterCategory = trim((string)($_GET['category'] ?? ''));
$search = trim((string)($_GET['q'] ?? ''));

$sql = "SELECT * FROM blog_posts WHERE 1=1";
$params = [];

if ($filterStatus !== '' && in_array($filterStatus, ['published', 'draft', 'archived'], true)) {
    $sql .= " AND status=?";
    $params[] = $filterStatus;
}

if ($filterCategory !== '') {
    $sql .= " AND category=?";
    $params[] = $filterCategory;
}

if ($search !== '') {
    $sql .= " AND (title LIKE ? OR excerpt LIKE ? OR content LIKE ? OR author_name LIKE ?)";
    $term = "%$search%";
    $params = array_merge($params, [$term, $term, $term, $term]);
}

$sql .= " ORDER BY featured DESC, created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// Distinct categories for filter dropdown
$categories = $pdo->query("SELECT DISTINCT category FROM blog_posts WHERE category IS NOT NULL AND category != '' ORDER BY category ASC")->fetchAll(PDO::FETCH_COLUMN);

$currentPage = 'blogs';
$pageTitle = 'Blog & Market Journal';

require_once __DIR__ . '/includes/header.php';
?>

<section class="view active" id="view-blogs">
  <!-- PAGE HEAD -->
  <div class="page-head">
    <div>
      <h1>Blog & Market Journal</h1>
      <p>Manage real estate educational articles, documentation guides, investor insights, and published advice.</p>
    </div>
    <div class="page-head-actions">
      <button type="button" class="btn btn-navy" data-bs-toggle="modal" data-bs-target="#createBlogModal">
        <i class="bi bi-pencil-square"></i> Create New Article
      </button>
      <a href="../blog" target="_blank" class="btn btn-ghost" title="View public blog on website">
        <i class="bi bi-box-arrow-up-right"></i> Open Public Blog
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
    <!-- TOTAL ARTICLES -->
    <div class="stat-card">
      <div class="stat-card-top">
        <span class="stat-icon"><i class="bi bi-journal-text"></i></span>
        <span class="stat-tag">Articles</span>
      </div>
      <span class="stat-value"><?= number_format($stats['total']) ?></span>
      <span class="stat-label">Total Articles</span>
      <span class="stat-foot"><i class="bi bi-clock-history"></i> Journal posts written</span>
    </div>

    <!-- PUBLISHED ARTICLES -->
    <div class="stat-card">
      <div class="stat-card-top">
        <span class="stat-icon" style="background:var(--green-soft);color:var(--green);"><i class="bi bi-globe2"></i></span>
        <span class="stat-tag" style="background:var(--green-soft);color:var(--green);">Live on Site</span>
      </div>
      <span class="stat-value" style="color:var(--green)!important;"><?= number_format($stats['published']) ?></span>
      <span class="stat-label">Published Articles</span>
      <span class="stat-foot"><i class="bi bi-check-circle"></i> Accessible to public readers</span>
    </div>

    <!-- DRAFTS -->
    <div class="stat-card">
      <div class="stat-card-top">
        <span class="stat-icon gold"><i class="bi bi-file-earmark-lock2"></i></span>
        <span class="stat-tag">In Editorial</span>
      </div>
      <span class="stat-value"><?= number_format($stats['draft']) ?></span>
      <span class="stat-label">Draft Articles</span>
      <span class="stat-foot"><i class="bi bi-pencil"></i> Pending review or updates</span>
    </div>

    <!-- VIEWS READERSHIP -->
    <div class="stat-card">
      <div class="stat-card-top">
        <span class="stat-icon"><i class="bi bi-eye-fill"></i></span>
        <span class="stat-tag">Readership</span>
      </div>
      <span class="stat-value"><?= number_format($stats['views']) ?></span>
      <span class="stat-label">Total Article Views</span>
      <span class="stat-foot"><i class="bi bi-bar-chart-line"></i> Reader engagements</span>
    </div>
  </div>

  <!-- BULK ACTIONS BAR -->
  <div id="bulkActionBar" class="card-box mb-3 d-none" style="background:var(--navy);color:#fff;padding:14px 20px;border-left:4px solid var(--gold);">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-check-square-fill text-warning fs-5"></i>
        <span><strong id="selectedCountBadge">0</strong> articles selected</span>
      </div>
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <button type="button" class="btn btn-ghost btn-sm" style="color:#fff;border-color:rgba(255,255,255,.3);" onclick="executeBulkAction('published')">
          <i class="bi bi-globe"></i> Publish Selected
        </button>
        <button type="button" class="btn btn-ghost btn-sm" style="color:#fff;border-color:rgba(255,255,255,.3);" onclick="executeBulkAction('draft')">
          <i class="bi bi-file-earmark"></i> Set as Draft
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
        <label class="visually-hidden" for="tableSearch">Search articles</label>
        <input type="search" id="tableSearch" value="<?= h($search) ?>" placeholder="Search article title, excerpt, category, author..." />
      </div>

      <div class="d-flex align-items-center gap-2 flex-wrap">
        <label class="visually-hidden" for="statusFilter">Filter status</label>
        <select class="filter-select" id="statusFilter" onchange="applyBlogFilters()">
          <option value="">All Statuses (<?= $stats['total'] ?>)</option>
          <option value="published" <?= $filterStatus === 'published' ? 'selected' : '' ?>>Published (<?= $stats['published'] ?>)</option>
          <option value="draft" <?= $filterStatus === 'draft' ? 'selected' : '' ?>>Drafts (<?= $stats['draft'] ?>)</option>
        </select>

        <label class="visually-hidden" for="categoryFilter">Filter category</label>
        <select class="filter-select" id="categoryFilter" onchange="applyBlogFilters()">
          <option value="">All Categories</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= h($cat) ?>" <?= $filterCategory === $cat ? 'selected' : '' ?>><?= h($cat) ?></option>
          <?php endforeach; ?>
        </select>

        <?php if ($filterStatus !== '' || $filterCategory !== '' || $search !== ''): ?>
          <a href="admin-blogs" class="btn btn-ghost btn-sm" title="Clear all active filters">
            <i class="bi bi-x-circle"></i> Reset
          </a>
        <?php endif; ?>
      </div>

      <span class="toolbar-count ms-auto">
        <strong id="itemCount"><?= count($rows) ?></strong> articles found
      </span>
    </div>

    <!-- TABLE -->
    <div class="table-responsive">
      <table class="table-clean" id="dataTable">
        <thead>
          <tr>
            <th scope="col" style="width:36px;">
              <input type="checkbox" id="selectAllCheckbox" title="Select all" class="form-check-input" style="cursor:pointer;">
            </th>
            <th scope="col">Article Details</th>
            <th scope="col">Category</th>
            <th scope="col">Author & Read Time</th>
            <th scope="col">Views</th>
            <th scope="col">Published Date</th>
            <th scope="col">Status</th>
            <th scope="col" class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rows)): ?>
            <tr class="row-empty">
              <td colspan="8" class="text-center py-5 text-muted">
                <i class="bi bi-journal-x d-block fs-2 mb-2 text-warning"></i>
                No articles found matching your criteria. Click "Create New Article" to write your first journal post.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($rows as $r): ?>
              <?php
                $st = strtolower($r['status']);
                $cClass = 'status-active';
                if ($st === 'draft') $cClass = 'status-draft';
                elseif ($st === 'archived') $cClass = 'status-cancelled';

                $imgSrc = $r['featured_image'];
                if (!$imgSrc) {
                    $imgSrc = 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=400&q=80';
                } elseif (!str_starts_with($imgSrc, 'http')) {
                    $imgSrc = '../' . $imgSrc;
                }
              ?>
              <tr data-status="<?= h($st) ?>" data-category="<?= h($r['category']) ?>" id="blog-row-<?= $r['id'] ?>">
                <td>
                  <input type="checkbox" class="row-checkbox form-check-input" value="<?= $r['id'] ?>" style="cursor:pointer;">
                </td>
                <td>
                  <div class="d-flex align-items-center gap-3">
                    <img src="<?= h($imgSrc) ?>" alt="Cover" style="width:64px;height:48px;object-fit:cover;border:1px solid var(--hairline);border-radius:2px;flex-shrink:0;">
                    <div>
                      <div class="d-flex align-items-center gap-2">
                        <strong style="color:var(--navy);font-size:13.5px;"><?= h($r['title']) ?></strong>
                        <?php if (!empty($r['featured'])): ?>
                          <span class="badge bg-warning text-dark" style="font-size:9.5px;padding:2px 5px;"><i class="bi bi-star-fill"></i> FEATURED</span>
                        <?php endif; ?>
                      </div>
                      <div class="text-muted small text-truncate" style="max-width:320px;font-size:12px;">
                        <?= h($r['excerpt']) ?>
                      </div>
                    </div>
                  </div>
                </td>
                <td>
                  <span class="badge bg-light text-dark border text-capitalize" style="font-size:11.5px;padding:4px 8px;">
                    <?= h($r['category']) ?>
                  </span>
                </td>
                <td>
                  <span class="cell-strong"><?= h($r['author_name']) ?></span>
                  <span class="cell-sub"><i class="bi bi-clock me-1"></i><?= h($r['read_time']) ?></span>
                </td>
                <td>
                  <span class="cell-mono small"><i class="bi bi-eye me-1 text-muted"></i><?= number_format((int)$r['views_count']) ?></span>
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
                    <!-- PREVIEW ON PUBLIC SITE -->
                    <a href="../blog-details?id=<?= $r['id'] ?>" target="_blank" class="btn btn-ghost btn-xs btn-icon" title="View Public Article">
                      <i class="bi bi-box-arrow-up-right"></i>
                    </a>

                    <!-- EDIT BUTTON -->
                    <button type="button" class="btn btn-ghost btn-xs btn-icon" title="Edit Article" onclick='openEditModal(<?= json_encode($r, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                      <i class="bi bi-pencil"></i>
                    </button>

                    <!-- TOGGLE FEATURED -->
                    <button type="button" class="btn btn-ghost btn-xs btn-icon <?= !empty($r['featured']) ? 'text-warning' : 'text-muted' ?>" title="<?= !empty($r['featured']) ? 'Unmark Featured' : 'Mark Featured' ?>" onclick="toggleFeatured(<?= $r['id'] ?>)">
                      <i class="bi bi-star<?= !empty($r['featured']) ? '-fill' : '' ?>"></i>
                    </button>

                    <!-- QUICK STATUS DROPDOWN -->
                    <div class="dropdown d-inline-block">
                      <button class="btn btn-ghost btn-xs btn-icon" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Change Status">
                        <i class="bi bi-arrow-repeat"></i>
                      </button>
                      <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="font-size:12px;border-radius:0;">
                        <li><h6 class="dropdown-header text-uppercase" style="font-size:10px;letter-spacing:1px;">Change Status</h6></li>
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="quickUpdateStatus(<?= $r['id'] ?>, 'published')"><i class="bi bi-globe me-1 text-success"></i> Publish</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="quickUpdateStatus(<?= $r['id'] ?>, 'draft')"><i class="bi bi-file-earmark me-1 text-warning"></i> Set as Draft</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="quickUpdateStatus(<?= $r['id'] ?>, 'archived')"><i class="bi bi-archive me-1 text-secondary"></i> Archive</a></li>
                      </ul>
                    </div>

                    <!-- DELETE SINGLE -->
                    <button type="button" class="btn btn-ghost btn-xs btn-icon text-danger" title="Delete Article" onclick="confirmDelete(<?= $r['id'] ?>, '<?= addslashes(h($r['title'])) ?>')">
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

<!-- CREATE BLOG MODAL -->
<div class="modal fade" id="createBlogModal" tabindex="-1" aria-labelledby="createBlogModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content" style="border:1px solid var(--hairline);border-radius:0;background:var(--ivory);">
      <div class="modal-header" style="border-bottom:1px solid var(--hairline-soft);padding:18px 22px;">
        <h5 class="modal-title" id="createBlogModalTitle" style="font-family:'Cormorant Garamond',serif;font-size:1.35rem;color:var(--navy);">
          <i class="bi bi-pencil-square me-1 text-warning"></i> Create New Blog Article
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="padding:22px;">
        <form method="post" id="createBlogForm" enctype="multipart/form-data">
          <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
          <input type="hidden" name="action" value="create">

          <div class="mb-3">
            <label class="form-label" for="createTitle">Article Title *</label>
            <input type="text" class="form-control" id="createTitle" name="title" placeholder="e.g. 5 Critical Legal Documents in Nigerian Land Transactions" required>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label" for="createCategory">Category *</label>
              <select class="form-select" id="createCategory" name="category" required>
                <option value="Buying">Buying Guide</option>
                <option value="Documentation">Documentation & Legal</option>
                <option value="Renting">Renting & Tenancy</option>
                <option value="Land">Land Acquisition</option>
                <option value="Investment">Investment & Market</option>
                <option value="Architecture">Architecture & Lifestyle</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="createAuthor">Author Name</label>
              <input type="text" class="form-control" id="createAuthor" name="author_name" value="CANDIV Editorial">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="createReadTime">Estimated Read Time</label>
              <input type="text" class="form-control" id="createReadTime" name="read_time" value="5 min read">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label" for="createExcerpt">Short Excerpt (Summary)</label>
            <textarea class="form-control" id="createExcerpt" name="excerpt" rows="2" placeholder="Brief 1-2 sentence preview for search cards and listings..."></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label" for="createContent">Article Full Content *</label>
            <textarea class="form-control" id="createContent" name="content" rows="9" placeholder="Write full article here. Supports paragraphs and markdown formatting (### headings, - bullet lists, etc.)..." required></textarea>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label" for="createImgFile">Featured Cover Image (Upload File)</label>
              <input type="file" class="form-control" id="createImgFile" name="featured_image" accept="image/*">
            </div>
            <div class="col-md-6">
              <label class="form-label" for="createImgUrl">Or Image URL (Unsplash / Web link)</label>
              <input type="url" class="form-control" id="createImgUrl" name="featured_image_url" placeholder="https://images.unsplash.com/...">
            </div>
          </div>

          <div class="d-flex align-items-center justify-content-between p-3 border bg-light">
            <div class="d-flex align-items-center gap-2">
              <label for="createStatus" class="form-label mb-0 small text-uppercase fw-semibold">Status:</label>
              <select class="form-select form-select-sm" id="createStatus" name="status" style="width:130px;">
                <option value="published" selected>Published</option>
                <option value="draft">Draft</option>
              </select>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="createFeatured" name="featured" value="1">
              <label class="form-check-label small fw-semibold" for="createFeatured">
                <i class="bi bi-star text-warning"></i> Set as Featured Article
              </label>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer" style="border-top:1px solid var(--hairline-soft);padding:14px 22px;">
        <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-navy btn-sm" onclick="document.getElementById('createBlogForm').submit()">
          <i class="bi bi-check2"></i> Save & Publish
        </button>
      </div>
    </div>
  </div>
</div>

<!-- EDIT BLOG MODAL -->
<div class="modal fade" id="editBlogModal" tabindex="-1" aria-labelledby="editBlogModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content" style="border:1px solid var(--hairline);border-radius:0;background:var(--ivory);">
      <div class="modal-header" style="border-bottom:1px solid var(--hairline-soft);padding:18px 22px;">
        <h5 class="modal-title" id="editBlogModalTitle" style="font-family:'Cormorant Garamond',serif;font-size:1.35rem;color:var(--navy);">
          <i class="bi bi-pencil-square me-1 text-warning"></i> Edit Blog Article
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" style="padding:22px;">
        <form method="post" id="editBlogForm" enctype="multipart/form-data">
          <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id" id="editBlogId">

          <div class="mb-3">
            <label class="form-label" for="editTitle">Article Title *</label>
            <input type="text" class="form-control" id="editTitle" name="title" required>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label" for="editCategory">Category *</label>
              <select class="form-select" id="editCategory" name="category" required>
                <option value="Buying">Buying Guide</option>
                <option value="Documentation">Documentation & Legal</option>
                <option value="Renting">Renting & Tenancy</option>
                <option value="Land">Land Acquisition</option>
                <option value="Investment">Investment & Market</option>
                <option value="Architecture">Architecture & Lifestyle</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="editAuthor">Author Name</label>
              <input type="text" class="form-control" id="editAuthor" name="author_name">
            </div>
            <div class="col-md-4">
              <label class="form-label" for="editReadTime">Read Time</label>
              <input type="text" class="form-control" id="editReadTime" name="read_time">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label" for="editExcerpt">Short Excerpt (Summary)</label>
            <textarea class="form-control" id="editExcerpt" name="excerpt" rows="2"></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label" for="editContent">Article Content *</label>
            <textarea class="form-control" id="editContent" name="content" rows="9" required></textarea>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label" for="editImgFile">Replace Cover Image (Upload File)</label>
              <input type="file" class="form-control" id="editImgFile" name="featured_image" accept="image/*">
            </div>
            <div class="col-md-6">
              <label class="form-label" for="editImgUrl">Or Replace with Image URL</label>
              <input type="url" class="form-control" id="editImgUrl" name="featured_image_url">
            </div>
          </div>

          <div class="d-flex align-items-center justify-content-between p-3 border bg-light">
            <div class="d-flex align-items-center gap-2">
              <label for="editStatus" class="form-label mb-0 small text-uppercase fw-semibold">Status:</label>
              <select class="form-select form-select-sm" id="editStatus" name="status" style="width:130px;">
                <option value="published">Published</option>
                <option value="draft">Draft</option>
                <option value="archived">Archived</option>
              </select>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="editFeatured" name="featured" value="1">
              <label class="form-check-label small fw-semibold" for="editFeatured">
                <i class="bi bi-star text-warning"></i> Featured Article
              </label>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer" style="border-top:1px solid var(--hairline-soft);padding:14px 22px;">
        <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-navy btn-sm" onclick="document.getElementById('editBlogForm').submit()">
          <i class="bi bi-check2"></i> Save Changes
        </button>
      </div>
    </div>
  </div>
</div>

<script>
// OPEN EDIT MODAL
function openEditModal(data) {
  document.getElementById('editBlogId').value = data.id;
  document.getElementById('editTitle').value = data.title;
  document.getElementById('editCategory').value = data.category;
  document.getElementById('editAuthor').value = data.author_name;
  document.getElementById('editReadTime').value = data.read_time;
  document.getElementById('editExcerpt').value = data.excerpt;
  document.getElementById('editContent').value = data.content;
  document.getElementById('editStatus').value = data.status;
  document.getElementById('editFeatured').checked = Number(data.featured) === 1;

  var modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('editBlogModal'));
  modal.show();
}

// QUICK STATUS UPDATE
function quickUpdateStatus(id, newStatus) {
  document.getElementById('singleAction').value = 'toggle_status';
  document.getElementById('singleActionId').value = id;
  document.getElementById('singleActionStatus').value = newStatus;
  document.getElementById('singleActionForm').submit();
}

// TOGGLE FEATURED
function toggleFeatured(id) {
  document.getElementById('singleAction').value = 'toggle_featured';
  document.getElementById('singleActionId').value = id;
  document.getElementById('singleActionForm').submit();
}

// DELETE CONFIRMATION
function confirmDelete(id, title) {
  if (confirm(`Are you sure you want to permanently delete the article "${title}"?`)) {
    document.getElementById('singleAction').value = 'delete';
    document.getElementById('singleActionId').value = id;
    document.getElementById('singleActionForm').submit();
  }
}

// BULK CHECKBOXES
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
      if (selectAll) selectAll.checked = false;
    }
  }

  selectAll?.addEventListener('change', function () {
    rowBoxes.forEach(cb => {
      const row = cb.closest('tr');
      if (row.style.display !== 'none') {
        cb.checked = selectAll.checked;
      }
    });
    updateBulkBar();
  });

  rowBoxes.forEach(cb => cb.addEventListener('change', updateBulkBar));

  clearBtn?.addEventListener('click', function () {
    rowBoxes.forEach(cb => cb.checked = false);
    if (selectAll) selectAll.checked = false;
    updateBulkBar();
  });
});

// EXECUTE BULK ACTION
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

  if (confirm(`Are you sure you want to permanently delete the ${checked.length} selected articles?`)) {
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
function applyBlogFilters() {
  const status = document.getElementById('statusFilter').value;
  const category = document.getElementById('categoryFilter').value;
  const q = document.getElementById('tableSearch').value.trim();

  const params = new URLSearchParams();
  if (status) params.set('status', status);
  if (category) params.set('category', category);
  if (q) params.set('q', q);

  location.search = params.toString();
}

document.getElementById('tableSearch')?.addEventListener('keydown', function(e) {
  if (e.key === 'Enter') {
    e.preventDefault();
    applyBlogFilters();
  }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

