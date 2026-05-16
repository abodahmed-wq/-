<?php
// checkout.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

if (empty($_SESSION['cart'])) {
    redirect('cart.php');
}

$error = '';
$success = false;

// Calculate Total
$ids = array_keys($_SESSION['cart']);
$placeholders = str_repeat('?,', count($ids) - 1) . '?';
$stmt = $pdo->prepare("SELECT price FROM products WHERE id IN ($placeholders)");
$stmt->execute($ids);
$prices = $stmt->fetchAll();
$total_price = 0;
foreach ($prices as $i => $p) {
    // Note: This simple total calculation assumes one of each, but we should match ID with quantity
}
// Correct total calculation
$total_price = 0;
$stmt = $pdo->prepare("SELECT id, price FROM products WHERE id IN ($placeholders)");
$stmt->execute($ids);
$products = $stmt->fetchAll();
foreach ($products as $p) {
    $total_price += $p['price'] * $_SESSION['cart'][$p['id']];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = clean($_POST['phone']);
    $address = clean($_POST['address']);
    $governorate = clean($_POST['governorate']);

    if (empty($phone) || empty($address) || empty($governorate)) {
        $error = 'يرجى ملء جميع البيانات المطلوبة.';
    } else {
        try {
            $pdo->beginTransaction();

            // Create Order
            $stmt = $pdo->prepare("INSERT INTO orders (buyer_id, total_price, phone, address, governorate) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $total_price, $phone, $address, $governorate]);
            $order_id = $pdo->lastInsertId();

            // Create Order Items
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach ($products as $p) {
                $stmt->execute([$order_id, $p['id'], $_SESSION['cart'][$p['id']], $p['price']]);

                // Update product quantity and order count
                $update_stmt = $pdo->prepare("UPDATE products SET quantity = quantity - ?, orders_count = orders_count + 1 WHERE id = ?");
                $update_stmt->execute([$_SESSION['cart'][$p['id']], $p['id']]);
            }

            $pdo->commit();
            $_SESSION['cart'] = [];
            $success = true;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'حدث خطأ أثناء إتمام الطلب: ' . $e->getMessage();
        }
    }
}

$page_title = 'إتمام الشراء';
include 'includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">إتمام الشراء</h1>

    <?php if ($success): ?>
        <div class="max-w-md mx-auto text-center py-20 card p-8">
            <div class="w-20 h-20 bg-green-500 text-white rounded-full flex items-center justify-center text-4xl mx-auto mb-6 shadow-lg">
                <i class="fa-solid fa-check"></i>
            </div>
            <h2 class="text-2xl font-bold mb-4">تم إرسال طلبك بنجاح!</h2>
            <p class="text-slate-500 mb-8">شكراً لتسوقك معنا. سيقوم البائع بالتواصل معك قريباً لتأكيد الطلب.</p>
            <a href="index.php" class="btn btn-primary">العودة للرئيسية</a>
        </div>
    <?php else: ?>
        <div class="flex flex-col lg:flex-row gap-12">
            <div class="lg:w-2/3">
                <div class="card p-6">
                    <h2 class="font-bold text-xl mb-6 pb-2 border-b dark:border-slate-700">بيانات التوصيل</h2>

                    <?php if ($error): ?>
                        <div class="bg-red-500/10 border border-red-500 text-red-500 p-3 rounded-md mb-6 text-sm">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" id="checkoutForm" class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold mb-2">رقم الهاتف</label>
                            <input type="tel" name="phone" placeholder="07XXXXXXXXX" required
                                class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-bold mb-2">المحافظة</label>
                            <select name="governorate" required
                                class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                                <option value="">اختر المحافظة...</option>
                                <option value="بغداد">بغداد</option>
                                <option value="البصرة">البصرة</option>
                                <option value="نينوى">نينوى</option>
                                <option value="أربيل">أربيل</option>
                                <option value="النجف">النجف</option>
                                <option value="كربلاء">كربلاء</option>
                                <!-- More governorates can be added -->
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold mb-2">العنوان الكامل</label>
                            <textarea name="address" rows="3" placeholder="الحي، الزقاق، الدار، أقرب نقطة دالة" required
                                class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
                        </div>

                        <div class="pt-4">
                            <p class="text-xs text-slate-500 mb-4">بالضغط على إتمام الطلب، أنت توافق على شروط الخدمة وسياسة الخصوصية الخاصة بمنصة ســوك.</p>
                            <button type="submit" class="w-full btn btn-primary py-4 font-bold text-lg">تأكيد وإتمام الطلب</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="lg:w-1/3">
                <div class="card p-6 sticky top-24">
                    <h2 class="font-bold text-xl mb-6 pb-2 border-b dark:border-slate-700">ملخص الطلب</h2>
                    <div class="space-y-4 mb-6">
                        <?php foreach ($products as $p): ?>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500"><?php echo $p['name']; ?> (x<?php echo $_SESSION['cart'][$p['id']]; ?>)</span>
                                <span class="font-mono"><?php echo format_price($p['price'] * $_SESSION['cart'][$p['id']]); ?></span>
                            </div>
                        <?php endforeach; ?>

                        <div class="flex justify-between text-xl font-bold pt-4 border-t dark:border-slate-700">
                            <span>الإجمالي:</span>
                            <span class="text-blue-600 dark:text-blue-400 font-mono"><?php echo format_price($total_price); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
