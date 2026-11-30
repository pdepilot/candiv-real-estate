<?php
declare(strict_types=1);

const DB_HOST = 'localhost';
const DB_NAME = 'candiv_estate';
const DB_USER = 'root';
const DB_PASS = '';

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    ensure_schema($pdo);
    return $pdo;
}

function ensure_schema(PDO $pdo): void {
    static $done = false;
    if ($done) return;
    $done = true;

    try {
        // 1. Create blog_posts table if not exists
        $pdo->exec("CREATE TABLE IF NOT EXISTS blog_posts (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            slug VARCHAR(255) NOT NULL UNIQUE,
            category VARCHAR(100) NOT NULL DEFAULT 'Property Guide',
            excerpt TEXT NOT NULL,
            content LONGTEXT NOT NULL,
            featured_image VARCHAR(255) NULL,
            author_name VARCHAR(120) NOT NULL DEFAULT 'CANDIV Editorial',
            read_time VARCHAR(30) NOT NULL DEFAULT '5 min read',
            status ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'published',
            featured TINYINT(1) NOT NULL DEFAULT 0,
            views_count INT UNSIGNED NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_blog_status (status),
            INDEX idx_blog_category (category)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // 2. Add owner columns to properties table if missing
        $cols = $pdo->query("SHOW COLUMNS FROM properties LIKE 'owner_name'")->fetchAll();
        if (empty($cols)) {
            $pdo->exec("ALTER TABLE properties 
                ADD COLUMN owner_name VARCHAR(140) NULL AFTER video_path,
                ADD COLUMN owner_phone VARCHAR(60) NULL AFTER owner_name,
                ADD COLUMN owner_email VARCHAR(190) NULL AFTER owner_phone,
                ADD COLUMN owner_type VARCHAR(60) NULL DEFAULT 'owner' AFTER owner_email");
        }

        // 3. Ensure status column in properties includes 'pending'
        $statusCol = $pdo->query("SHOW COLUMNS FROM properties LIKE 'status'")->fetch();
        if ($statusCol && strpos($statusCol['Type'], "'pending'") === false) {
            $pdo->exec("ALTER TABLE properties MODIFY COLUMN status ENUM('pending','draft','active','sold','rented','archived') NOT NULL DEFAULT 'active'");
        }

        // 4. Seed initial blog articles if empty
        $postCount = (int)$pdo->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn();
        if ($postCount === 0) {
            $seedSql = "INSERT INTO blog_posts (title, slug, category, excerpt, content, featured_image, author_name, read_time, status, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'published', ?)";
            $stmt = $pdo->prepare($seedSql);

            $stmt->execute([
                "What to verify before paying for property in Nigeria",
                "what-to-verify-before-paying-for-property-in-nigeria",
                "Buying",
                "A clear preliminary checklist covering ownership verification, title documents, coordinates survey, location checks, and secure transaction workflows.",
                "Purchasing real estate in Nigeria represents one of the most reliable wealth-building instruments, but conducting exhaustive due diligence prior to financial commitment is paramount.\n\n### 1. Proof of Ownership and Identity\nVerify that the person offering the property is indeed the lawful owner or possesses valid power of attorney. Request official government identification and verify seller credentials.\n\n### 2. Title Document Authenticity\nNever rely on photocopies alone. Request original documentation and conduct an official search at the State Ministry of Lands, Land Registry or Geographic Information Service.\n\n### 3. Registered Survey Plan\nConfirm that the survey plan coordinates align precisely with the actual land parcel boundaries on ground.\n\n### 4. Encumbrance & Dispute Verification\nCheck whether the property is subject to bank mortgages, court litigation, family disputes, or designated government acquisition corridors.\n\n### 5. Secure Payment Milestones\nNever make cash payments. Always utilize traceable bank transactions payable directly to the verified owner or their designated legal escrow representative.",
                "https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1200&q=88",
                "CANDIV Editorial",
                "6 min read",
                1
            ]);

            $stmt->execute([
                "How to inspect land documents before purchase",
                "how-to-inspect-land-documents-before-purchase",
                "Documentation",
                "Learn the foundational legal documents required for land transactions and how to identify red flags before concluding a deal.",
                "A parcel of land is only as secure as the documentation supporting it. In Nigeria, real estate ownership is governed by the Land Use Act of 1978, which vests all land in a state under the custody of the State Governor.\n\n### Key Land Documents to Inspect:\n- **Certificate of Occupancy (C of O)**: A state-issued instrument proving 99-year leasehold ownership.\n- **Deed of Assignment**: The legal instrument transferring ownership rights from seller to buyer.\n- **Registered Survey Plan**: Coordinates detailing the beacon numbers, total acreage, and land boundary.\n- **Governor's Consent**: Mandatory state approval required whenever property with a C of O is subsequently resold or assigned.\n\n### Red Flags to Watch For:\n- Mismatched owner names between survey plan and deed.\n- Land located under committed government acquisition zones or public utility reserves.\n- Refusal to allow legal counsel or surveyor to conduct an independent registry search.",
                "https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=84",
                "CANDIV Legal Advisory",
                "7 min read",
                0
            ]);

            $stmt->execute([
                "Understanding Certificate of Occupancy (C of O) vs Governor's Consent",
                "understanding-c-of-o-vs-governors-consent",
                "Documentation",
                "Distinguishing between initial government grants and subsequent assignment approvals in Nigerian real estate transactions.",
                "One of the most frequent points of confusion for property investors is the legal distinction between a Certificate of Occupancy (C of O) and Governor's Consent.\n\n### What is a C of O?\nA Certificate of Occupancy is the premier document issued directly by the state government to the first recognized owner of a parcel of land. It legally proves that the state grants leasehold tenancy over that land for a statutory term of 99 years.\n\n### What is Governor's Consent?\nWhen a property that already has a C of O is transferred, sold, or mortgaged to a second or third party, the law requires that the State Governor give formal consent to that transaction. This official approval is called **Governor's Consent**.\n\nBoth documents provide iron-clad title security when properly registered and verified.",
                "https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1200&q=88",
                "CANDIV Legal Advisory",
                "5 min read",
                0
            ]);

            $stmt->execute([
                "Tenancy agreements in Nigeria: Tenant rights and landlord obligations",
                "tenancy-agreements-in-nigeria-tenant-rights",
                "Renting",
                "Essential clauses every tenant and property owner should review before signing a residential or commercial lease.",
                "A tenancy agreement defines the legal relationship between landlord and tenant. A comprehensive, equitable agreement prevents future disputes and provides clarity on maintenance responsibilities, rental increases, and notice periods.\n\n### Essential Clauses:\n1. **Rent Amount and Payment Schedule**: Specifying clear commencement and expiration dates.\n2. **Maintenance & Repairs**: Explicit division between structural repairs (owner responsibility) and day-to-day internal fixtures.\n3. **Statutory Notice Periods**: In accordance with the tenancy laws of the state (e.g. 6 months for yearly tenancies).\n4. **Service Charge & Utilities**: Transparent allocation of shared security, cleaning, and generator costs.",
                "https://images.unsplash.com/photo-1560520653-9e0e4c89eb11?auto=format&fit=crop&w=1200&q=86",
                "CANDIV Tenancy Desk",
                "4 min read",
                0
            ]);

            $stmt->execute([
                "Investing in developing real estate corridors in Imo State and Eastern Nigeria",
                "investing-in-developing-real-estate-corridors",
                "Investment",
                "Why strategic capital is flowing into New Owerri, airport road bypasses, and emerging commercial districts.",
                "Eastern Nigeria, particularly Owerri and surrounding urban corridors in Imo State, is witnessing accelerated infrastructural expansion. Discerning investors targeting long-term capital appreciation and solid rental yields are positioning in strategic growth clusters.\n\nKey growth nodes include New Owerri residential extensions, the Port Harcourt Road commercial axis, and emerging suburban developments with registered coordinate surveys.",
                "https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=88",
                "CANDIV Research",
                "5 min read",
                0
            ]);
        }

        $pdo->exec("CREATE TABLE IF NOT EXISTS email_templates (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            subject VARCHAR(255) NOT NULL,
            body TEXT NOT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $pdo->exec("CREATE TABLE IF NOT EXISTS email_messages (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            template_id BIGINT UNSIGNED NULL,
            recipient_name VARCHAR(140) NULL,
            recipient_email VARCHAR(190) NOT NULL,
            subject VARCHAR(255) NOT NULL,
            body TEXT NOT NULL,
            status ENUM('sent','failed') NOT NULL,
            error_message VARCHAR(255) NULL,
            sent_by INT UNSIGNED NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_email_created (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $templateCount = (int)$pdo->query("SELECT COUNT(*) FROM email_templates")->fetchColumn();
        if ($templateCount === 0) {
            $seed = $pdo->prepare('INSERT INTO email_templates (name, subject, body) VALUES (?,?,?)');
            $seed->execute([
                'Enquiry follow-up',
                'Thank you for contacting CANDIV Real Estate',
                "Hello {{name}},\n\nThank you for reaching CANDIV Real Estate. We have received your enquiry and a member of our advisory team will be in touch shortly.\n\nIf you would like to share a preferred location, budget, or inspection time, reply to this email and we will take it from there.\n\nWarm regards,\nCANDIV Advisory Desk"
            ]);
            $seed->execute([
                'Inspection confirmation',
                'Your CANDIV property inspection',
                "Hello {{name}},\n\nThis confirms that your property inspection request is with our team. We will contact you on {{email}} to agree the date, time, and meeting point.\n\nPlease bring a valid means of identification. If you need to change the appointment, reply to this message.\n\nWarm regards,\nCANDIV Inspections"
            ]);
            $seed->execute([
                'Property update',
                'A CANDIV listing update for you',
                "Hello {{name}},\n\nWe have an update on a property that matches what you asked us about. Reply to this email and we will send the full details, documents, and available inspection times.\n\nWarm regards,\nCANDIV Real Estate"
            ]);
            $seed->execute([
                'General message',
                'A message from CANDIV Real Estate',
                "Hello {{name}},\n\n\n\nWarm regards,\nCANDIV Real Estate"
            ]);
        }
    } catch (Throwable $e) {
        // Gracefully continue
    }
}
