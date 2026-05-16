<?php
// cart.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$message = '';

// Handle Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $product_id = (int)($_POST['product_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 1);

    if ($action === 'add' && $product_id) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
        $message = 'تم إضافة المنتج للسلة.';
    } elseif ($action === 'update' && $product_id) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    } elseif ($action === 'remove' && $product_id) {
        unset($_SESSION['cart'][$product_id]);
    }
}

// Fetch Cart Products
$cart_products = [];
$total_price = 0;
if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $pdo->prepare("SELECT p.*, s.name as store_name FROM products p LEFT JOIN stores s ON p.store_id = s.id WHERE p.id IN ($placeholders)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();

    foreach ($products as $p) {
        $p['cart_quantity'] = $_SESSION['cart'][$p['id']];
        $p['subtotal'] = $p['price'] * $p['cart_quantity'];
        $cart_products[] = $p;
        $total_price += $p['subtotal'];
    }
}

$page_title = 'سلة المشتريات';
include 'includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">سلة المشتريات</h1>

    <?php if ($message): ?>
        <div class="bg-green-500/10 border border-green-500 text-green-500 p-4 rounded-lg mb-6">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <?php if ($cart_products): ?>
        <div class="flex flex-col lg:flex-row gap-12">
            <div class="lg:w-2/3">
                <div class="space-y-4">
                    <?php foreach ($cart_products as $p): ?>
                        <div class="card p-4 flex gap-4 items-center">
                            <div class="w-20 h-20 bg-slate-100 dark:bg-slate-700 rounded-lg flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-image text-slate-400"></i>
                            </div>
                            <div class="flex-grow">
                                <a href="product.php?id=<?php echo $p['id']; ?>" class="font-bold hover:text-blue-500 transition"><?php echo $p['name']; ?></a>
                                <div class="text-xs text-slate-500 mt-1"><?php echo $p['store_name'] ?: 'بائع فردي'; ?></div>
                                <div class="text-blue-500 font-mono font-bold mt-2"><?php echo format_price($p['price']); ?></div>
                            </div>
                            <div class="flex items-center gap-4">
                                <form method="POST" class="flex items-center border dark:border-slate-700 rounded-lg overflow-hidden">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                                    <button type="submit" name="quantity" value="<?php echo $p['cart_quantity'] - 1; ?>" class="px-3 py-1 hover:bg-slate-100 dark:hover:bg-slate-700">-</button>
                                    <span class="px-4 py-1 text-sm font-bold border-x dark:border-slate-700"><?php echo $p['cart_quantity']; ?></span>
                                    <button type="submit" name="quantity" value="<?php echo $p['cart_quantity'] + 1; ?>" class="px-3 py-1 hover:bg-slate-100 dark:hover:bg-slate-700">+</button>
                                </form>
                                <form method="POST">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                                    <button type="submit" class="text-red-500 hover:text-red-700 transition">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="lg:w-1/3">
                <div class="card p-6 sticky top-24">
                    <h2 class="font-bold text-xl mb-6 pb-2 border-b dark:border-slate-700">ملخص الطلب</h2>
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between">
                            <span class="text-slate-500">المجموع الفرعي:</span>
                            <span class="font-mono"><?php echo format_price($total_price); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">التوصيل:</span>
                            <span class="text-green-500 font-bold">مجاني</span>
                        </div>
                        <div class="flex justify-between text-xl font-bold pt-4 border-t dark:border-slate-700">
                            <span>الإجمالي:</span>
                            <span class="text-blue-600 dark:text-blue-400 font-mono"><?php echo format_price($total_price); ?></span>
                        </div>
                    </div>
                    <a href="checkout.php" class="w-full btn btn-primary flex items-center justify-center gap-2">
                        إتمام الشراء <i class="fa-solid fa-arrow-left"></i>
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-20 bg-slate-100 dark:bg-slate-800/50 rounded-2xl">
            <i class="fa-solid fa-cart-shopping text-6xl mb-6 opacity-20"></i>
            <p class="text-xl mb-8 text-slate-500">سلة مشترياتك فارغة حالياً.</p>
            <a href="search.php" class="btn btn-primary">ابدأ التسوق الآن</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
