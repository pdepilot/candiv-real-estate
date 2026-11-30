<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/database.php';

function h($v): string {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

$isAdmin = !empty($_SESSION['admin_id']);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$ref = isset($_GET['ref']) ? trim((string)$_GET['ref']) : null;
$pdo = db();

$p = null;
$isNotFound = false;

// 1. Fetch requested property by ID or Reference Number
if ($id || $ref) {
    if ($id) {
        $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
    } else {
        $stmt = $pdo->prepare("SELECT * FROM properties WHERE reference_no = ? LIMIT 1");
        $stmt->execute([$ref]);
    }
    $p = $stmt->fetch();

    // If property exists but is not active, check permissions
    if ($p && $p['status'] !== 'active' && !$isAdmin) {
        // If it's sold or rented, still show it with status badge
        if (!in_array($p['status'], ['sold', 'rented'], true)) {
            // Draft or archived: not publicly visible
            $isNotFound = true;
            $p = null;
        }
    }

    if (!$p) {
        $isNotFound = true;
    }
}

// 2. If no specific property requested, fetch the most recent active property
if (!$p && !$isNotFound) {
    $stmt = $pdo->query("SELECT * FROM properties WHERE status='active' ORDER BY featured DESC, created_at DESC LIMIT 1");
    $p = $stmt->fetch();
}

// 3. Fallback demo only if database has zero properties
if (!$p && !$isNotFound) {
    $p = [
        'id' => 1,
        'reference_no' => 'CND-2048',
        'title' => 'Luxury 5-Bedroom Duplex with BQ',
        'property_type' => 'building',
        'listing_type' => 'sale',
        'location' => 'New Owerri',
        'state' => 'Imo State',
        'price' => 165000000,
        'bedrooms' => '5',
        'bathrooms' => 6,
        'plots' => 1.5,
        'description' => "This professionally finished five-bedroom detached duplex offers generous living spaces, modern interiors, a fitted kitchen, en-suite bedrooms and a separate boys' quarters. The property is situated within a developed residential neighbourhood with good road access and essential services.\n\nThe ground floor contains a large living room, dining space, visitor's room, guest convenience and fitted kitchen. The upper floor includes spacious bedrooms, a family lounge, balconies and storage areas.",
        'title_document' => 'Certificate of Occupancy (C of O)',
        'status' => 'active',
        'featured' => 1,
        'cover_image' => 'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1400&q=88',
        'video_path' => null,
        'created_at' => date('Y-m-d H:i:s')
    ];
}

// 4. Fetch all real-time images for the property
$allImages = [];
$seenImages = [];

if ($p) {
    // Add cover image first if available
    if (!empty($p['cover_image'])) {
        $allImages[] = $p['cover_image'];
        $seenImages[$p['cover_image']] = true;
    }

    // Fetch all gallery images uploaded to property_images
    if (!empty($p['id'])) {
        $imgStmt = $pdo->prepare("SELECT image_path FROM property_images WHERE property_id = ? ORDER BY sort_order ASC, id ASC");
        $imgStmt->execute([(int)$p['id']]);
        $rows = $imgStmt->fetchAll();
        foreach ($rows as $row) {
            $path = $row['image_path'];
            if (!empty($path) && !isset($seenImages[$path])) {
                $allImages[] = $path;
                $seenImages[$path] = true;
            }
        }
    }

    // Default image if none uploaded
    if (empty($allImages)) {
        $allImages[] = 'https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1400&q=88';
    }

    // Fetch similar / related properties
    $relStmt = $pdo->prepare("SELECT id, title, location, state, price, listing_type, cover_image, bedrooms, bathrooms, plots FROM properties WHERE status='active' AND id <> ? AND (property_type = ? OR location LIKE ?) ORDER BY featured DESC, created_at DESC LIMIT 3");
    $relStmt->execute([(int)$p['id'], $p['property_type'], '%' . $p['location'] . '%']);
    $related = $relStmt->fetchAll();

    if (empty($related)) {
        $relFallback = $pdo->prepare("SELECT id, title, location, state, price, listing_type, cover_image, bedrooms, bathrooms, plots FROM properties WHERE status='active' AND id <> ? ORDER BY featured DESC, created_at DESC LIMIT 3");
        $relFallback->execute([(int)$p['id']]);
        $related = $relFallback->fetchAll();
    }

    $formattedPrice = '₦' . number_format((float)$p['price']) . ($p['listing_type'] === 'rent' ? ' / year' : '');
    $listingLabel = $p['listing_type'] === 'rent' ? 'For Rent' : 'For Sale';
    $imgCount = count($allImages);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= $p ? h(substr(strip_tags($p['description']), 0, 160)) : 'Property details on CANDIV Real Estate' ?>">
  <meta name="author" content="CANDIV Real Estate">
  <meta name="theme-color" content="#071722">
  <title><?= $p ? h($p['title']) . ' | CANDIV Real Estate' : 'Property Not Found | CANDIV Real Estate' ?></title>
  <link rel="icon" type="image/png" href="img/candivlogo.png">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Cormorant+Garamond:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    :root {
      --navy: #071722;
      --navy2: #0b2735;
      --gold: #d6b46a;
      --gold-light: #f1d69a;
      --gold-dark: #b89347;
      --cream: #f7f4ed;
      --paper: #fcfbf8;
      --white: #fff;
      --ink: #17242d;
      --muted: #6d7a82;
      --line: rgba(9, 35, 48, .13);
      --success: #2f7d4a;
      --danger: #b23b3b;
      --warning: #c2881b;
      --shadow: 0 22px 65px rgba(7, 23, 34, .12);
      --container: min(1240px, calc(100% - 40px));
      --transition: 260ms ease;
    }

    * { box-sizing: border-box; margin: 0; padding: 0 }
    html { scroll-behavior: smooth }
    body { font-family: "DM Sans", sans-serif; background: var(--paper); color: var(--ink); line-height: 1.65 }
    a { color: inherit; text-decoration: none }
    img { display: block; width: 100% }
    button, input, select, textarea { font: inherit }
    button { cursor: pointer }
    .container { width: var(--container); margin: auto }
    h1, h2, h3, h4 { font-family: "Cormorant Garamond", serif; line-height: 1.08 }

    /* HEADER */
    .header { position: fixed; inset: 0 0 auto; z-index: 1000; transition: var(--transition); border-bottom: 1px solid rgba(255, 255, 255, .13) }
    .header.scrolled { background: rgba(7, 23, 34, .97); backdrop-filter: blur(18px); box-shadow: 0 12px 35px rgba(0, 0, 0, .15) }
    .nav { min-height: 88px; display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 30px }
    .brand { display: inline-flex; flex-direction: column; width: max-content; color: var(--white) }
    .brand-name { font-family: "Cormorant Garamond", serif; font-size: 1.8rem; line-height: .9; letter-spacing: .15em; font-weight: 700 }
    .brand-subtitle { color: var(--gold-light); font-size: .61rem; letter-spacing: .32em; text-transform: uppercase; margin-top: 8px }
    .nav-links { display: flex; align-items: center; gap: 28px; justify-content: center }
    .nav-links a { color: var(--white); font-size: .83rem; text-transform: uppercase; letter-spacing: .18em; opacity: .86; transition: var(--transition) }
    .nav-links a:hover, .nav-links a.active { opacity: 1; color: var(--gold-light) }
    .nav-actions { display: flex; justify-content: flex-end; align-items: center; gap: 14px }
    .icon-btn { width: 44px; height: 44px; border-radius: 50%; border: 1px solid rgba(255, 255, 255, .2); background: transparent; color: var(--white); display: grid; place-items: center; transition: var(--transition) }
    .icon-btn:hover { border-color: var(--gold); color: var(--gold-light) }
    .menu-toggle { display: none; font-size: 1.25rem }
    .btn { display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 13px 26px; border-radius: 2px; font-size: .78rem; text-transform: uppercase; letter-spacing: .18em; font-weight: 600; transition: var(--transition); border: 1px solid transparent }
    .btn-primary { background: var(--gold); color: var(--navy); border-color: var(--gold) }
    .btn-primary:hover { background: var(--white); border-color: var(--white) }

    /* ADMIN NOTICE BANNER */
    .admin-preview-bar { background: #162a39; color: #fff; padding: 12px 20px; font-size: .82rem; border-bottom: 1px solid rgba(214,180,106,.3); display: flex; justify-content: space-between; align-items: center; gap: 14px; position: sticky; top: 0; z-index: 1001; }
    .admin-preview-bar .badge-status { background: var(--gold); color: var(--navy); font-weight: 700; padding: 3px 8px; text-transform: uppercase; font-size: .7rem; letter-spacing: .1em; border-radius: 2px; }
    .admin-preview-bar a { color: var(--gold-light); text-decoration: underline; font-weight: 600; }

    /* HERO SECTION */
    .page-hero { padding: 130px 0 45px; background: linear-gradient(180deg, #071722, #0b2735); color: var(--white) }
    .breadcrumb { font-size: .75rem; letter-spacing: .18em; text-transform: uppercase; margin-bottom: 22px; color: rgba(255, 255, 255, .7); display: flex; gap: 10px; align-items: center }
    .breadcrumb a:hover { color: var(--gold-light) }
    .hero-grid { display: grid; grid-template-columns: 1fr auto; gap: 30px; align-items: end }
    .eyebrow { display: inline-flex; align-items: center; gap: 8px; font-size: .72rem; letter-spacing: .25em; text-transform: uppercase; color: var(--gold-light); margin-bottom: 10px }
    .status-pill { display: inline-block; padding: 3px 10px; font-size: .68rem; letter-spacing: .12em; text-transform: uppercase; font-weight: 700; border-radius: 2px; }
    .status-pill.active { background: rgba(47, 125, 74, .25); color: #7de09e; border: 1px solid rgba(125, 224, 158, .4); }
    .status-pill.draft { background: rgba(194, 136, 27, .25); color: #ffdc7a; border: 1px solid rgba(255, 220, 122, .4); }
    .status-pill.sold { background: rgba(178, 59, 59, .25); color: #ffa3a3; border: 1px solid rgba(255, 163, 163, .4); }
    .status-pill.rented { background: rgba(59, 130, 246, .25); color: #93c5fd; border: 1px solid rgba(147, 197, 253, .4); }

    .page-hero h1 { font-size: clamp(2rem, 4vw, 3.2rem); margin-bottom: 10px }
    .location { font-size: .95rem; color: rgba(255, 255, 255, .78); margin-bottom: 22px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .hero-actions { display: flex; gap: 14px; flex-wrap: wrap }
    .hero-actions .btn.gold { background: var(--gold); color: var(--navy) }
    .hero-actions .btn.gold:hover { background: var(--white) }
    .hero-actions .btn.outline { border-color: rgba(255, 255, 255, .28); color: var(--white) }
    .hero-actions .btn.outline:hover, .hero-actions .btn.outline.saved { border-color: var(--gold); color: var(--gold-light) }
    .hero-price { font-family: "Cormorant Garamond", serif; font-size: clamp(2rem, 3.4vw, 2.9rem); color: var(--gold-light); font-weight: 700; white-space: nowrap; text-align: right; }

    /* GALLERY SECTION - DYNAMIC LAYOUTS */
    .gallery { padding: 36px 0 30px }

    /* 1 Image Layout */
    .gallery-grid.count-1 { display: grid; grid-template-columns: 1fr; height: 480px; gap: 0; }
    .gallery-grid.count-1 .gallery-item { height: 100%; }

    /* 2 Images Layout */
    .gallery-grid.count-2 { display: grid; grid-template-columns: 1fr 1fr; height: 440px; gap: 12px; }

    /* 3 Images Layout */
    .gallery-grid.count-3 { display: grid; grid-template-columns: 2fr 1fr; grid-template-rows: 215px 215px; gap: 12px; }
    .gallery-grid.count-3 .gallery-item:first-child { grid-row: span 2; }

    /* 4 Images Layout */
    .gallery-grid.count-4 { display: grid; grid-template-columns: 2fr 1fr 1fr; grid-template-rows: 215px 215px; gap: 12px; }
    .gallery-grid.count-4 .gallery-item:first-child { grid-row: span 2; }
    .gallery-grid.count-4 .gallery-item:nth-child(4) { grid-column: span 2; }

    /* 5+ Images Layout */
    .gallery-grid.count-5 { display: grid; grid-template-columns: 2fr 1fr 1fr; grid-template-rows: 220px 220px; gap: 12px }
    .gallery-grid.count-5 .gallery-item:first-child { grid-row: span 2 }

    .gallery-item { position: relative; overflow: hidden; background: #e5e5df; cursor: pointer; }
    .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .5s cubic-bezier(0.16, 1, 0.3, 1); }
    .gallery-item:hover img { transform: scale(1.04) }

    .gallery-badge { position: absolute; bottom: 14px; right: 14px; background: rgba(7, 23, 34, .88); color: var(--white); border: 1px solid rgba(255, 255, 255, .3); padding: 9px 18px; font-size: .76rem; letter-spacing: .15em; text-transform: uppercase; backdrop-filter: blur(8px); display: inline-flex; align-items: center; gap: 8px; z-index: 2; transition: var(--transition); }
    .gallery-badge:hover { background: var(--gold); color: var(--navy); border-color: var(--gold); }

    .gallery-overlay-count { position: absolute; inset: 0; background: rgba(7, 23, 34, .7); display: grid; place-items: center; color: #fff; font-family: "Cormorant Garamond", serif; font-size: 2rem; z-index: 2; backdrop-filter: blur(3px); transition: var(--transition); }
    .gallery-overlay-count:hover { background: rgba(7, 23, 34, .55); }
    .gallery-overlay-count span { display: block; font-size: .85rem; font-family: "DM Sans", sans-serif; letter-spacing: .15em; text-transform: uppercase; margin-top: 4px; color: var(--gold-light); }

    /* FILMSTRIP THUMBNAILS */
    .gallery-strip { display: flex; gap: 10px; overflow-x: auto; padding: 14px 0 24px; scrollbar-width: thin; }
    .gallery-strip::-webkit-scrollbar { height: 6px; }
    .gallery-strip::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 3px; }
    .strip-thumb { flex: 0 0 100px; height: 72px; border: 2px solid transparent; overflow: hidden; cursor: pointer; opacity: .75; transition: var(--transition); background: #eee; }
    .strip-thumb:hover, .strip-thumb.active { opacity: 1; border-color: var(--gold); }
    .strip-thumb img { width: 100%; height: 100%; object-fit: cover; }

    /* MAIN SPECS LAYOUT */
    .main-layout { display: grid; grid-template-columns: 1fr 370px; gap: 36px; padding-bottom: 90px }
    .card { background: var(--white); border: 1px solid var(--line); box-shadow: var(--shadow); margin-bottom: 30px }
    .card-head { padding: 22px 28px; border-bottom: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center }
    .card-head h2 { font-size: 1.55rem }
    .card-head span { font-size: .75rem; letter-spacing: .15em; text-transform: uppercase; color: var(--gold) }
    .card-body { padding: 28px }
    .summary-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px }
    .summary-item { text-align: center; border: 1px solid var(--line); padding: 18px 12px; background: var(--cream) }
    .summary-item strong { display: block; font-family: "Cormorant Garamond", serif; font-size: 1.6rem; color: var(--navy); line-height: 1 }
    .summary-item span { font-size: .7rem; letter-spacing: .16em; text-transform: uppercase; color: var(--muted); margin-top: 6px; display: block }
    .description p { margin-bottom: 14px; color: var(--muted); line-height: 1.8; white-space: pre-line; }
    .amenities { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px }
    .amenity { border: 1px solid var(--line); padding: 12px 14px; font-size: .83rem; background: var(--paper); display: flex; align-items: center; gap: 8px }
    .amenity i { color: var(--gold); font-size: 1rem; }
    .document-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px }
    .doc { border: 1px solid var(--line); padding: 16px; background: var(--cream) }
    .doc strong { display: block; font-size: .84rem; margin-bottom: 4px; color: var(--navy) }
    .doc span { font-size: .76rem; color: var(--muted) }
    .video-wrap video { width: 100%; max-height: 480px; background: #000; border: 1px solid var(--line); }
    .map-box { height: 180px; background: #e3e6e8; border: 1px solid var(--line); display: grid; place-items: center; padding: 20px; text-align: center }
    .map-box p { font-size: .8rem; color: var(--muted); max-width: 520px; margin-top: 6px; }

    /* SIDEBAR */
    .sidebar { position: sticky; top: 110px; height: max-content }
    .agent-top { display: flex; gap: 16px; align-items: center; margin-bottom: 16px }
    .agent-avatar { width: 62px; height: 62px; border-radius: 50%; object-fit: cover; border: 2px solid var(--gold) }
    .agent-top h3 { font-size: 1.35rem }
    .agent-top span { font-size: .74rem; text-transform: uppercase; letter-spacing: .12em; color: var(--muted) }
    .contact-list { margin-top: 14px; display: grid; gap: 10px }
    .contact-list a { font-size: .84rem; color: var(--navy); font-weight: 600; display: inline-flex; align-items: center; gap: 8px }
    .contact-list a:hover { color: var(--gold-dark) }
    .inspection-form { display: grid; gap: 12px }
    .inspection-form input, .inspection-form select, .inspection-form textarea { width: 100%; padding: 12px; border: 1px solid var(--line); background: var(--paper) }
    .inspection-form textarea { resize: vertical; min-height: 80px }
    .inspection-form button { background: var(--navy); color: var(--white); border: none; padding: 13px; text-transform: uppercase; letter-spacing: .18em; font-size: .78rem; font-weight: 600; transition: var(--transition) }
    .inspection-form button:hover { background: var(--gold); color: var(--navy) }
    .form-status { font-size: .8rem; margin-top: 6px; font-weight: 600 }
    .mortgage-card label { display: block; font-size: .75rem; letter-spacing: .12em; text-transform: uppercase; color: var(--muted); margin: 10px 0 4px }
    .mortgage-card input { width: 100%; padding: 10px; border: 1px solid var(--line); background: var(--paper) }
    .estimate { margin-top: 16px; padding: 14px; background: var(--cream); border: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center }
    .estimate strong { font-family: "Cormorant Garamond", serif; font-size: 1.4rem; color: var(--navy) }

    /* RELATED PROPERTIES */
    .related { padding: 50px 0 90px; background: var(--cream); border-top: 1px solid var(--line) }
    .section-label { font-size: .72rem; letter-spacing: .25em; text-transform: uppercase; color: var(--gold-dark); display: block; margin-bottom: 8px }
    .section-title { font-size: clamp(1.8rem, 3vw, 2.4rem); margin-bottom: 30px }
    .related-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px }
    .property-card { background: var(--white); border: 1px solid var(--line); overflow: hidden; box-shadow: 0 14px 40px rgba(7, 23, 34, .08); transition: var(--transition); }
    .property-card:hover { transform: translateY(-4px); box-shadow: 0 18px 45px rgba(7, 23, 34, .14); }
    .property-card img { height: 210px; object-fit: cover }
    .property-card .property-body { padding: 20px }
    .property-card h3 { font-size: 1.25rem; margin-bottom: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .property-card p { font-size: .84rem; color: var(--muted); margin-bottom: 14px }
    .property-footer { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--line); padding-top: 12px }
    .property-footer strong { font-family: "Cormorant Garamond", serif; font-size: 1.2rem; color: var(--navy) }
    .property-footer a { color: var(--gold-dark); font-size: .76rem; letter-spacing: .14em; text-transform: uppercase; font-weight: 600 }

    /* 404 NOT FOUND STATE */
    .not-found-box { padding: 160px 0 120px; text-align: center; }
    .not-found-box h1 { font-size: 3rem; margin-bottom: 16px; color: var(--navy); }
    .not-found-box p { color: var(--muted); max-width: 520px; margin: 0 auto 30px; }

    /* FOOTER */
    .footer { background: #051018; color: var(--white); padding: 70px 0 30px; border-top: 1px solid rgba(255, 255, 255, .08) }
    .footer-grid { display: grid; grid-template-columns: 1.6fr 1fr 1fr 1fr; gap: 40px; margin-bottom: 50px }
    .footer-grid h4 { font-size: 1.15rem; margin-bottom: 16px; color: var(--gold-light) }
    .footer-grid ul { list-style: none; display: grid; gap: 9px; font-size: .84rem }
    .footer-grid ul a { opacity: .75; transition: var(--transition) }
    .footer-grid ul a:hover { opacity: 1; color: var(--gold-light) }
    .footer-bottom { border-top: 1px solid rgba(255, 255, 255, .1); padding-top: 24px; font-size: .76rem; display: flex; justify-content: space-between; opacity: .7 }

    /* LIGHTBOX MODAL */
    .lightbox { position: fixed; inset: 0; background: rgba(0, 0, 0, .94); z-index: 2000; display: none; place-items: center; padding: 20px }
    .lightbox.open { display: grid }
    .lightbox-wrap { position: relative; max-width: min(1100px, 94vw); max-height: 86vh; display: flex; flex-direction: column; align-items: center; }
    .lightbox img { max-width: 100%; max-height: 76vh; object-fit: contain; box-shadow: 0 10px 40px rgba(0,0,0,.5); }
    .lightbox-caption { color: #fff; margin-top: 12px; font-size: .84rem; letter-spacing: .1em; text-transform: uppercase; color: var(--gold-light); display: flex; justify-content: space-between; width: 100%; }
    .lightbox-close, .lightbox-prev, .lightbox-next { position: absolute; background: rgba(7, 23, 34, .7); border: 1px solid rgba(255, 255, 255, .3); color: #fff; width: 48px; height: 48px; font-size: 1.6rem; display: grid; place-items: center; transition: var(--transition); z-index: 10; }
    .lightbox-close:hover, .lightbox-prev:hover, .lightbox-next:hover { background: var(--gold); color: var(--navy); border-color: var(--gold); }
    .lightbox-close { top: 20px; right: 20px }
    .lightbox-prev { left: 20px; top: 50%; transform: translateY(-50%) }
    .lightbox-next { right: 20px; top: 50%; transform: translateY(-50%) }

    .back-top { position: fixed; right: 24px; bottom: 24px; width: 44px; height: 44px; border-radius: 50%; border: 1px solid var(--line); background: var(--navy); color: var(--white); display: grid; place-items: center; opacity: 0; pointer-events: none; transition: var(--transition); z-index: 900 }
    .back-top.visible { opacity: 1; pointer-events: all }

    @media (max-width: 980px) {
      .nav { grid-template-columns: 1fr auto }
      .nav-links {
        display: none;
        position: fixed;
        top: 88px;
        left: 0;
        right: 0;
        z-index: 1100;
        flex-direction: column;
        align-items: stretch;
        gap: 0;
        background: #071722;
        padding: 14px 20px 25px;
      }
      .nav-links.open { display: flex }
      .nav-links a { display: block; padding: 16px 0 }
      .nav-actions > :not(.menu-toggle) { display: none }
      .menu-toggle { display: grid }
      .main-layout { grid-template-columns: 1fr }
      .sidebar { position: static }
      .gallery-grid.count-3, .gallery-grid.count-4, .gallery-grid.count-5 { grid-template-columns: 1fr 1fr; grid-template-rows: auto }
      .gallery-grid.count-3 .gallery-item:first-child, .gallery-grid.count-4 .gallery-item:first-child, .gallery-grid.count-5 .gallery-item:first-child { grid-row: auto; height: 260px }
      .gallery-item { height: 180px }
      .summary-grid { grid-template-columns: repeat(2, 1fr) }
      .amenities { grid-template-columns: repeat(2, 1fr) }
      .related-grid { grid-template-columns: 1fr }
      .footer-grid { grid-template-columns: 1fr 1fr }
    }
    @media (max-width: 640px) {
      .hero-grid { grid-template-columns: 1fr }
      .hero-price { text-align: left; margin-top: 10px; }
      .gallery-grid.count-2, .gallery-grid.count-3, .gallery-grid.count-4, .gallery-grid.count-5 { grid-template-columns: 1fr }
      .gallery-item { height: 220px }
      .document-grid { grid-template-columns: 1fr }
      .footer-grid { grid-template-columns: 1fr }
      .footer-bottom { flex-direction: column; gap: 8px }
      .lightbox-prev { left: 10px; }
      .lightbox-next { right: 10px; }
    }
  </style>
</head>

<body>
  <?php if ($isAdmin && $p): ?>
    <div class="admin-preview-bar">
      <div>
        <i class="bi bi-shield-lock-fill text-warning me-1"></i>
        <strong>Admin Preview Mode:</strong> This property is currently
        <span class="badge-status"><?= h($p['status']) ?></span>
        &middot; Reference: <strong><?= h($p['reference_no']) ?></strong>
      </div>
      <div class="d-flex gap-2">
        <a href="admin/admin-properties.php"><i class="bi bi-gear-fill me-1"></i>Manage in Admin Portal</a>
      </div>
    </div>
  <?php endif; ?>

  <!-- HEADER -->
  <header class="header" id="header">
    <div class="container nav">
      <a href="index" class="brand" aria-label="CANDIV Real Estate homepage">
        <span class="brand-name">CANDIV</span>
        <span class="brand-subtitle">REAL ESTATE</span>
      </a>

      <nav class="nav-links" id="navLinks" aria-label="Main navigation">
        <a href="index">Home</a>
        <a href="properties" class="active">Properties</a>
        <a href="rent">Rent</a>
        <a href="land">Land</a>
        <a href="about">About</a>
        <a href="services">Services</a>
        <a href="blog">Blog</a>
        <a href="contact">Contact</a>
      </nav>

      <div class="nav-actions">
        <a class="icon-btn" href="favourites" aria-label="Saved properties" title="Saved Properties">♡</a>
        <a class="btn btn-primary" href="list-property">List Property</a>
        <button class="icon-btn menu-toggle" id="menuToggle" aria-label="Open navigation" aria-expanded="false">☰</button>
      </div>
    </div>
  </header>

  <main>
    <?php if ($isNotFound || !$p): ?>
      <!-- NOT FOUND STATE -->
      <section class="not-found-box container">
        <h1>Listing Not Available</h1>
        <p>The property you are looking for may have been archived, sold, or is pending verification by our team.</p>
        <div class="d-flex gap-3 justify-content-center">
          <a class="btn btn-primary" href="properties">Browse Active Properties</a>
          <a class="btn" style="border:1px solid var(--navy);color:var(--navy);" href="contact">Contact Advisory</a>
        </div>
      </section>
    <?php else: ?>
      <!-- HERO SECTION -->
      <section class="page-hero">
        <div class="container">
          <div class="breadcrumb">
            <a href="index">Home</a><span>›</span>
            <a href="properties">Properties</a><span>›</span>
            <span><?= h($p['reference_no']) ?></span>
          </div>
          <div class="hero-grid">
            <div>
              <div class="eyebrow">
                <span><?= h(ucfirst($p['property_type'])) ?> &middot; <?= h($listingLabel) ?></span>
                <span class="status-pill <?= h($p['status']) ?>"><?= h(ucfirst($p['status'])) ?></span>
                <?php if (!empty($p['featured'])): ?>
                  <span class="status-pill active" style="background:rgba(214,180,106,.25);color:var(--gold-light);border-color:var(--gold);">Featured</span>
                <?php endif; ?>
              </div>
              <h1><?= h($p['title']) ?></h1>
              <p class="location">
                <i class="bi bi-geo-alt-fill" style="color:var(--gold)"></i>
                <?= h($p['location']) ?><?= !empty($p['state']) ? ', ' . h($p['state']) : '' ?>
                &middot; Ref: <strong><?= h($p['reference_no']) ?></strong>
                &middot; Listed <?= date('M j, Y', strtotime($p['created_at'])) ?>
              </p>
              <div class="hero-actions">
                <a class="btn gold" href="#inspection"><i class="bi bi-calendar2-check"></i> Book Inspection</a>
                <button class="btn outline" id="saveProperty" type="button">♡ Save Property</button>
                <button class="btn outline" id="shareProperty" type="button"><i class="bi bi-share"></i> Share</button>
              </div>
            </div>
            <div class="hero-price">
              <div><?= h($formattedPrice) ?></div>
              <?php if (!empty($p['title_document'])): ?>
                <span style="font-size:.78rem;font-family:'DM Sans',sans-serif;color:rgba(255,255,255,.75);display:block;font-weight:400;margin-top:4px;">
                  <i class="bi bi-patch-check-fill text-warning"></i> <?= h($p['title_document']) ?>
                </span>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </section>

      <!-- DYNAMIC REAL-TIME GALLERY -->
      <section class="gallery">
        <div class="container">
          <?php
            $gridClass = 'count-5';
            if ($imgCount === 1) $gridClass = 'count-1';
            elseif ($imgCount === 2) $gridClass = 'count-2';
            elseif ($imgCount === 3) $gridClass = 'count-3';
            elseif ($imgCount === 4) $gridClass = 'count-4';
          ?>
          <div class="gallery-grid <?= $gridClass ?>" id="galleryGrid">
            <?php
              $displayImgs = array_slice($allImages, 0, min(5, $imgCount));
              foreach ($displayImgs as $idx => $imgSrc):
                $isLast = ($idx === 4 && $imgCount > 5);
            ?>
              <div class="gallery-item" data-index="<?= $idx ?>" onclick="openLightbox(<?= $idx ?>)">
                <img src="<?= h($imgSrc) ?>" alt="<?= h($p['title']) ?> - Image <?= $idx + 1 ?>" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1600047509807-ba8f99d2cdde?auto=format&fit=crop&w=1400&q=88'">
                <?php if ($isLast): ?>
                  <div class="gallery-overlay-count">
                    <div>
                      +<?= $imgCount - 5 ?>
                      <span>More Photos</span>
                    </div>
                  </div>
                <?php elseif ($idx === 0): ?>
                  <div class="gallery-badge">
                    <i class="bi bi-images"></i> <?= $imgCount ?> <?= $imgCount === 1 ? 'Photo' : 'Photos' ?>
                  </div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>

          <!-- FILMSTRIP THUMBNAILS (IF MULTIPLE IMAGES) -->
          <?php if ($imgCount > 1): ?>
            <div class="gallery-strip" id="galleryStrip">
              <?php foreach ($allImages as $idx => $imgSrc): ?>
                <div class="strip-thumb <?= $idx === 0 ? 'active' : '' ?>" onclick="openLightbox(<?= $idx ?>)" data-thumb="<?= $idx ?>" title="Photo <?= $idx + 1 ?>">
                  <img src="<?= h($imgSrc) ?>" alt="Thumb <?= $idx + 1 ?>" loading="lazy">
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </section>

      <!-- MAIN SPECS LAYOUT -->
      <div class="container main-layout">
        <div>
          <!-- OVERVIEW SPECIFICATIONS -->
          <section class="card">
            <div class="card-head">
              <h2>Property Overview</h2>
              <span><i class="bi bi-shield-check"></i> Verified Listing</span>
            </div>
            <div class="card-body summary-grid">
              <div class="summary-item">
                <strong><?= !empty($p['bedrooms']) ? h($p['bedrooms']) : '—' ?></strong>
                <span>Bedrooms</span>
              </div>
              <div class="summary-item">
                <strong><?= !empty($p['bathrooms']) ? (int)$p['bathrooms'] : '—' ?></strong>
                <span>Bathrooms</span>
              </div>
              <div class="summary-item">
                <strong><?= !empty($p['plots']) ? (float)$p['plots'] . ' Plots' : 'Standard' ?></strong>
                <span>Land Size</span>
              </div>
              <div class="summary-item">
                <strong><?= h(ucfirst($p['property_type'])) ?></strong>
                <span>Property Type</span>
              </div>
            </div>
          </section>

          <!-- DESCRIPTION -->
          <section class="card description">
            <div class="card-head">
              <h2>Property Description</h2>
              <span>Ref: <?= h($p['reference_no']) ?></span>
            </div>
            <div class="card-body">
              <p><?= nl2br(h($p['description'])) ?></p>
            </div>
          </section>

          <!-- AMENITIES & HIGHLIGHTS -->
          <section class="card">
            <div class="card-head">
              <h2>Features & Amenities</h2>
              <span>Highlights</span>
            </div>
            <div class="card-body amenities">
              <div class="amenity"><i class="bi bi-check-circle-fill"></i> Prime Accessible Location</div>
              <div class="amenity"><i class="bi bi-check-circle-fill"></i> Verified Legal Documentation</div>
              <?php if (!empty($p['bedrooms'])): ?>
                <div class="amenity"><i class="bi bi-check-circle-fill"></i> Generous Bedroom Layout</div>
              <?php endif; ?>
              <?php if (!empty($p['bathrooms'])): ?>
                <div class="amenity"><i class="bi bi-check-circle-fill"></i> Modern Bathrooms & Fixtures</div>
              <?php endif; ?>
              <?php if (!empty($p['plots'])): ?>
                <div class="amenity"><i class="bi bi-check-circle-fill"></i> <?= (float)$p['plots'] ?> Plots of Land</div>
              <?php endif; ?>
              <div class="amenity"><i class="bi bi-check-circle-fill"></i> Gated Security Provision</div>
              <div class="amenity"><i class="bi bi-check-circle-fill"></i> Electricity & Clean Water</div>
              <div class="amenity"><i class="bi bi-check-circle-fill"></i> Dedicated Parking Space</div>
              <div class="amenity"><i class="bi bi-check-circle-fill"></i> Interlocked Access Driveway</div>
            </div>
          </section>

          <!-- DOCUMENTATION -->
          <section class="card">
            <div class="card-head">
              <h2>Property Documentation</h2>
              <span>Legal Verification</span>
            </div>
            <div class="card-body document-grid">
              <div class="doc">
                <strong>Title Document</strong>
                <span><?= h($p['title_document'] ?: 'Deed of Assignment & Registered Survey') ?></span>
              </div>
              <div class="doc">
                <strong>Survey Plan</strong>
                <span>Registered Coordinate Survey Available</span>
              </div>
              <div class="doc">
                <strong>Listing Status</strong>
                <span class="text-capitalize"><?= h($p['status']) ?> (<?= h($listingLabel) ?>)</span>
              </div>
              <div class="doc">
                <strong>Inspection Verification</strong>
                <span>Available for physical & virtual scheduling</span>
              </div>
            </div>
          </section>

          <!-- VIDEO TOUR (IF PRESENT) -->
          <?php if (!empty($p['video_path'])): ?>
            <section class="card video-wrap">
              <div class="card-head">
                <h2>Property Video Tour</h2>
                <span><i class="bi bi-camera-video-fill"></i> High Definition</span>
              </div>
              <div class="card-body">
                <video controls playsinline preload="metadata" src="<?= h($p['video_path']) ?>" poster="<?= h($allImages[0] ?? '') ?>">
                  Your browser does not support HTML5 video.
                </video>
              </div>
            </section>
          <?php endif; ?>

          <!-- LOCATION -->
          <section class="card">
            <div class="card-head">
              <h2>Location & Directions</h2>
              <span><?= h($p['location']) ?></span>
            </div>
            <div class="map-box">
              <div>
                <strong style="color:var(--navy);font-size:1.05rem;"><?= h($p['location']) ?><?= !empty($p['state']) ? ', ' . h($p['state']) : '' ?></strong>
                <p>Exact property coordinates, estate gates and route directions are provided to confirmed inspection clients by our lead property consultant.</p>
              </div>
            </div>
          </section>
        </div>

        <!-- SIDEBAR -->
        <aside class="sidebar">
          <!-- AGENT CONSULTANT -->
          <section class="card agent-card">
            <div class="agent-top">
              <img class="agent-avatar" src="img/candivlogo.png" alt="CANDIV Consultant" onerror="this.src='https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=300&q=85'">
              <div>
                <h3>CANDIV Advisory</h3>
                <span>Prime Property Consultant</span>
              </div>
            </div>
            <p style="color:var(--muted);font-size:.82rem;margin-bottom:12px;">Contact our advisory desk directly for pricing inquiries, deed verification and scheduled inspections.</p>
            <div class="contact-list">
              <a href="tel:+2347071460320"><i class="bi bi-telephone-fill text-warning"></i> Call: +234 707 146 0320</a>
              <a href="mailto:candivgroup@gmail.com"><i class="bi bi-envelope-fill text-warning"></i> Email: candivgroup@gmail.com</a>
              <a href="https://wa.me/2347071460320?text=Hello%20CANDIV,%20I%20am%20inquiring%20about%20property%20<?= urlencode($p['reference_no']) ?>" target="_blank"><i class="bi bi-whatsapp text-success"></i> WhatsApp Chat</a>
            </div>
          </section>

          <!-- INSPECTION BOOKING FORM -->
          <section class="card" id="inspection">
            <div class="card-head">
              <h2>Book Site Inspection</h2>
              <span>Direct Sync</span>
            </div>
            <div class="card-body">
              <form class="inspection-form" id="inspectionForm">
                <input type="hidden" name="property_reference" value="<?= h($p['reference_no']) ?>">
                <input type="hidden" name="property_type" value="<?= h($p['property_type']) ?>">
                <input type="hidden" name="location" value="<?= h($p['location']) ?>">

                <div>
                  <label style="font-size:.72rem;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:4px;">Full Name *</label>
                  <input id="inspectionName" name="name" type="text" placeholder="e.g. Chukwuma Obi" required>
                </div>
                <div>
                  <label style="font-size:.72rem;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:4px;">Phone Number *</label>
                  <input id="inspectionPhone" name="phone" type="tel" placeholder="e.g. 08012345678" required>
                </div>
                <div>
                  <label style="font-size:.72rem;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:4px;">Email Address *</label>
                  <input id="inspectionEmail" name="email" type="email" placeholder="e.g. obi@example.com" required>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                  <div>
                    <label style="font-size:.72rem;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:4px;">Date *</label>
                    <input id="inspectionDate" name="date" type="date" required min="<?= date('Y-m-d') ?>">
                  </div>
                  <div>
                    <label style="font-size:.72rem;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:4px;">Time *</label>
                    <select id="inspectionTime" name="time" required>
                      <option value="">Select time</option>
                      <option>9:00 AM</option>
                      <option>11:00 AM</option>
                      <option>1:00 PM</option>
                      <option>3:00 PM</option>
                    </select>
                  </div>
                </div>
                <div>
                  <label style="font-size:.72rem;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);display:block;margin-bottom:4px;">Special Notes</label>
                  <textarea id="inspectionMessage" name="message" placeholder="Number of attendees, transport requirements, etc."></textarea>
                </div>
                <button type="submit" id="inspectionSubmitBtn">Submit Inspection Request</button>
                <div class="form-status" id="inspectionStatus"></div>
              </form>
            </div>
          </section>

          <!-- PAYMENT ESTIMATE CALCULATOR -->
          <section class="card mortgage-card">
            <div class="card-head">
              <h2>Payment Estimator</h2>
              <span>Installment Plan</span>
            </div>
            <div class="card-body">
              <label>Property Price (₦)</label>
              <input id="calcPrice" type="number" value="<?= (float)$p['price'] ?>">
              <label>Initial Deposit (%)</label>
              <input id="calcDeposit" type="number" value="30" min="0" max="100">
              <label>Payment Period (Months)</label>
              <input id="calcMonths" type="number" value="24" min="1">
              <div class="estimate">
                <span>Estimated Monthly:</span>
                <strong id="monthlyEstimate">₦0</strong>
              </div>
              <p style="font-size:.69rem;color:var(--muted);margin-top:10px">Illustrative amortized installment estimate. Structured payment milestones can be customized with our finance desk.</p>
            </div>
          </section>
        </aside>
      </div>

      <!-- SIMILAR PROPERTIES -->
      <?php if (!empty($related)): ?>
        <section class="related">
          <div class="container">
            <span class="section-label">Similar Opportunities</span>
            <h2 class="section-title">You may also be interested in</h2>
            <div class="related-grid">
              <?php foreach ($related as $rel): ?>
                <article class="property-card">
                  <a href="property-details?id=<?= $rel['id'] ?>">
                    <img src="<?= h($rel['cover_image'] ?: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=84') ?>" alt="<?= h($rel['title']) ?>" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=84'">
                  </a>
                  <div class="property-body">
                    <h3><a href="property-details?id=<?= $rel['id'] ?>"><?= h($rel['title']) ?></a></h3>
                    <p><i class="bi bi-geo-alt"></i> <?= h($rel['location']) ?><?= !empty($rel['state']) ? ', ' . h($rel['state']) : '' ?></p>
                    <div class="property-footer">
                      <strong>₦<?= number_format((float)$rel['price']) ?><?= $rel['listing_type'] === 'rent' ? ' / year' : '' ?></strong>
                      <a href="property-details?id=<?= $rel['id'] ?>">View Details &rarr;</a>
                    </div>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          </div>
        </section>
      <?php endif; ?>
    <?php endif; ?>
  </main>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container footer-grid">
      <div>
        <div class="brand" style="font-family:'Cormorant Garamond',serif;font-size:1.6rem;letter-spacing:.15em;">
          CANDIV<small style="display:block;font-size:.55rem;letter-spacing:.3em;color:var(--gold-light);">REAL ESTATE</small>
        </div>
        <p style="margin-top:12px;font-size:.85rem;color:rgba(255,255,255,.7);">Professional property sales, rentals, land acquisition, site inspections and advisory services in Nigeria.</p>
      </div>
      <div>
        <h4>Explore</h4>
        <ul>
          <li><a href="properties">All Properties</a></li>
          <li><a href="rent">Rental Properties</a></li>
          <li><a href="land">Land Parcels</a></li>
          <li><a href="services">Our Services</a></li>
        </ul>
      </div>
      <div>
        <h4>Company</h4>
        <ul>
          <li><a href="about">About CANDIV</a></li>
          <li><a href="blog">Property Blog</a></li>
          <li><a href="contact">Contact Us</a></li>
          <li><a href="book-inspection">Book Inspection</a></li>
        </ul>
      </div>
      <div>
        <h4>Admin & Portals</h4>
        <ul>
          <li><a href="favourites">Saved Properties</a></li>
          <li><a href="admin/admin-login.php">Admin Portal</a></li>
          <li><a href="privacy-policy">Privacy Policy</a></li>
          <li><a href="terms">Terms of Service</a></li>
        </ul>
      </div>
    </div>
    <div class="container footer-bottom">
      <span>&copy; <span id="year"><?= date('Y') ?></span> CANDIV Real Estate. All rights reserved.</span>
      <span>Owerri, Imo State, Nigeria &middot; +234 707 146 0320</span>
    </div>
  </footer>

  <!-- FULL LIGHTBOX MODAL -->
  <div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Photo Gallery">
    <button class="lightbox-close" id="lightboxClose" aria-label="Close Gallery">&times;</button>
    <button class="lightbox-prev" id="lightboxPrev" aria-label="Previous Photo">&lsaquo;</button>
    <div class="lightbox-wrap">
      <img id="lightboxImage" src="" alt="Gallery Photo">
      <div class="lightbox-caption">
        <span id="lightboxTitle"><?= $p ? h($p['title']) : '' ?></span>
        <span id="lightboxCounter">Photo 1 of 1</span>
      </div>
    </div>
    <button class="lightbox-next" id="lightboxNext" aria-label="Next Photo">&rsaquo;</button>
  </div>

  <button class="back-top" id="backTop" aria-label="Back to top">&uarr;</button>

  <script>
    // Header Scroll & Menu Toggle
    const header = document.getElementById('header'),
          menuToggle = document.getElementById('menuToggle'),
          navLinks = document.getElementById('navLinks'),
          backTop = document.getElementById('backTop');

    window.addEventListener('scroll', () => {
      header.classList.toggle('scrolled', window.scrollY > 55);
      backTop.classList.toggle('visible', window.scrollY > 650);
    });

    menuToggle?.addEventListener('click', () => {
      const open = navLinks.classList.toggle('open');
      menuToggle.setAttribute('aria-expanded', String(open));
      menuToggle.textContent = open ? '✕' : '☰';
    });

    // ALL PROPERTY IMAGES ARRAY INJECTED FROM SERVER
    const allImages = <?= !empty($allImages) ? json_encode($allImages, JSON_UNESCAPED_SLASHES) : '[]' ?>;
    let currentLightboxIdx = 0;

    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightboxImage');
    const lightboxCounter = document.getElementById('lightboxCounter');

    function openLightbox(index) {
      if (!allImages.length) return;
      currentLightboxIdx = (index + allImages.length) % allImages.length;
      lightboxImg.src = allImages[currentLightboxIdx];
      if (lightboxCounter) {
        lightboxCounter.textContent = `Photo ${currentLightboxIdx + 1} of ${allImages.length}`;
      }
      lightbox.classList.add('open');
      document.body.style.overflow = 'hidden';

      // Highlight active filmstrip thumb
      document.querySelectorAll('.strip-thumb').forEach((thumb, i) => {
        thumb.classList.toggle('active', i === currentLightboxIdx);
      });
    }

    function closeLightbox() {
      lightbox.classList.remove('open');
      document.body.style.overflow = '';
    }

    function stepLightbox(delta) {
      openLightbox(currentLightboxIdx + delta);
    }

    document.getElementById('lightboxClose')?.addEventListener('click', closeLightbox);
    document.getElementById('lightboxPrev')?.addEventListener('click', () => stepLightbox(-1));
    document.getElementById('lightboxNext')?.addEventListener('click', () => stepLightbox(1));
    lightbox?.addEventListener('click', e => {
      if (e.target === lightbox) closeLightbox();
    });

    // Keyboard support for gallery
    window.addEventListener('keydown', e => {
      if (!lightbox.classList.contains('open')) return;
      if (e.key === 'Escape') closeLightbox();
      else if (e.key === 'ArrowLeft') stepLightbox(-1);
      else if (e.key === 'ArrowRight') stepLightbox(1);
    });

    // Save Property (Local Storage)
    const saveBtn = document.getElementById('saveProperty');
    <?php if ($p): ?>
      const propKey = 'candivSaved_<?= (int)$p['id'] ?>';
      saveBtn?.addEventListener('click', () => {
        const saved = saveBtn.classList.toggle('saved');
        saveBtn.textContent = saved ? '♥ Saved' : '♡ Save Property';
        localStorage.setItem(propKey, String(saved));
      });
      if (localStorage.getItem(propKey) === 'true') {
        saveBtn?.classList.add('saved');
        saveBtn.textContent = '♥ Saved';
      }
    <?php endif; ?>

    // Share Property
    document.getElementById('shareProperty')?.addEventListener('click', async () => {
      if (navigator.share) {
        try {
          await navigator.share({ title: document.title, url: location.href });
        } catch (_) {}
      } else {
        await navigator.clipboard.writeText(location.href);
        alert('Property link copied to clipboard.');
      }
    });

    // Inspection Submission (Async API Sync)
    document.getElementById('inspectionForm')?.addEventListener('submit', async function (e) {
      e.preventDefault();
      const statusBox = document.getElementById('inspectionStatus');
      const submitBtn = document.getElementById('inspectionSubmitBtn');
      statusBox.style.color = 'var(--gold)';
      statusBox.textContent = 'Submitting inspection request...';
      submitBtn.disabled = true;

      const formData = new FormData(this);

      try {
        const response = await fetch('api/inspection-submit.php', {
          method: 'POST',
          body: formData
        });
        const res = await response.json();
        if (res.ok) {
          statusBox.style.color = '#2e7d5b';
          statusBox.textContent = '✓ ' + (res.message || 'Inspection request received! A CANDIV consultant will reach out.');
          this.reset();
        } else {
          statusBox.style.color = '#a3452e';
          statusBox.textContent = '⚠ ' + (res.message || 'Failed to submit request.');
        }
      } catch (err) {
        statusBox.style.color = '#a3452e';
        statusBox.textContent = '⚠ Network error. Please call +234 707 146 0320.';
      } finally {
        submitBtn.disabled = false;
      }
    });

    // Payment Estimator Calculator
    function calculateEstimate() {
      const price = Number(document.getElementById('calcPrice')?.value) || 0;
      const deposit = Math.min(100, Math.max(0, Number(document.getElementById('calcDeposit')?.value) || 0));
      const months = Math.max(1, Number(document.getElementById('calcMonths')?.value) || 1);
      const balance = price * (1 - deposit / 100);
      const estimateEl = document.getElementById('monthlyEstimate');
      if (estimateEl) {
        estimateEl.textContent = '₦' + Math.round(balance / months).toLocaleString('en-NG');
      }
    }
    ['calcPrice', 'calcDeposit', 'calcMonths'].forEach(id => document.getElementById(id)?.addEventListener('input', calculateEstimate));
    calculateEstimate();

    backTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
  </script>
</body>
</html>