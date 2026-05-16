<?php
// admin/stores.php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!is_admin()) {
    redirect('../login.php');
}

$message = '';

// Handle Actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if ($action === 'trust') {
        $stmt = $pdo->prepare("UPDATE stores SET is_trusted = 1 WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'تم تعيين المتجر كمتجر موثوق.';
    } elseif ($action === 'untrust') {
        $stmt = $pdo->prepare("UPDATE stores SET is_trusted = 0 WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'تمت إزالة حالة الموثوقية من المتجر.';
    } elseif ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM stores WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'تم حذف المتجر بنجاح.';
    }
}

// Fetch Stores
$stmt = $pdo->query("SELECT s.*, u.username as owner_name FROM stores s JOIN users u ON s.user_id = u.id ORDER BY s.created_at DESC");
$stores = $stmt->fetchAll();

$page_title = 'إدارة المتاجر';
include '../includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">إدارة المتاجر</h1>
        <div class="text-sm text-slate-500">إجمالي المتاجر: <?php echo count($stores); ?></div>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-500/10 border border-green-500 text-green-500 p-4 rounded-lg mb-6">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="card overflow-x-auto">
        <table class="w-full text-right border-collapse">
            <thead>
                <tr class="bg-slate-100 dark:bg-slate-700/50">
                    <th class="p-4 border-b dark:border-slate-700">المتجر</th>
                    <th class="p-4 border-b dark:border-slate-700">المالك</th>
                    <th class="p-4 border-b dark:border-slate-700">التقييم</th>
                    <th class="p-4 border-b dark:border-slate-700">المبيعات</th>
                    <th class="p-4 border-b dark:border-slate-700">الإيرادات</th>
                    <th class="p-4 border-b dark:border-slate-700">موثوق؟</th>
                    <th class="p-4 border-b dark:border-slate-700">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stores as $store): ?>
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                        <td class="p-4 border-b dark:border-slate-700">
                            <div class="flex items-center gap-3">
                                <?php if ($store['logo']): ?>
                                    <img src="<?php echo $store['logo']; ?>" class="w-10 h-10 rounded-full object-cover">
                                <?php else: ?>
                                    <div class="w-10 h-10 rounded-full bg-blue-600/20 text-blue-500 flex items-center justify-center font-bold">
                                        <?php echo mb_substr($store['name'], 0, 1); ?>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="font-bold"><?php echo $store['name']; ?></div>
                                    <div class="text-[10px] text-slate-500"><?php echo date('Y-m-d', strtotime($store['created_at'])); ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="p-4 border-b dark:border-slate-700 text-sm"><?php echo $store['owner_name']; ?></td>
                        <td class="p-4 border-b dark:border-slate-700">
                            <span class="text-yellow-500"><i class="fa-solid fa-star text-xs"></i> <?php echo $store['rating']; ?></span>
                        </td>
                        <td class="p-4 border-b dark:border-slate-700 text-sm"><?php echo $store['total_sales']; ?></td>
                        <td class="p-4 border-b dark:border-slate-700 text-sm font-mono"><?php echo format_price($store['revenue']); ?></td>
                        <td class="p-4 border-b dark:border-slate-700">
                            <?php if ($store['is_trusted']): ?>
                                <span class="text-blue-500" title="متجر موثوق"><i class="fa-solid fa-circle-check"></i></span>
                            <?php else: ?>
                                <span class="text-slate-400" title="غير موثوق"><i class="fa-regular fa-circle"></i></span>
                            <?php endif; ?>
                        </td>
                        <td class="p-4 border-b dark:border-slate-700">
                            <div class="flex gap-2">
                                <?php if (!$store['is_trusted']): ?>
                                    <a href="?action=trust&id=<?php echo $store['id']; ?>" class="text-blue-500 hover:underline text-xs">توثيق</a>
                                <?php else: ?>
                                    <a href="?action=untrust&id=<?php echo $store['id']; ?>" class="text-orange-500 hover:underline text-xs">إلغاء التوثيق</a>
                                <?php endif; ?>
                                <a href="?action=delete&id=<?php echo $store['id']; ?>" class="text-red-500 hover:underline text-xs" onclick="return confirm('هل أنت متأكد من حذف هذا المتجر؟')">حذف</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
