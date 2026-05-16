<?php
// orders.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Fetch Buyer Orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE buyer_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

$page_title = 'طلباتي';
include 'includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">طلباتي</h1>

    <div class="space-y-6">
        <?php foreach ($orders as $order): ?>
            <div class="card p-6">
                <div class="flex flex-col md:flex-row justify-between gap-4 mb-6">
                    <div>
                        <div class="text-xs font-bold text-slate-500 mb-1">طلب #<?php echo $order['id']; ?></div>
                        <div class="text-sm">التاريخ: <?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></div>
                        <div class="mt-2">
                            <span class="text-sm font-bold">حالة الطلب:</span>
                            <?php
                            $status_map = [
                                'pending' => ['جاري المراجعة', 'bg-blue-500'],
                                'accepted' => ['تم القبول', 'bg-blue-600'],
                                'rejected' => ['مرفوض', 'bg-red-500'],
                                'completed' => ['مكتمل', 'bg-green-500']
                            ];
                            $s = $status_map[$order['status']];
                            ?>
                            <span class="<?php echo $s[1]; ?> text-white px-2 py-0.5 rounded text-[10px] font-bold"><?php echo $s[0]; ?></span>
                        </div>
                    </div>
                    <div class="text-xl font-bold text-blue-500"><?php echo format_price($order['total_price']); ?></div>
                </div>

                <div class="border-t dark:border-slate-700 pt-4">
                    <?php
                    $stmt = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                    $stmt->execute([$order['id']]);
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
            <div class="text-center py-20 text-slate-500 bg-slate-50 dark:bg-slate-800/50 rounded-2xl">
                لم تقم بأي طلبات بعد.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
