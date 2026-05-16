<?php
// seller/index.php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!is_seller()) {
    redirect('../login.php');
}

$user_id = $_SESSION['user_id'];
$message = '';

// Fetch Store Data
$stmt = $pdo->prepare("SELECT * FROM stores WHERE user_id = ?");
$stmt->execute([$user_id]);
$store = $stmt->fetch();

if (!$store) {
    // Should not happen if registration logic is correct
    die("Store not found.");
}

// Handle Store Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_store'])) {
    $name = clean($_POST['name']);
    $description = clean($_POST['description']);

    $stmt = $pdo->prepare("UPDATE stores SET name = ?, description = ? WHERE user_id = ?");
    $stmt->execute([$name, $description, $user_id]);

    $message = 'تم تحديث بيانات المتجر بنجاح.';
    // Refresh store data
    $stmt = $pdo->prepare("SELECT * FROM stores WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $store = $stmt->fetch();
}

// Fetch Stats
$stmt = $pdo->prepare("SELECT COUNT(*) as products_count FROM products WHERE store_id = ?");
$stmt->execute([$store['id']]);
$products_count = $stmt->fetch()['products_count'];

$page_title = 'لوحة تحكم البائع';
include '../includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold">لوحة تحكم البائع</h1>
            <p class="text-slate-500">أهلاً بك في متجر <?php echo $store['name']; ?></p>
        </div>
        <div class="flex gap-2">
            <a href="products.php" class="btn btn-primary text-sm">إدارة المنتجات</a>
            <a href="orders.php" class="btn btn-secondary text-sm">الطلبات الواردة</a>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-500/10 border border-green-500 text-green-500 p-4 rounded-lg mb-6">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="card p-6 border-r-4 border-blue-500">
            <div class="text-slate-500 text-sm mb-1">إجمالي المنتجات</div>
            <div class="text-2xl font-bold"><?php echo $products_count; ?></div>
        </div>
        <div class="card p-6 border-r-4 border-green-500">
            <div class="text-slate-500 text-sm mb-1">المبيعات</div>
            <div class="text-2xl font-bold"><?php echo $store['total_sales']; ?></div>
        </div>
        <div class="card p-6 border-r-4 border-yellow-500">
            <div class="text-slate-500 text-sm mb-1">الإيرادات</div>
            <div class="text-2xl font-bold font-mono"><?php echo format_price($store['revenue']); ?></div>
        </div>
        <div class="card p-6 border-r-4 border-purple-500">
            <div class="text-slate-500 text-sm mb-1">التقييم</div>
            <div class="text-2xl font-bold"><i class="fa-solid fa-star text-yellow-500 text-lg"></i> <?php echo $store['rating']; ?></div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="md:col-span-2">
            <div class="card p-6">
                <h2 class="text-xl font-bold mb-6 pb-2 border-b dark:border-slate-700">بيانات المتجر</h2>
                <form method="POST" class="space-y-4">
                    <input type="hidden" name="update_store" value="1">
                    <div>
                        <label class="block text-sm font-medium mb-1">اسم المتجر</label>
                        <input type="text" name="name" value="<?php echo $store['name']; ?>" required
                            class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">وصف المتجر</label>
                        <textarea name="description" rows="4"
                            class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none"><?php echo $store['description']; ?></textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">لوغو المتجر (URL)</label>
                            <input type="text" name="logo" value="<?php echo $store['logo']; ?>" placeholder="https://..."
                                class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">صورة الغلاف (URL)</label>
                            <input type="text" name="cover_image" value="<?php echo $store['cover_image']; ?>" placeholder="https://..."
                                class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">تحديث بيانات المتجر</button>
                </form>
            </div>
        </div>

        <div>
            <div class="card p-6">
                <h2 class="text-xl font-bold mb-4">معلومات الحساب</h2>
                <div class="space-y-4 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">اسم المستخدم:</span>
                        <span class="font-bold"><?php echo $_SESSION['username']; ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">تاريخ الانضمام:</span>
                        <span><?php echo date('Y-m-d', strtotime($store['created_at'])); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">حالة التوثيق:</span>
                        <?php if ($store['is_trusted']): ?>
                            <span class="text-blue-500 font-bold"><i class="fa-solid fa-circle-check"></i> موثوق</span>
                        <?php else: ?>
                            <span class="text-slate-500">غير موثوق</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="mt-8 pt-6 border-t dark:border-slate-700">
                    <h3 class="font-bold mb-2 text-sm text-red-500">منطقة الخطر</h3>
                    <button class="text-xs text-red-500 hover:underline">حذف المتجر نهائياً</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
