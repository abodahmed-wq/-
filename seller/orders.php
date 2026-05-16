<?php
// seller/orders.php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!is_seller()) {
    redirect('../login.php');
}

$user_id = $_SESSION['user_id'];
$message = '';

// Fetch Store Data
$stmt = $pdo->prepare("SELECT id FROM stores WHERE user_id = ?");
$stmt->execute([$user_id]);
$store = $stmt->fetch();

// Handle Status Update
if (isset($_GET['action']) && isset($_GET['id'])) {
    $order_id = (int)$_GET['id'];
    $new_status = $_GET['action'];

    if (in_array($new_status, ['accepted', 'rejected', 'completed'])) {
        // Verify this order belongs to this seller (by checking items)
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ? AND p.store_id = ?");
        $stmt->execute([$order_id, $store['id']]);
        if ($stmt->fetchColumn() > 0) {
            $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$new_status, $order_id]);
            $message = 'تم تحديث حالة الطلب.';

            // If completed, update seller revenue and sales count
            if ($new_status === 'completed') {
                $stmt = $pdo->prepare("SELECT total_price FROM orders WHERE id = ?");
                $stmt->execute([$order_id]);
                $total = $stmt->fetchColumn();

                $stmt = $pdo->prepare("UPDATE stores SET total_sales = total_sales + 1, revenue = revenue + ? WHERE id = ?");
                $stmt->execute([$total, $store['id']]);
            }
        }
    }
}

// Fetch Orders containing items from this store
$stmt = $pdo->prepare("SELECT DISTINCT o.* FROM orders o JOIN order_items oi ON o.id = oi.order_id JOIN products p ON oi.product_id = p.id WHERE p.store_id = ? ORDER BY o.created_at DESC");
$stmt->execute([$store['id']]);
$orders = $stmt->fetchAll();

$page_title = 'الطلبات الواردة';
include '../includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">الطلبات الواردة</h1>

    <?php if ($message): ?>
        <div class="bg-green-500/10 border border-green-500 text-green-500 p-4 rounded-lg mb-6">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="space-y-6">
        <?php foreach ($orders as $order): ?>
            <div class="card p-6">
                <div class="flex flex-col md:flex-row justify-between gap-4 mb-6">
                    <div>
                        <div class="text-xs font-bold text-slate-500 mb-1">طلب #<?php echo $order['id']; ?></div>
                        <div class="text-sm">التاريخ: <?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></div>
                        <div class="mt-2">
                            <span class="text-sm font-bold">معلومات المشتري:</span>
                            <div class="text-xs text-slate-500">
                                الهاتف: <?php echo $order['phone']; ?><br>
                                العنوان: <?php echo $order['governorate']; ?>, <?php echo $order['address']; ?>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col items-end">
                        <div class="text-xl font-bold text-blue-500 mb-2"><?php echo format_price($order['total_price']); ?></div>
                        <div class="flex gap-2">
                            <?php if ($order['status'] === 'pending'): ?>
                                <a href="?action=accepted&id=<?php echo $order['id']; ?>" class="bg-blue-600 text-white px-3 py-1 rounded text-xs">قبول</a>
                                <a href="?action=rejected&id=<?php echo $order['id']; ?>" class="bg-red-600 text-white px-3 py-1 rounded text-xs">رفض</a>
                            <?php elseif ($order['status'] === 'accepted'): ?>
                                <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded text-xs font-bold">مقبول</span>
                                <a href="?action=completed&id=<?php echo $order['id']; ?>" class="bg-green-600 text-white px-3 py-1 rounded text-xs">تم التوصيل</a>
                            <?php elseif ($order['status'] === 'completed'): ?>
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded text-xs font-bold">مكتمل</span>
                            <?php else: ?>
                                <span class="bg-red-100 text-red-600 px-3 py-1 rounded text-xs font-bold">مرفوض</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="border-t dark:border-slate-700 pt-4">
                    <h4 class="text-xs font-bold mb-2 text-slate-500 uppercase">المنتجات:</h4>
                    <?php
                    $stmt = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ? AND p.store_id = ?");
                    $stmt->execute([$order['id'], $store['id']]);
                    $items = $stmt->fetchAll();
                    foreach ($items as $item):
                    ?>
                        <div class="flex justify-between text-sm py-1">
                            <span><?php echo $item['name']; ?> (x<?php echo $item['quantity']; ?>)</span>
                            <span class="font-mono"><?php echo format_price($item['price'] * $item['quantity']); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (!$orders): ?>
            <div class="text-center py-20 text-slate-500">لا توجد طلبات حالياً.</div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
