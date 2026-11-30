<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'ok' => false,
        'message' => 'Method not allowed. Only POST requests are accepted.'
    ], JSON_UNESCAPED_SLASHES);
    exit;
}

try {
    $pdo = db();

    // Sanitize & validate inputs
    $title         = trim((string)($_POST['title'] ?? ''));
    $propertyType  = strtolower(trim((string)($_POST['property_type'] ?? '')));
    $listingType   = strtolower(trim((string)($_POST['listing_type'] ?? ($_POST['purpose'] ?? 'sale'))));
    $priceRaw      = str_replace([',', ' ', '₦', 'N'], '', trim((string)($_POST['price'] ?? '')));
    $location      = trim((string)($_POST['location'] ?? ''));
    $state         = trim((string)($_POST['state'] ?? 'Imo'));
    $bedrooms      = trim((string)($_POST['bedrooms'] ?? ''));
    $bathroomsRaw  = trim((string)($_POST['bathrooms'] ?? ''));
    $plotsRaw      = trim((string)($_POST['plots'] ?? ''));
    $titleDoc      = trim((string)($_POST['title_document'] ?? ''));
    $description   = trim((string)($_POST['description'] ?? ''));

    // Owner / Agent details
    $ownerName     = trim((string)($_POST['owner_name'] ?? ''));
    $ownerPhone    = trim((string)($_POST['owner_phone'] ?? ''));
    $ownerEmail    = filter_var(trim((string)($_POST['owner_email'] ?? '')), FILTER_VALIDATE_EMAIL) ?: null;
    $ownerType     = strtolower(trim((string)($_POST['owner_type'] ?? 'owner')));

    // Validations
    if ($title === '') {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Please provide a descriptive title for your property.']);
        exit;
    }

    $validTypes = ['building', 'apartment', 'land', 'commercial'];
    if (!in_array($propertyType, $validTypes, true)) {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Please select a valid property type (Building, Apartment, Land, or Commercial).']);
        exit;
    }

    $validListingTypes = ['sale', 'rent'];
    if (!in_array($listingType, $validListingTypes, true)) {
        $listingType = 'sale';
    }

    $price = (float)$priceRaw;
    if ($price <= 0) {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Please enter a valid price for the property.']);
        exit;
    }

    if ($location === '') {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Please specify the location or neighborhood of the property.']);
        exit;
    }

    if ($description === '') {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Please provide a description of the property.']);
        exit;
    }

    if ($ownerName === '') {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Please provide your full name as the owner or authorized representative.']);
        exit;
    }

    if ($ownerPhone === '') {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Please provide your phone number so our verification team can contact you.']);
        exit;
    }

    $bathrooms = $bathroomsRaw !== '' ? (int)$bathroomsRaw : null;
    $plots = $plotsRaw !== '' ? (float)$plotsRaw : null;
    if ($bedrooms === '') $bedrooms = null;

    // Generate unique reference
    $referenceNo = 'CND-SUB-' . strtoupper(substr(uniqid(), -6));
    // Ensure uniqueness
    $refCheck = $pdo->prepare("SELECT id FROM properties WHERE reference_no = ?");
    $refCheck->execute([$referenceNo]);
    if ($refCheck->fetch()) {
        $referenceNo = 'CND-SUB-' . strtoupper(bin2hex(random_bytes(3)));
    }

    // Prepare uploads directory
    $uploadDir = __DIR__ . '/../uploads/properties/images/';
    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0775, true);
    }

    $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $coverImagePath = null;

    // Handle Cover Image upload
    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['cover_image']['tmp_name'];
        $origName = $_FILES['cover_image']['name'];
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

        if (in_array($ext, $allowedExts, true)) {
            $filename = 'prop_cover_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $dest = $uploadDir . $filename;
            if (move_uploaded_file($tmp, $dest)) {
                $coverImagePath = 'uploads/properties/images/' . $filename;
            }
        }
    }

    // Default fallback image if none uploaded
    if (!$coverImagePath) {
        if ($propertyType === 'land') {
            $coverImagePath = 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=84';
        } elseif ($propertyType === 'apartment') {
            $coverImagePath = 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1200&q=84';
        } else {
            $coverImagePath = 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=84';
        }
    }

    // Insert property with status='pending'
    $stmt = $pdo->prepare("
        INSERT INTO properties (
            reference_no, title, property_type, listing_type, location, state,
            price, bedrooms, bathrooms, plots, description, title_document,
            status, featured, cover_image, owner_name, owner_phone, owner_email, owner_type
        ) VALUES (
            ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?, ?,
            'pending', 0, ?, ?, ?, ?, ?
        )
    ");

    $stmt->execute([
        $referenceNo,
        $title,
        $propertyType,
        $listingType,
        $location,
        $state,
        $price,
        $bedrooms,
        $bathrooms,
        $plots,
        $description,
        $titleDoc,
        $coverImagePath,
        $ownerName,
        $ownerPhone,
        $ownerEmail,
        $ownerType
    ]);

    $propertyId = (int)$pdo->lastInsertId();

    // Handle Gallery Images (multiple)
    $uploadedGallery = [];
    if (!empty($_FILES['gallery_images']['name']) && is_array($_FILES['gallery_images']['name'])) {
        $imgInsert = $pdo->prepare("INSERT INTO property_images (property_id, image_path, sort_order) VALUES (?, ?, ?)");
        $count = count($_FILES['gallery_images']['name']);
        for ($i = 0; $i < $count; $i++) {
            if ($_FILES['gallery_images']['error'][$i] === UPLOAD_ERR_OK) {
                $tmp = $_FILES['gallery_images']['tmp_name'][$i];
                $name = $_FILES['gallery_images']['name'][$i];
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

                if (in_array($ext, $allowedExts, true)) {
                    $gFilename = 'prop_gal_' . $propertyId . '_' . time() . '_' . $i . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
                    $gDest = $uploadDir . $gFilename;
                    if (move_uploaded_file($tmp, $gDest)) {
                        $relPath = 'uploads/properties/images/' . $gFilename;
                        $imgInsert->execute([$propertyId, $relPath, $i + 1]);
                        $uploadedGallery[] = $relPath;
                    }
                }
            }
        }
    }

    // Success response
    echo json_encode([
        'ok' => true,
        'reference' => $referenceNo,
        'property_id' => $propertyId,
        'message' => 'Your property has been submitted successfully! It is now pending administrative verification and title check. Once approved, it will be published live on CANDIV Real Estate.'
    ], JSON_UNESCAPED_SLASHES);

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'message' => 'An error occurred while submitting your property: ' . $e->getMessage()
    ]);
}

