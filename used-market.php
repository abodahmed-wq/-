<?php
// used-market.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$message = '';

// Handle Add Used Item (by Buyer or Seller)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && is_logged_in()) {
    $name = clean($_POST['name']);
    $description = clean($_POST['description']);
    $price = (float)$_POST['price'];
    $category_id = (int)$_POST['category_id'];
    $governorate = clean($_POST['governorate']);

    $stmt = $pdo->prepare("INSERT INTO products (user_id, category_id, name, description, price, condition, governorate) VALUES (?, ?, ?, ?, ?, 'used', ?)");
    if ($stmt->execute([$_SESSION['user_id'], $category_id, $name, $description, $price, $governorate])) {
        $message = 'تم إضافة قطعتك المستعملة بنجاح! ستظهر في سوق المستعمل.';
    }
}

// Fetch Used Products
$stmt = $pdo->query("SELECT p.*, c.name as category_name, u.username as seller_name FROM products p JOIN categories c ON p.category_id = c.id JOIN users u ON p.user_id = u.id WHERE p.condition = 'used' AND p.is_hidden = 0 ORDER BY p.created_at DESC");
$used_products = $stmt->fetchAll();

// Fetch Categories for form
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

$page_title = 'سوق المستعمل';
include 'includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
        <div>
            <h1 class="text-4xl font-bold mb-2">سوق المستعمل</h1>
            <p class="text-slate-500">بيع واشتري القطع التقنية المستعملة مباشرة من المستخدمين.</p>
        </div>
        <?php if (is_logged_in()): ?>
            <button onclick="document.getElementById('usedForm').classList.toggle('hidden')" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> عرض قطعة للبيع
            </button>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary">سجل دخولك لبيع قطعك</a>
        <?php endif; ?>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-500/10 border border-green-500 text-green-500 p-4 rounded-lg mb-8">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <!-- Sell Used Form (Hidden) -->
    <div id="usedForm" class="card p-6 mb-12 hidden">
        <h2 class="text-xl font-bold mb-6">عرض قطعة مستعملة</h2>
        <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="col-span-1 md:col-span-2">
                <label class="block text-sm font-medium mb-1">اسم القطعة</label>
                <input type="text" name="name" required placeholder="مثال: كارت شاشة RTX 3070 مستعمل شهرين"
                    class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div class="col-span-1 md:col-span-2">
                <label class="block text-sm font-medium mb-1">الوصف والتفاصيل</label>
                <textarea name="description" rows="4" required placeholder="اشرح حالة القطعة، العيوب إن وجدت، وسبب البيع..."
                    class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">السعر المطلوب (د.ع)</label>
                <input type="number" name="price" required
                    class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">القسم</label>
                <select name="category_id" required
                    class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">المحافظة</label>
                <select name="governorate" required
                    class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="بغداد">بغداد</option>
                    <option value="البصرة">البصرة</option>
                    <option value="نينوى">نينوى</option>
                    <option value="أربيل">أربيل</option>
                    <option value="النجف">النجف</option>
                    <option value="كربلاء">كربلاء</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">صور القطعة (URL)</label>
                <input type="text" name="image" placeholder="https://..."
                    class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div class="col-span-1 md:col-span-2">
                <button type="submit" class="btn btn-primary">نشر الإعلان</button>
                <button type="button" onclick="document.getElementById('usedForm').classList.add('hidden')" class="btn btn-secondary">إلغاء</button>
            </div>
        </form>
    </div>

    <!-- Product Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <?php foreach ($used_products as $product): ?>
            <div class="card group hover:shadow-xl transition flex flex-col h-full border-2 border-slate-100 dark:border-slate-800">
                <div class="relative h-48 bg-slate-200 dark:bg-slate-700 overflow-hidden">
                    <i class="fa-solid fa-image absolute inset-0 flex items-center justify-center text-4xl text-slate-400"></i>
                    <span class="absolute top-2 left-2 bg-slate-800/80 text-white text-[10px] font-bold px-2 py-1 rounded">مستعمل</span>
                    <span class="absolute bottom-2 right-2 bg-blue-600 text-white text-[10px] font-bold px-2 py-1 rounded flex items-center gap-1">
                        <i class="fa-solid fa-location-dot"></i> <?php echo $product['governorate'] ?: 'بغداد'; ?>
                    </span>
                </div>
                <div class="p-4 flex flex-col flex-grow">
                    <div class="text-[10px] text-blue-500 font-bold mb-1 uppercase tracking-wider"><?php echo $product['category_name']; ?></div>
                    <a href="product.php?id=<?php echo $product['id']; ?>" class="font-bold text-lg mb-2 hover:text-blue-500 transition line-clamp-2"><?php echo $product['name']; ?></a>
                    <div class="text-xs text-slate-500 mb-4 flex items-center gap-1">
                        <i class="fa-solid fa-user text-[10px]"></i> البائع: <?php echo $product['seller_name']; ?>
                    </div>
                    <div class="mt-auto flex justify-between items-center">
                        <span class="text-blue-600 dark:text-blue-400 font-bold font-mono text-lg"><?php echo format_price($product['price']); ?></span>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="w-10 h-10 bg-slate-100 dark:bg-slate-700 rounded-full flex items-center justify-center hover:bg-blue-600 hover:text-white transition">
                            <i class="fa-solid fa-eye text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (!$used_products): ?>
            <div class="col-span-full py-20 text-center text-slate-500">
                لا توجد قطع مستعملة معروضة حالياً.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
