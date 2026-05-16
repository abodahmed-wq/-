<?php
// test_flow.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

function test($name, $callback) {
    echo "Testing $name... ";
    try {
        $callback();
        echo "\033[32mPASS\033[0m\n";
    } catch (Exception $e) {
        echo "\033[31mFAIL: " . $e->getMessage() . "\033[0m\n";
    }
}

test("Database Connection", function() use ($pdo) {
    $stmt = $pdo->query("SELECT 1");
    if (!$stmt) throw new Exception("Query failed");
});

test("Admin User Existence", function() use ($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute(['abodiq']);
    $user = $stmt->fetch();
    if (!$user || $user['role'] !== 'admin') throw new Exception("Admin user not found or wrong role");
});

test("Category Seeding", function() use ($pdo) {
    $count = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    if ($count < 5) throw new Exception("Categories not seeded correctly, found $count");
});

test("User Registration (Seller)", function() use ($pdo) {
    $username = "test_seller_" . time();
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, 'password', 'seller')");
    $stmt->execute([$username]);
    $user_id = $pdo->lastInsertId();

    $stmt = $pdo->prepare("INSERT INTO stores (user_id, name) VALUES (?, ?)");
    $stmt->execute([$user_id, "$username Store"]);

    $stmt = $pdo->prepare("SELECT * FROM stores WHERE user_id = ?");
    $stmt->execute([$user_id]);
    if (!$stmt->fetch()) throw new Exception("Store not created for seller");
});

test("Product Addition", function() use ($pdo) {
    $stmt = $pdo->prepare("INSERT INTO products (user_id, category_id, name, price, condition) VALUES (1, 1, 'Test Product', 10000, 'new')");
    $stmt->execute();
    if (!$pdo->lastInsertId()) throw new Exception("Failed to add product");
});

echo "\nAll basic tests completed.\n";
?>
