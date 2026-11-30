<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/database.php';

try {
    $pdo = db();

    // Check if a single property is requested by ID or Reference No
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    $ref = isset($_GET['ref']) ? trim((string)$_GET['ref']) : null;

    if ($id || $ref) {
        if ($id) {
            $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? LIMIT 1");
            $stmt->execute([$id]);
        } else {
            $stmt = $pdo->prepare("SELECT * FROM properties WHERE reference_no = ? LIMIT 1");
            $stmt->execute([$ref]);
        }
        $prop = $stmt->fetch();

        if (!$prop) {
            http_response_code(404);
            echo json_encode([
                'ok' => false,
                'message' => 'Property not found.'
            ], JSON_UNESCAPED_SLASHES);
            exit;
        }

        // Fetch all gallery images for this property
        $imgStmt = $pdo->prepare("SELECT id, image_path, sort_order FROM property_images WHERE property_id = ? ORDER BY sort_order ASC, id ASC");
        $imgStmt->execute([(int)$prop['id']]);
        $images = $imgStmt->fetchAll();

        // If no rows in property_images, but cover_image exists, include it
        if (empty($images) && !empty($prop['cover_image'])) {
            $images = [
                ['id' => 0, 'image_path' => $prop['cover_image'], 'sort_order' => 0]
            ];
        }

        $prop['images'] = $images;

        echo json_encode([
            'ok' => true,
            'property' => $prop
        ], JSON_UNESCAPED_SLASHES);
        exit;
    }

    // Otherwise, return filtered list of properties
    $type = $_GET['type'] ?? null;
    $listing = $_GET['listing'] ?? null;
    $status = $_GET['status'] ?? 'active';
    $featured = $_GET['featured'] ?? null;

    $sql = "SELECT id, reference_no, title, property_type, listing_type, location, state, price, bedrooms, bathrooms, plots, description, title_document, status, featured, cover_image, video_path, created_at FROM properties WHERE 1=1";
    $params = [];

    if ($status === 'all') {
        // Return all statuses (for admin)
    } elseif ($status && in_array($status, ['active', 'draft', 'sold', 'rented', 'archived'], true)) {
        $sql .= " AND status=?";
        $params[] = $status;
    } else {
        $sql .= " AND status='active'";
    }

    if ($type && in_array($type, ['building', 'apartment', 'land', 'commercial'], true)) {
        $sql .= " AND property_type=?";
        $params[] = $type;
    }

    if ($listing && in_array($listing, ['sale', 'rent'], true)) {
        $sql .= " AND listing_type=?";
        $params[] = $listing;
    }

    if ($featured !== null && ($featured === '1' || $featured === 'true')) {
        $sql .= " AND featured=1";
    }

    $sql .= " ORDER BY featured DESC, created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $properties = $stmt->fetchAll();

    echo json_encode([
        'ok' => true,
        'count' => count($properties),
        'properties' => $properties
    ], JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => $e->getMessage()
    ]);
}
