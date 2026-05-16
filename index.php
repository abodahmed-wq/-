<?php
// index.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Fetch Categories
$categories = $pdo->query("SELECT * FROM categories LIMIT 6")->fetchAll();

// Fetch Featured Products
$featured = $pdo->query("SELECT p.*, s.name as store_name FROM products p LEFT JOIN stores s ON p.store_id = s.id WHERE p.is_featured = 1 AND p.is_hidden = 0 ORDER BY p.created_at DESC LIMIT 4")->fetchAll();

// Fetch Latest Products
$latest = $pdo->query("SELECT p.*, s.name as store_name FROM products p LEFT JOIN stores s ON p.store_id = s.id WHERE p.is_hidden = 0 ORDER BY p.created_at DESC LIMIT 8")->fetchAll();

$page_title = 'الرئيسية';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
    <div class="container mx-auto px-4 flex flex-col md:flex-row items-center justify-between gap-12">
        <div class="md:w-1/2 text-center md:text-right">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">أكبر سوق إلكتروني للتقنية في العراق</h1>
            <p class="text-xl text-blue-100 mb-8 leading-relaxed">تصفح آلاف المنتجات الإلكترونية الجديدة والمستعملة، من أفضل المتاجر والبائعين الموثوقين.</p>
            <div class="flex flex-wrap gap-4 justify-center md:justify-start">
                <a href="search.php" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-bold hover:bg-blue-50 transition shadow-lg">ابدأ التسوق</a>
                <a href="used-market.php" class="bg-blue-700/50 text-white border border-blue-400 px-8 py-3 rounded-lg font-bold hover:bg-blue-700 transition">بيع قطعك المستعملة</a>
            </div>
        </div>
        <div class="md:w-1/2 flex justify-center">
            <div class="relative w-72 h-72 md:w-96 md:h-96">
                <div class="absolute inset-0 bg-blue-400 rounded-full blur-3xl opacity-20"></div>
                <img src="https://images.unsplash.com/photo-1593642702821-c8da6771f0c6?auto=format&fit=crop&q=80&w=1000" class="rounded-2xl shadow-2xl relative z-10 w-full h-full object-cover">
            </div>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="py-16 container mx-auto px-4">
    <h2 class="text-3xl font-bold mb-10 text-center">تصفح حسب القسم</h2>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
        <?php foreach ($categories as $cat): ?>
            <a href="search.php?category=<?php echo $cat['id']; ?>" class="card p-6 flex flex-col items-center hover:shadow-xl hover:-translate-y-1 transition group">
                <div class="w-16 h-16 bg-blue-600/10 text-blue-600 rounded-full flex items-center justify-center text-2xl mb-4 group-hover:bg-blue-600 group-hover:text-white transition">
                    <i class="fa-solid fa-laptop"></i>
                </div>
                <span class="font-bold text-center"><?php echo $cat['name']; ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Featured Products -->
<?php if ($featured): ?>
<section class="py-16 bg-slate-100 dark:bg-slate-800/50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-end mb-10">
            <h2 class="text-3xl font-bold">منتجات مميزة</h2>
            <a href="search.php?featured=1" class="text-blue-500 font-bold hover:underline">عرض الكل</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach ($featured as $product): ?>
                <div class="card group hover:shadow-xl transition flex flex-col h-full">
                    <div class="relative h-48 bg-slate-200 dark:bg-slate-700 overflow-hidden">
                        <i class="fa-solid fa-image absolute inset-0 flex items-center justify-center text-4xl text-slate-400"></i>
                        <span class="absolute top-2 right-2 bg-yellow-500 text-white text-[10px] font-bold px-2 py-1 rounded">مميز</span>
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
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Latest Products -->
<section class="py-16 container mx-auto px-4">
    <div class="flex justify-between items-end mb-10">
        <h2 class="text-3xl font-bold">وصل حديثاً</h2>
        <a href="search.php" class="text-blue-500 font-bold hover:underline">عرض الكل</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <?php foreach ($latest as $product): ?>
            <div class="card group hover:shadow-xl transition flex flex-col h-full">
                <div class="relative h-48 bg-slate-200 dark:bg-slate-700 overflow-hidden">
                    <i class="fa-solid fa-image absolute inset-0 flex items-center justify-center text-4xl text-slate-400"></i>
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
    </div>
</section>

<?php include 'includes/footer.php'; ?>
