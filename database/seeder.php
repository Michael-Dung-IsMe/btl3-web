<?php

// --- Cấu hình ---
define('ROOT_DIR', dirname(__DIR__));
$config = require ROOT_DIR . '/config/database.php';

// Số lượng user ảo muốn tạo (ngoài admin mặc định)
$SEED_COUNT = 30;

// --- Kết nối PDO ---
$dsn = "mysql:host={$config['servername']};dbname={$config['dbname']};port={$config['port']};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    echo "... Kết nối database thành công.\n";
} catch (PDOException $e) {
    die("... Kết nối thất bại: " . $e->getMessage() . "\n");
}

// --- Xóa dữ liệu cũ ---
$pdo->exec("DELETE FROM users");
$pdo->exec("ALTER TABLE users AUTO_INCREMENT = 1");
echo "🗑️  Đã xóa dữ liệu cũ.\n";

// ============================================================
// Dữ liệu mẫu (pool) để sinh ngẫu nhiên
// ============================================================

$firstNames = [
    'Minh', 'Tuấn', 'Hùng', 'Nam', 'Đức', 'Linh', 'Hoa', 'Mai', 'Lan', 'Thu',
    'Bình', 'Khoa', 'Phúc', 'Dũng', 'Toàn', 'Trang', 'Ngọc', 'Thảo', 'Yến', 'Quỳnh',
    'Việt', 'Thành', 'Long', 'Sơn', 'Hải', 'Thư', 'Nhi', 'Vy', 'Châu', 'Diễm',
];

$lastNames = [
    'Nguyễn', 'Trần', 'Lê', 'Phạm', 'Hoàng', 'Huỳnh', 'Phan', 'Vũ', 'Đặng', 'Bùi',
    'Đỗ', 'Hồ', 'Ngô', 'Dương', 'Lý',
];

$middleNames = [
    'Văn', 'Thị', 'Đình', 'Xuân', 'Quốc', 'Hữu', 'Thanh', 'Minh', 'Đức', 'Bảo',
];

$emailDomains = ['gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com', 'edu.vn'];

$roles   = ['admin', 'user', 'user', 'user', 'moderator'];        // user chiếm tỉ lệ cao hơn
$statuses = ['active', 'active', 'active', 'inactive', 'inactive', 'banned']; // active chiếm đa số

// ============================================================
// Hàm tiện ích
// ============================================================

/**
 * Tạo ngày ngẫu nhiên trong khoảng từ $start đến $end
 */
function randomDate(string $start = '2023-01-01', string $end = '2026-04-08'): string
{
    $startTs = strtotime($start);
    $endTs   = strtotime($end);
    $randTs  = mt_rand($startTs, $endTs);
    return date('Y-m-d H:i:s', $randTs);
}

/**
 * Tạo email từ tên (chuyển tiếng Việt → ASCII đơn giản)
 */
function makeEmail(string $name, array $domains, array &$usedEmails): string
{
    $map = [
        'à'=>'a','á'=>'a','ả'=>'a','ã'=>'a','ạ'=>'a',
        'ă'=>'a','ắ'=>'a','ặ'=>'a','ằ'=>'a','ẳ'=>'a','ẵ'=>'a',
        'â'=>'a','ấ'=>'a','ầ'=>'a','ẩ'=>'a','ẫ'=>'a','ậ'=>'a',
        'è'=>'e','é'=>'e','ẻ'=>'e','ẽ'=>'e','ẹ'=>'e',
        'ê'=>'e','ế'=>'e','ề'=>'e','ể'=>'e','ễ'=>'e','ệ'=>'e',
        'ì'=>'i','í'=>'i','ỉ'=>'i','ĩ'=>'i','ị'=>'i',
        'ò'=>'o','ó'=>'o','ỏ'=>'o','õ'=>'o','ọ'=>'o',
        'ô'=>'o','ố'=>'o','ồ'=>'o','ổ'=>'o','ỗ'=>'o','ộ'=>'o',
        'ơ'=>'o','ớ'=>'o','ờ'=>'o','ở'=>'o','ỡ'=>'o','ợ'=>'o',
        'ù'=>'u','ú'=>'u','ủ'=>'u','ũ'=>'u','ụ'=>'u',
        'ư'=>'u','ứ'=>'u','ừ'=>'u','ử'=>'u','ữ'=>'u','ự'=>'u',
        'ỳ'=>'y','ý'=>'y','ỷ'=>'y','ỹ'=>'y','ỵ'=>'y',
        'đ'=>'d',
        'À'=>'A','Á'=>'A','Ả'=>'A','Ã'=>'A','Ạ'=>'A',
        'Ă'=>'A','Ắ'=>'A','Ặ'=>'A','Ằ'=>'A','Ẳ'=>'A','Ẵ'=>'A',
        'Â'=>'A','Ấ'=>'A','Ầ'=>'A','Ẩ'=>'A','Ẫ'=>'A','Ậ'=>'A',
        'È'=>'E','É'=>'E','Ẻ'=>'E','Ẽ'=>'E','Ẹ'=>'E',
        'Ê'=>'E','Ế'=>'E','Ề'=>'E','Ể'=>'E','Ễ'=>'E','Ệ'=>'E',
        'Ì'=>'I','Í'=>'I','Ỉ'=>'I','Ĩ'=>'I','Ị'=>'I',
        'Ò'=>'O','Ó'=>'O','Ỏ'=>'O','Õ'=>'O','Ọ'=>'O',
        'Ô'=>'O','Ố'=>'O','Ồ'=>'O','Ổ'=>'O','Ỗ'=>'O','Ộ'=>'O',
        'Ơ'=>'O','Ớ'=>'O','Ờ'=>'O','Ở'=>'O','Ỡ'=>'O','Ợ'=>'O',
        'Ù'=>'U','Ú'=>'U','Ủ'=>'U','Ũ'=>'U','Ụ'=>'U',
        'Ư'=>'U','Ứ'=>'U','Ừ'=>'U','Ử'=>'U','Ữ'=>'U','Ự'=>'U',
        'Ỳ'=>'Y','Ý'=>'Y','Ỷ'=>'Y','Ỹ'=>'Y','Ỵ'=>'Y',
        'Đ'=>'D',
    ];

    $ascii    = strtr($name, $map);
    $parts    = explode(' ', strtolower($ascii));
    $baseName = implode('.', array_filter($parts));
    $baseName = preg_replace('/[^a-z0-9.]/', '', $baseName);
    $domain   = $domains[array_rand($domains)];

    $email = "{$baseName}@{$domain}";
    $suffix = 1;
    while (in_array($email, $usedEmails)) {
        $email = "{$baseName}{$suffix}@{$domain}";
        $suffix++;
    }
    $usedEmails[] = $email;
    return $email;
}

// ============================================================
// INSERT dữ liệu
// ============================================================

$stmt = $pdo->prepare("
    INSERT INTO users (name, email, password, role, status, created_at)
    VALUES (:name, :email, :password, :role, :status, :created_at)
");

$usedEmails = [];

// --- 1. Tài khoản Admin mặc định (luôn có) ---
$adminPassword = password_hash('admin123', PASSWORD_BCRYPT);
$stmt->execute([
    ':name'       => 'Administrator',
    ':email'      => 'admin@example.com',
    ':password'   => $adminPassword,
    ':role'       => 'admin',
    ':status'     => 'active',
    ':created_at' => '2023-01-01 00:00:00',
]);
$usedEmails[] = 'admin@example.com';
echo "👤 Đã tạo tài khoản admin mặc định (admin@example.com / admin123).\n";

// --- 2. Tài khoản test user thường ---
$userPassword = password_hash('user123', PASSWORD_BCRYPT);
$stmt->execute([
    ':name'       => 'Nguyễn Văn Test',
    ':email'      => 'user@example.com',
    ':password'   => $userPassword,
    ':role'       => 'user',
    ':status'     => 'active',
    ':created_at' => '2023-06-15 10:30:00',
]);
$usedEmails[] = 'user@example.com';
echo "👤 Đã tạo tài khoản user test (user@example.com / user123).\n";

// --- 3. Sinh $SEED_COUNT user ngẫu nhiên ---
$count = 0;
for ($i = 0; $i < $SEED_COUNT; $i++) {
    $lastName  = $lastNames[array_rand($lastNames)];
    $midName   = $middleNames[array_rand($middleNames)];
    $firstName = $firstNames[array_rand($firstNames)];
    $fullName  = "{$lastName} {$midName} {$firstName}";

    $email     = makeEmail($fullName, $emailDomains, $usedEmails);
    $password  = password_hash('password123', PASSWORD_BCRYPT);
    $role      = $roles[array_rand($roles)];
    $status    = $statuses[array_rand($statuses)];
    $createdAt = randomDate('2023-01-01', '2026-04-08');

    $stmt->execute([
        ':name'       => $fullName,
        ':email'      => $email,
        ':password'   => $password,
        ':role'       => $role,
        ':status'     => $status,
        ':created_at' => $createdAt,
    ]);
    $count++;
}

echo "🌱 Đã tạo {$count} users ngẫu nhiên.\n";
echo "✅ Seeder hoàn tất! Tổng cộng " . ($count + 2) . " users trong bảng.\n";
echo "\n📋 Tài khoản mặc định:\n";
echo "   Admin  : admin@example.com  / admin123\n";
echo "   User   : user@example.com   / user123\n";
echo "   Others : password123\n\n";

// ============================================================
// 4. Sinh ngẫu nhiên 10 Danh mục
// ============================================================
$pdo->exec("DELETE FROM products");
$pdo->exec("DELETE FROM categories");
$pdo->exec("ALTER TABLE products AUTO_INCREMENT = 1");
$pdo->exec("ALTER TABLE categories AUTO_INCREMENT = 1");
echo "🗑️  Đã xóa dữ liệu products, categories cũ.\n";

$categoryNames = [
    'Điện thoại thông minh',
    'Máy tính bảng',
    'Laptop & Macbook',
    'Đồng hồ thông minh',
    'Tai nghe Bluetooth',
    'Phụ kiện gaming',
    'Loa di động',
    'Màn hình máy tính',
    'Máy ảnh KTS',
    'Thiết bị nhà thông minh'
];

$stmtCat = $pdo->prepare("INSERT INTO categories (name, slug, description, created_at) VALUES (:name, :slug, :description, :created_at)");
$categoryIds = [];

foreach ($categoryNames as $cName) {
    // Basic slug generation
    $map = [
        'à'=>'a','á'=>'a','ả'=>'a','ã'=>'a','ạ'=>'a', 'ă'=>'a','ắ'=>'a','ặ'=>'a','ằ'=>'a','ẳ'=>'a','ẵ'=>'a', 'â'=>'a','ấ'=>'a','ầ'=>'a','ẩ'=>'a','ẫ'=>'a','ậ'=>'a',
        'è'=>'e','é'=>'e','ẻ'=>'e','ẽ'=>'e','ẹ'=>'e', 'ê'=>'e','ế'=>'e','ề'=>'e','ể'=>'e','ễ'=>'e','ệ'=>'e',
        'ì'=>'i','í'=>'i','ỉ'=>'i','ĩ'=>'i','ị'=>'i',
        'ò'=>'o','ó'=>'o','ỏ'=>'o','õ'=>'o','ọ'=>'o', 'ô'=>'o','ố'=>'o','ồ'=>'o','ổ'=>'o','ỗ'=>'o','ộ'=>'o', 'ơ'=>'o','ớ'=>'o','ờ'=>'o','ở'=>'o','ỡ'=>'o','ợ'=>'o',
        'ù'=>'u','ú'=>'u','ủ'=>'u','ũ'=>'u','ụ'=>'u', 'ư'=>'u','ứ'=>'u','ừ'=>'u','ử'=>'u','ữ'=>'u','ự'=>'u',
        'ỳ'=>'y','ý'=>'y','ỷ'=>'y','ỹ'=>'y','ỵ'=>'y', 'đ'=>'d',
    ];
    $ascii = strtr(mb_strtolower($cName, 'UTF-8'), $map);
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', $ascii), '-');
    
    $stmtCat->execute([
        ':name'        => $cName,
        ':slug'        => $slug,
        ':description' => "Đồ dùng " . $cName . " chính hãng.",
        ':created_at'  => date('Y-m-d H:i:s')
    ]);
    $categoryIds[] = $pdo->lastInsertId();
}
echo "🏷️  Đã tạo 10 Danh mục sản phẩm.\n";

// ============================================================
// 5. Sinh ngẫu nhiên 50 Sản phẩm
// ============================================================
$productPrefixes = ['Pro', 'Ultra', 'Max', 'Lite', 'Plus', 'Mini', 'Gamer', 'Elite', 'Air', 'OLED'];
$stmtProd = $pdo->prepare("
    INSERT INTO products (name, category_id, price, quantity, description, status, created_at)
    VALUES (:name, :cat_id, :price, :qty, :desc, :status, :created_at)
");

for ($i = 1; $i <= 50; $i++) {
    $cId    = $categoryIds[array_rand($categoryIds)];
    $pName  = "Sản phẩm Demo " . $i . " " . $productPrefixes[array_rand($productPrefixes)];
    $price  = mt_rand(100, 20000) / 10; // 10.0 to 2000.0
    $qty    = mt_rand(0, 100);
    $status = (mt_rand(1, 10) > 2) ? 'active' : 'inactive'; // 80% active
    
    $stmtProd->execute([
        ':name'       => $pName,
        ':cat_id'     => $cId,
        ':price'      => $price,
        ':qty'        => $qty,
        ':desc'       => "Đây là dòng nội dung mô tả cho " . $pName . ". Sản phẩm tuyệt vời.",
        ':status'     => $status,
        ':created_at' => randomDate('2025-01-01', '2026-04-08')
    ]);
}
echo "📦 Đã tạo 50 Sản phẩm ảo ngẫu nhiên.\n";

// ============================================================
// 6. Sinh ngẫu nhiên 100 Đơn hàng
// ============================================================
$pdo->exec("DELETE FROM order_details");
$pdo->exec("DELETE FROM orders");
$pdo->exec("ALTER TABLE order_details AUTO_INCREMENT = 1");
$pdo->exec("ALTER TABLE orders AUTO_INCREMENT = 1");
echo "🗑️  Đã xóa dữ liệu orders cũ.\n";

$stmtOrder = $pdo->prepare("
    INSERT INTO orders (user_id, customer_name, customer_email, customer_phone, shipping_address, total_amount, status, created_at)
    VALUES (:user_id, :c_name, :c_email, :c_phone, :address, :total, :status, :created_at)
");

$stmtDetail = $pdo->prepare("
    INSERT INTO order_details (order_id, product_id, product_name, price, quantity, created_at)
    VALUES (:order_id, :product_id, :product_name, :price, :quantity, :created_at)
");

// Lấy danh sách users
$users = $pdo->query("SELECT id, name, email FROM users WHERE role = 'user'")->fetchAll();
// Lấy danh sách products
$products = $pdo->query("SELECT id, name, price FROM products")->fetchAll();

$orderStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
$orderCount = 0;

for ($i = 1; $i <= 100; $i++) {
    $user = $users[array_rand($users)];
    $status = $orderStatuses[array_rand($orderStatuses)];
    $year = (mt_rand(1, 10) > 2) ? 2026 : mt_rand(2025, 2026);
    $month = str_pad(mt_rand(1, 12), 2, '0', STR_PAD_LEFT);
    $day = str_pad(mt_rand(1, 28), 2, '0', STR_PAD_LEFT);
    $createdAt = "$year-$month-$day " . str_pad(mt_rand(0, 23), 2, '0', STR_PAD_LEFT) . ":" . str_pad(mt_rand(0, 59), 2, '0', STR_PAD_LEFT) . ":00";

    $stmtOrder->execute([
        ':user_id'    => $user['id'],
        ':c_name'     => $user['name'],
        ':c_email'    => $user['email'],
        ':c_phone'    => '09' . mt_rand(10000000, 99999999),
        ':address'    => "Địa chỉ số $i, Quận " . mt_rand(1, 12) . ", TP. HCM",
        ':total'      => 0, // Sẽ update sau
        ':status'     => $status,
        ':created_at' => $createdAt
    ]);
    
    $orderId = $pdo->lastInsertId();
    $totalAmount = 0;
    
    // Mỗi đơn hàng có 1-3 sản phẩm
    $numItems = mt_rand(1, 3);
    for ($j = 0; $j < $numItems; $j++) {
        $prod = $products[array_rand($products)];
        $qty = mt_rand(1, 3);
        $totalAmount += ($prod['price'] * $qty);
        
        $stmtDetail->execute([
            ':order_id'     => $orderId,
            ':product_id'   => $prod['id'],
            ':product_name' => $prod['name'],
            ':price'        => $prod['price'],
            ':quantity'     => $qty,
            ':created_at'   => $createdAt
        ]);
    }
    
    $pdo->query("UPDATE orders SET total_amount = $totalAmount WHERE id = $orderId");
    $orderCount++;
}

echo "🛍️  Đã tạo $orderCount Đơn hàng ngẫu nhiên.\n";
echo "✅ Quá trình seeding hoàn tất!\n";
