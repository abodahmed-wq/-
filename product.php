<?php
// product.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$id = (int)($_GET['id'] ?? 0);

if (!$id) {
    redirect('index.php');
}

// Fetch Product
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name, s.name as store_name, s.logo as store_logo, s.is_trusted, u.username as seller_name
                    FROM products p
                    JOIN categories c ON p.category_id = c.id
                    JOIN users u ON p.user_id = u.id
                    LEFT JOIN stores s ON p.store_id = s.id
                    WHERE p.id = ? AND p.is_hidden = 0");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    redirect('index.php');
}

// Increment Views
$stmt = $pdo->prepare("UPDATE products SET views = views + 1 WHERE id = ?");
$stmt->execute([$id]);

// Fetch Reviews
$stmt = $pdo->prepare("SELECT r.*, u.username FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.created_at DESC");
$stmt->execute([$id]);
$reviews = $stmt->fetchAll();

$page_title = $product['name'];
include 'includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <!-- Breadcrumbs -->
    <nav class="flex text-sm text-slate-500 mb-8 gap-2">
        <a href="index.php" class="hover:text-blue-500">الرئيسية</a>
        <span>/</span>
        <a href="search.php?category=<?php echo $product['category_id']; ?>" class="hover:text-blue-500"><?php echo $product['category_name']; ?></a>
        <span>/</span>
        <span class="text-slate-900 dark:text-slate-100 font-bold"><?php echo $product['name']; ?></span>
    </nav>

    <div class="flex flex-col lg:flex-row gap-12">
        <!-- Product Image Gallery -->
        <div class="lg:w-1/2">
            <div class="card bg-slate-200 dark:bg-slate-800 h-[400px] md:h-[500px] flex items-center justify-center relative overflow-hidden">
                <i class="fa-solid fa-image text-8xl text-slate-400 opacity-20"></i>
                <div class="absolute top-4 right-4 flex gap-2">
                    <?php if ($product['is_featured']): ?>
                        <span class="bg-yellow-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">مميز</span>
                    <?php endif; ?>
                    <span class="bg-slate-900/50 text-white text-xs font-bold px-3 py-1 rounded-full backdrop-blur-md">
                        <?php echo $product['condition'] === 'new' ? 'جديد' : 'مستعمل'; ?>
                    </span>
                </div>
            </div>
            <!-- Mock thumbnails -->
            <div class="grid grid-cols-4 gap-4 mt-4">
                <?php for($i=0; $i<4; $i++): ?>
                    <div class="card aspect-square bg-slate-100 dark:bg-slate-800 border-2 <?php echo $i===0 ? 'border-blue-500' : 'border-transparent'; ?> flex items-center justify-center cursor-pointer">
                        <i class="fa-solid fa-image text-slate-400"></i>
                    </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- Product Info -->
        <div class="lg:w-1/2">
            <h1 class="text-3xl md:text-4xl font-bold mb-4"><?php echo $product['name']; ?></h1>

            <div class="flex items-center gap-4 mb-6">
                <div class="flex text-yellow-500">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-regular fa-star-half-stroke"></i>
                </div>
                <span class="text-sm text-slate-500">(<?php echo count($reviews); ?> تقييم)</span>
                <span class="text-sm text-slate-500">|</span>
                <span class="text-sm text-slate-500"><i class="fa-regular fa-eye"></i> <?php echo $product['views']; ?> مشاهدة</span>
            </div>

            <div class="text-3xl font-bold text-blue-600 dark:text-blue-400 font-mono mb-8">
                <?php echo format_price($product['price']); ?>
            </div>

            <p class="text-slate-600 dark:text-slate-400 leading-relaxed mb-8">
                <?php echo nl2br($product['description']); ?>
            </p>

            <div class="grid grid-cols-2 gap-4 mb-8">
                <div class="bg-slate-100 dark:bg-slate-800 p-4 rounded-xl">
                    <div class="text-xs text-slate-500 mb-1">الكمية المتوفرة</div>
                    <div class="font-bold"><?php echo $product['quantity']; ?> قطعة</div>
                </div>
                <div class="bg-slate-100 dark:bg-slate-800 p-4 rounded-xl">
                    <div class="text-xs text-slate-500 mb-1">الموقع</div>
                    <div class="font-bold"><?php echo $product['governorate'] ?: 'بغداد'; ?></div>
                </div>
            </div>

            <div class="flex gap-4">
                <form action="cart.php" method="POST" class="flex-grow flex gap-4">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['quantity']; ?>"
                        class="w-20 bg-slate-100 dark:bg-slate-800 border-none rounded-lg text-center font-bold outline-none">
                    <button type="submit" class="flex-grow btn btn-primary flex items-center justify-center gap-2">
                        <i class="fa-solid fa-cart-plus"></i> إضافة للسلة
                    </button>
                </form>
                <button class="w-12 h-12 btn btn-secondary flex items-center justify-center text-xl">
                    <i class="fa-regular fa-heart"></i>
                </button>
            </div>

            <!-- Seller Card -->
            <div class="mt-12 p-6 border border-slate-200 dark:border-slate-700 rounded-2xl flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-600/10 text-blue-500 rounded-full flex items-center justify-center text-xl font-bold">
                        <?php echo mb_substr($product['store_name'] ?: $product['seller_name'], 0, 1); ?>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="font-bold"><?php echo $product['store_name'] ?: $product['seller_name']; ?></h3>
                            <?php if ($product['is_trusted']): ?>
                                <i class="fa-solid fa-circle-check text-blue-500 text-xs"></i>
                            <?php endif; ?>
                        </div>
                        <div class="text-xs text-slate-500"><?php echo $product['store_name'] ? 'متجر معتمد' : 'بائع فردي'; ?></div>
                    </div>
                </div>
                <a href="#" class="text-blue-500 text-sm font-bold hover:underline">زيارة المتجر</a>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="mt-20">
        <h2 class="text-2xl font-bold mb-8">آراء العملاء</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <?php foreach ($reviews as $review): ?>
                <div class="card p-6">
                    <div class="flex justify-between mb-4">
                        <div class="font-bold"><?php echo $review['username']; ?></div>
                        <div class="text-yellow-500 text-xs">
                            <?php for($i=0; $i<$review['rating']; $i++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
                        </div>
                    </div>
                    <p class="text-sm text-slate-600 dark:text-slate-400"><?php echo $review['comment']; ?></p>
                    <div class="text-[10px] text-slate-400 mt-4"><?php echo date('Y-m-d', strtotime($review['created_at'])); ?></div>
                </div>
            <?php endforeach; ?>

            <?php if (!$reviews): ?>
                <div class="col-span-full py-10 text-center text-slate-500 border-2 border-dashed border-slate-200 dark:border-slate-700 rounded-2xl">
                    لا توجد تقييمات لهذا المنتج بعد. كن أول من يقيمه!
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
