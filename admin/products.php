<?php
// admin/products.php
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

    if ($action === 'hide') {
        $stmt = $pdo->prepare("UPDATE products SET is_hidden = 1 WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'تم إخفاء المنتج.';
    } elseif ($action === 'show') {
        $stmt = $pdo->prepare("UPDATE products SET is_hidden = 0 WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'تم إظهار المنتج.';
    } elseif ($action === 'feature') {
        $stmt = $pdo->prepare("UPDATE products SET is_featured = 1 WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'تم تثبيت المنتج في المنتجات المميزة.';
    } elseif ($action === 'unfeature') {
        $stmt = $pdo->prepare("UPDATE products SET is_featured = 0 WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'تمت إزالة التثبيت عن المنتج.';
    } elseif ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'تم حذف المنتج بنجاح.';
    }
}

// Fetch Products
$stmt = $pdo->query("SELECT p.*, c.name as category_name, u.username as seller_name, s.name as store_name
                    FROM products p
                    JOIN categories c ON p.category_id = c.id
                    JOIN users u ON p.user_id = u.id
                    LEFT JOIN stores s ON p.store_id = s.id
                    ORDER BY p.created_at DESC");
$products = $stmt->fetchAll();

$page_title = 'إدارة المنتجات';
include '../includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">إدارة المنتجات</h1>
        <div class="text-sm text-slate-500">إجمالي المنتجات: <?php echo count($products); ?></div>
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
                    <th class="p-4 border-b dark:border-slate-700">المنتج</th>
                    <th class="p-4 border-b dark:border-slate-700">البائع / المتجر</th>
                    <th class="p-4 border-b dark:border-slate-700">القسم</th>
                    <th class="p-4 border-b dark:border-slate-700">السعر</th>
                    <th class="p-4 border-b dark:border-slate-700">الحالة</th>
                    <th class="p-4 border-b dark:border-slate-700">الإحصائيات</th>
                    <th class="p-4 border-b dark:border-slate-700">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition <?php echo $product['is_hidden'] ? 'opacity-50' : ''; ?>">
                        <td class="p-4 border-b dark:border-slate-700">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded bg-slate-200 dark:bg-slate-700 flex items-center justify-center overflow-hidden">
                                    <i class="fa-solid fa-box text-slate-400"></i>
                                </div>
                                <div>
                                    <div class="font-bold"><?php echo $product['name']; ?></div>
                                    <div class="text-[10px] bg-slate-100 dark:bg-slate-800 px-1 inline-block rounded">
                                        <?php echo $product['condition'] === 'new' ? 'جديد' : 'مستعمل'; ?>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="p-4 border-b dark:border-slate-700 text-sm">
                            <div class="font-medium"><?php echo $product['store_name'] ?: $product['seller_name']; ?></div>
                            <div class="text-[10px] text-slate-500"><?php echo $product['store_name'] ? 'متجر' : 'فرد'; ?></div>
                        </td>
                        <td class="p-4 border-b dark:border-slate-700 text-sm"><?php echo $product['category_name']; ?></td>
                        <td class="p-4 border-b dark:border-slate-700 font-mono text-sm"><?php echo format_price($product['price']); ?></td>
                        <td class="p-4 border-b dark:border-slate-700">
                            <?php if ($product['is_featured']): ?>
                                <span class="bg-yellow-500/10 text-yellow-500 px-2 py-1 rounded text-[10px] font-bold">مميز</span>
                            <?php endif; ?>
                            <?php if ($product['is_hidden']): ?>
                                <span class="bg-slate-500/10 text-slate-500 px-2 py-1 rounded text-[10px] font-bold">مخفي</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-4 border-b dark:border-slate-700 text-xs">
                            <div class="flex flex-col">
                                <span><i class="fa-regular fa-eye"></i> <?php echo $product['views']; ?></span>
                                <span><i class="fa-solid fa-cart-shopping"></i> <?php echo $product['orders_count']; ?></span>
                            </div>
                        </td>
                        <td class="p-4 border-b dark:border-slate-700">
                            <div class="flex gap-2">
                                <?php if ($product['is_hidden']): ?>
                                    <a href="?action=show&id=<?php echo $product['id']; ?>" class="text-blue-500 hover:underline text-xs">إظهار</a>
                                <?php else: ?>
                                    <a href="?action=hide&id=<?php echo $product['id']; ?>" class="text-orange-500 hover:underline text-xs">إخفاء</a>
                                <?php endif; ?>

                                <?php if ($product['is_featured']): ?>
                                    <a href="?action=unfeature&id=<?php echo $product['id']; ?>" class="text-slate-500 hover:underline text-xs">إلغاء التثبيت</a>
                                <?php else: ?>
                                    <a href="?action=feature&id=<?php echo $product['id']; ?>" class="text-yellow-500 hover:underline text-xs">تثبيت</a>
                                <?php endif; ?>

                                <a href="?action=delete&id=<?php echo $product['id']; ?>" class="text-red-500 hover:underline text-xs" onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">حذف</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
