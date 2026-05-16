<?php
// search.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$query = clean($_GET['q'] ?? '');
$category_id = (int)($_GET['category'] ?? 0);
$condition = clean($_GET['condition'] ?? '');
$min_price = (float)($_GET['min_price'] ?? 0);
$max_price = (float)($_GET['max_price'] ?? 0);
$featured = (int)($_GET['featured'] ?? 0);

$sql = "SELECT p.*, s.name as store_name FROM products p LEFT JOIN stores s ON p.store_id = s.id WHERE p.is_hidden = 0";
$params = [];

if ($query) {
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$query%";
    $params[] = "%$query%";
}

if ($category_id) {
    $sql .= " AND p.category_id = ?";
    $params[] = $category_id;
}

if ($condition) {
    $sql .= " AND p.condition = ?";
    $params[] = $condition;
}

if ($min_price) {
    $sql .= " AND p.price >= ?";
    $params[] = $min_price;
}

if ($max_price) {
    $sql .= " AND p.price <= ?";
    $params[] = $max_price;
}

if ($featured) {
    $sql .= " AND p.is_featured = 1";
}

$sql .= " ORDER BY p.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Categories for filter
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

$page_title = 'البحث عن منتجات';
include 'includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filters -->
        <aside class="w-full lg:w-1/4">
            <div class="card p-6 sticky top-24">
                <h2 class="font-bold text-lg mb-6 pb-2 border-b dark:border-slate-700">تصفية النتائج</h2>
                <form action="search.php" method="GET" class="space-y-6">
                    <div>
                        <label class="block text-sm font-bold mb-2">بحث</label>
                        <input type="text" name="q" value="<?php echo $query; ?>" placeholder="عن ماذا تبحث؟"
                            class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-2 text-sm focus:ring-1 focus:ring-blue-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-2">القسم</label>
                        <select name="category" class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-2 text-sm outline-none">
                            <option value="0">الكل</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo $category_id == $cat['id'] ? 'selected' : ''; ?>><?php echo $cat['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-2">الحالة</label>
                        <div class="flex flex-col gap-2">
                            <label class="flex items-center gap-2 text-sm cursor-pointer">
                                <input type="radio" name="condition" value="" <?php echo $condition == '' ? 'checked' : ''; ?>> الكل
                            </label>
                            <label class="flex items-center gap-2 text-sm cursor-pointer">
                                <input type="radio" name="condition" value="new" <?php echo $condition == 'new' ? 'checked' : ''; ?>> جديد
                            </label>
                            <label class="flex items-center gap-2 text-sm cursor-pointer">
                                <input type="radio" name="condition" value="used" <?php echo $condition == 'used' ? 'checked' : ''; ?>> مستعمل
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-2">نطاق السعر</label>
                        <div class="flex items-center gap-2">
                            <input type="number" name="min_price" value="<?php echo $min_price ?: ''; ?>" placeholder="من"
                                class="w-1/2 bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-2 text-sm outline-none">
                            <input type="number" name="max_price" value="<?php echo $max_price ?: ''; ?>" placeholder="إلى"
                                class="w-1/2 bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-2 text-sm outline-none">
                        </div>
                    </div>

                    <button type="submit" class="w-full btn btn-primary text-sm py-2">تطبيق التصفية</button>
                    <a href="search.php" class="block text-center text-xs text-slate-500 hover:underline">إعادة تعيين</a>
                </form>
            </div>
        </aside>

        <!-- Product Grid -->
        <main class="w-full lg:w-3/4">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">النتائج (<?php echo count($products); ?>)</h1>
                <select class="bg-transparent border-none text-sm outline-none">
                    <option>الأحدث أولاً</option>
                    <option>السعر: من الأقل للأعلى</option>
                    <option>السعر: من الأعلى للأقل</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                <?php foreach ($products as $product): ?>
                    <div class="card group hover:shadow-xl transition flex flex-col h-full">
                        <div class="relative h-48 bg-slate-200 dark:bg-slate-700 overflow-hidden">
                            <i class="fa-solid fa-image absolute inset-0 flex items-center justify-center text-4xl text-slate-400"></i>
                            <?php if ($product['is_featured']): ?>
                                <span class="absolute top-2 right-2 bg-yellow-500 text-white text-[10px] font-bold px-2 py-1 rounded">مميز</span>
                            <?php endif; ?>
                            <?php if ($product['condition'] === 'used'): ?>
                                <span class="absolute top-2 left-2 bg-slate-800/80 text-white text-[10px] font-bold px-2 py-1 rounded">مستعمل</span>
                            <?php endif; ?>
                        </div>
                        <div class="p-4 flex flex-col flex-grow">
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="font-bold text-lg mb-2 hover:text-blue-500 transition line-clamp-2"><?php echo $product['name']; ?></a>
                            <div class="text-sm text-slate-500 mb-4"><?php echo $product['store_name'] ?: 'بائع فردي'; ?></div>
                            <div class="mt-auto flex justify-between items-center">
                                <span class="text-blue-600 dark:text-blue-400 font-bold font-mono text-lg"><?php echo format_price($product['price']); ?></span>
                                <button class="w-10 h-10 bg-slate-100 dark:bg-slate-700 rounded-full flex items-center justify-center hover:bg-blue-600 hover:text-white transition">
                                    <i class="fa-solid fa-cart-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if (!$products): ?>
                    <div class="col-span-full py-20 text-center text-slate-500">
                        <i class="fa-solid fa-magnifying-glass text-4xl mb-4 opacity-20"></i>
                        <p>لم يتم العثور على نتائج تطابق معايير بحثك.</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
