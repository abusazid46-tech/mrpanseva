<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DATA_DIR', __DIR__ . '/../data');
define('DB_FILE', DATA_DIR . '/portal_db.json');

function default_database(): array {
    $now = time();
    return [
        'razorpay' => [
            'enabled'    => true,
            'mode'       => 'test', // test | live
            'key_id'     => 'rzp_test_YourKeyIdHere',
            'key_secret' => 'YourKeySecretHere',
            'currency'   => 'INR'
        ],
        'plans' => [
            'Trial' => [
                'name'     => 'Trial',
                'amount'   => 0,
                'days'     => 7,
                'doc_limit'=> 15,
                'desc'     => '7 din ka trial pack — basic print & PDF tools ke liye.'
            ],
            'Starter' => [
                'name'     => 'Starter',
                'amount'   => 299,
                'days'     => 30,
                'doc_limit'=> 200,
                'desc'     => 'Chhote cyber cafe ke liye 30 din ka starter pack.'
            ],
            'Business' => [
                'name'     => 'Business',
                'amount'   => 799,
                'days'     => 90,
                'doc_limit'=> 1000,
                'desc'     => 'Active print shop ke liye 90 din ka business pack.'
            ],
            'Enterprise' => [
                'name'     => 'Enterprise',
                'amount'   => 1999,
                'days'     => 365,
                'doc_limit'=> 999999,
                'desc'     => 'Multi-counter / high-volume cyber cafe ke liye 1 saal ka plan.'
            ]
        ],
        'portals' => [
            'pan'      => 'https://mrpanseva.com',
            'print'    => 'https://mrpanseva.shop',
            'printout' => 'https://mrpanseva.online'
        ],
        'company' => [
            'name'      => 'Mrpanseva',
            'tagline'   => 'Digital Print, PAN & Cyber Cafe Ecosystem',
            'copyright' => '© 2026 Mrpanseva — All Rights Reserved.',
            'phone'     => '+918473928302',
            'email'     => 'support@mrpanseva.com',
            'address'   => 'Guwahati, Assam, India',
            'whatsapp'  => '918473928302',
            'youtube'   => 'https://youtube.com',
            'telegram'  => 'https://telegram.org'
        ],
        'users' => [
            [
                'id'         => 1,
                'name'       => 'Super Admin',
                'username'   => 'admin',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'phone'      => '+918473928302',
                'plan'       => 'Enterprise',
                'expires_at' => date('Y-m-d', $now + 365 * 86400),
                'status'     => 'active'
            ],
            [
                'id'         => 2,
                'name'       => 'Demo Cafe Member',
                'username'   => 'member',
                'password'   => password_hash('member123', PASSWORD_DEFAULT),
                'role'       => 'member',
                'phone'      => '+919876543210',
                'plan'       => 'Trial',
                'expires_at' => date('Y-m-d', $now + 7 * 86400),
                'status'     => 'active'
            ]
        ],
        'payments' => []
    ];
}

function load_db(): array {
    if (!is_dir(DATA_DIR)) {
        @mkdir(DATA_DIR, 0775, true);
    }
    if (!file_exists(DB_FILE)) {
        $init = default_database();
        save_db($init);
        return $init;
    }
    $raw = @file_get_contents(DB_FILE);
    $decoded = json_decode($raw ?: '', true);
    if (!is_array($decoded) || empty($decoded['plans']) || empty($decoded['users'])) {
        $init = default_database();
        save_db($init);
        return $init;
    }
    return $decoded;
}

function save_db(array $data): bool {
    if (!is_dir(DATA_DIR)) {
        @mkdir(DATA_DIR, 0775, true);
    }
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return @file_put_contents(DB_FILE, $json, LOCK_EX) !== false;
}

function find_user_by_username(array $db, string $username): ?array {
    foreach ($db['users'] as $u) {
        if (strcasecmp($u['username'], $username) === 0) {
            return $u;
        }
    }
    return null;
}

function is_user_sub_active(array $user): bool {
    if (($user['status'] ?? 'active') !== 'active') return false;
    if (empty($user['expires_at'])) return false;
    return strtotime($user['expires_at'] . ' 23:59:59') >= time();
}

function get_service_sections(): array {
    return [
        [
            'id' => 'sec-essential',
            'title' => 'Essential & Cyber Cafe Services',
            'items' => [
                ['title' => 'Latest Jobs', 'sub' => 'Form & Updates', 'icon' => '💼', 'badge' => 'HOT', 'url' => 'https://jobassam.in/category/job/'],
                ['title' => 'Mock Test', 'sub' => 'Practice Sets', 'icon' => '📝', 'badge' => '', 'url' => '#mock'],
                ['title' => 'AI Document Crop', 'sub' => 'Smart Edges • A4 Ready', 'icon' => '🖨️', 'badge' => 'AI', 'url' => '#ai-crop'],
                ['title' => 'ID Card Print', 'sub' => 'Front & Back Fit', 'icon' => '🪪', 'badge' => '', 'url' => '#id-print'],
                ['title' => 'PVC Auto Crop', 'sub' => 'Card Size Crop', 'icon' => '✂️', 'badge' => '', 'url' => '#pvc-crop'],
                ['title' => 'Auto Print', 'sub' => 'Fast PDF Print', 'icon' => '📄', 'badge' => 'NEW', 'url' => '#auto-print'],
                ['title' => 'Passport Photo', 'sub' => '3.6×4.5cm & A4 Sheet', 'icon' => '🖼️', 'badge' => 'HOT', 'url' => '#passport'],
                ['title' => 'Photo Crop & Resize', 'sub' => 'KB & Dimension', 'icon' => '📐', 'badge' => '', 'url' => '#resize'],
                ['title' => 'Signature BG Remove', 'sub' => 'Clean PNG Maker', 'icon' => '✍️', 'badge' => 'AI', 'url' => '#sig-bg'],
                ['title' => 'Resume / CV Maker', 'sub' => 'Instant Format', 'icon' => '📋', 'badge' => '', 'url' => '#resume'],
                ['title' => 'Payment Lock QR', 'sub' => 'UPI Shop QR', 'icon' => '📱', 'badge' => 'HOT', 'url' => '#qr'],
                ['title' => 'Document Album', 'sub' => 'Multi Page View', 'icon' => '📚', 'badge' => '', 'url' => '#album'],
                ['title' => 'Bulk Slip Printer', 'sub' => 'Receipt & Token', 'icon' => '🧾', 'badge' => 'NEW', 'url' => '#slip'],
                ['title' => 'Exam Admit Crop', 'sub' => 'Photo + Sign Sheet', 'icon' => '🎯', 'badge' => 'NEW', 'url' => '#admit-crop']
            ]
        ],
        [
            'id' => 'sec-photo',
            'title' => 'Photo Print & Studio Tools',
            'items' => [
                ['title' => 'Remove BG', 'sub' => 'Clean Background', 'icon' => '🪄', 'badge' => 'AI', 'url' => '#rembg'],
                ['title' => 'A4 Photo Print', 'sub' => 'Full Sheet Print', 'icon' => '🖨️', 'badge' => 'NEW', 'url' => '#a4-photo'],
                ['title' => '4×6 Photo Print', 'sub' => 'Lab Size Print', 'icon' => '📸', 'badge' => 'NEW', 'url' => '#4x6'],
                ['title' => '4×6 Photos On A4', 'sub' => 'Multi Layout', 'icon' => '🧩', 'badge' => 'NEW', 'url' => '#4x6-a4'],
                ['title' => 'Notary Photo Maker', 'sub' => 'Stamp & Photo', 'icon' => '📜', 'badge' => 'NEW', 'url' => '#notary'],
                ['title' => 'Joint Photo Maker', 'sub' => 'Side by Side', 'icon' => '👥', 'badge' => 'NEW', 'url' => '#joint'],
                ['title' => 'Stamp Size Maker', 'sub' => 'Mini Photo Grid', 'icon' => '🏷️', 'badge' => '', 'url' => '#stamp-photo'],
                ['title' => 'Photo Border / Frame', 'sub' => 'Clean Cut Guide', 'icon' => '🖼️', 'badge' => '', 'url' => '#photo-frame']
            ]
        ],
        [
            'id' => 'sec-creative',
            'title' => 'Creative Design Studio',
            'items' => [
                ['title' => 'Pro Resume Maker', 'sub' => 'Modern Templates', 'icon' => '📄', 'badge' => '', 'url' => '#pro-resume'],
                ['title' => 'Marriage Biodata', 'sub' => 'Shaadi Format', 'icon' => '💍', 'badge' => '', 'url' => '#biodata'],
                ['title' => 'Pro ID Maker', 'sub' => 'Staff & Student ID', 'icon' => '🆔', 'badge' => '', 'url' => '#pro-id'],
                ['title' => 'Pro Poster Maker', 'sub' => 'Shop Banners', 'icon' => '🎨', 'badge' => '', 'url' => '#poster'],
                ['title' => 'Application Maker', 'sub' => 'Letters & Forms', 'icon' => '✍️', 'badge' => '', 'url' => '#app-maker'],
                ['title' => 'Shop Promotion', 'sub' => 'Festive Offers', 'icon' => '📣', 'badge' => '', 'url' => '#promo'],
                ['title' => 'Visiting Card Maker', 'sub' => 'Business Card', 'icon' => '💼', 'badge' => 'NEW', 'url' => '#visiting-card']
            ]
        ],
        [
            'id' => 'sec-pdf',
            'title' => 'Smart PDF & Image Tools',
            'items' => [
                ['title' => 'JPG To PDF', 'sub' => 'Image to PDF', 'icon' => '🖼️', 'badge' => '', 'url' => '#jpg-pdf'],
                ['title' => 'PDF To JPG', 'sub' => 'Extract Pages', 'icon' => '📄', 'badge' => '', 'url' => '#pdf-jpg'],
                ['title' => 'PNG To PDF', 'sub' => 'Transparent to PDF', 'icon' => '🧩', 'badge' => '', 'url' => '#png-pdf'],
                ['title' => 'PNG To JPG', 'sub' => 'Convert Format', 'icon' => '🔄', 'badge' => '', 'url' => '#png-jpg'],
                ['title' => 'Delete PDF Page', 'sub' => 'Remove Extra Page', 'icon' => '🗑️', 'badge' => '', 'url' => '#del-page'],
                ['title' => 'Merge PDF', 'sub' => 'Combine Files', 'icon' => '📑', 'badge' => '', 'url' => '#merge-pdf'],
                ['title' => 'Compress PDF (<1.9MB)', 'sub' => 'Size Optimizer', 'icon' => '🗜️', 'badge' => 'HOT', 'url' => '#compress-pdf'],
                ['title' => 'Split / Rotate PDF', 'sub' => 'Page Tools', 'icon' => '🔀', 'badge' => 'NEW', 'url' => '#split-pdf']
            ]
        ],
        [
            'id' => 'sec-portal',
            'title' => 'Citizen & Govt Portal Services',
            'items' => [
                ['title' => 'Census Of India', 'sub' => 'Jan Ganana Info', 'icon' => '🇮🇳', 'badge' => '', 'url' => '#census'],
                ['title' => 'Aadhaar Service', 'sub' => 'Citizen Tools', 'icon' => '🆔', 'badge' => '', 'url' => '#aadhar-service'],
                ['title' => 'Aadhaar Information', 'sub' => 'Official Links', 'icon' => 'ℹ️', 'badge' => '', 'url' => '#uidai'],
                ['title' => 'PAN Card Service', 'sub' => 'UTI & NSDL', 'icon' => '💳', 'badge' => 'HOT', 'url' => 'https://mrpanseva.com'],
                ['title' => 'Voter ID Service', 'sub' => 'Electoral Status', 'icon' => '🗳️', 'badge' => '', 'url' => '#voter'],
                ['title' => 'Ayushman Bharat', 'sub' => 'Health Card', 'icon' => '🏥', 'badge' => '', 'url' => '#ayushman'],
                ['title' => 'Driving Licence', 'sub' => 'Transport DL', 'icon' => '🚗', 'badge' => '', 'url' => '#dl'],
                ['title' => 'RC Service', 'sub' => 'Vehicle RC Info', 'icon' => '🚙', 'badge' => '', 'url' => '#rc'],
                ['title' => 'Birth & Death', 'sub' => 'Certificate Info', 'icon' => '📜', 'badge' => '', 'url' => 'https://dc.crsorgi.gov.in/crs/home'],
                ['title' => 'E-Challan', 'sub' => 'Check & Pay', 'icon' => '🚦', 'badge' => '', 'url' => 'https://echallan.parivahan.gov.in/index/challan-services'],
                ['title' => 'E-Shram Card', 'sub' => 'Worker Portal', 'icon' => '👷', 'badge' => '', 'url' => '#eshram'],
                ['title' => 'APAAR ID Card', 'sub' => 'Academic ID', 'icon' => '🎓', 'badge' => '', 'url' => '#apaar'],
                ['title' => 'ABHA Card', 'sub' => 'Digital Health ID', 'icon' => '🩺', 'badge' => '', 'url' => 'https://beneficiary.nha.gov.in/'],
                ['title' => 'PMFBY Bima', 'sub' => 'Crop Insurance', 'icon' => '🌾', 'badge' => '', 'url' => '#pmfby'],
                ['title' => 'PMAY-Gramin', 'sub' => 'Rural Housing', 'icon' => '🏡', 'badge' => '', 'url' => '#pmay-r'],
                ['title' => 'PMAY-Urban', 'sub' => 'Urban Housing', 'icon' => '🏙️', 'badge' => '', 'url' => '#pmay-u'],
                ['title' => 'EPFO Service', 'sub' => 'PF Passbook & Claim', 'icon' => '🏦', 'badge' => '', 'url' => '#epfo'],
                ['title' => 'LIC Service', 'sub' => 'Policy Status', 'icon' => '🛡️', 'badge' => '', 'url' => '#lic'],
                ['title' => 'PM SVANidhi', 'sub' => 'Vendor Support', 'icon' => '🏪', 'badge' => '', 'url' => '#svanidhi'],
                ['title' => 'PM Surya Ghar', 'sub' => 'Solar Scheme', 'icon' => '☀️', 'badge' => '', 'url' => '#suryaghar'],
                ['title' => 'Udyam Registration', 'sub' => 'MSME Portal', 'icon' => '🏭', 'badge' => '', 'url' => '#udyam'],
                ['title' => 'National Scholarship', 'sub' => 'NSP Portal', 'icon' => '🎖️', 'badge' => '', 'url' => '#nsp'],
                ['title' => 'Railway Service', 'sub' => 'Train & PNR', 'icon' => '🚆', 'badge' => '', 'url' => '#railway'],
                ['title' => 'Passport Seva', 'sub' => 'Application & Slot', 'icon' => '🛂', 'badge' => '', 'url' => '#passport-seva'],
                ['title' => 'PM Kisan', 'sub' => 'Farmer Support', 'icon' => '🧑‍🌾', 'badge' => '', 'url' => '#pmkisan']
            ]
        ]
    ];
}