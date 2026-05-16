<?php
// seller/products.php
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

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ? AND store_id = ?");
    $stmt->execute([$id, $store['id']]);
    $message = 'تم حذف المنتج بنجاح.';
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name']);
    $description = clean($_POST['description']);
    $price = (float)$_POST['price'];
    $quantity = (int)$_POST['quantity'];
    $category_id = (int)$_POST['category_id'];
    $condition = clean($_POST['condition']);

    if (isset($_POST['product_id']) && !empty($_POST['product_id'])) {
        // Edit
        $product_id = (int)$_POST['product_id'];
        $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, quantity = ?, category_id = ?, condition = ? WHERE id = ? AND store_id = ?");
        $stmt->execute([$name, $description, $price, $quantity, $category_id, $condition, $product_id, $store['id']]);
        $message = 'تم تحديث المنتج بنجاح.';
    } else {
        // Add
        $stmt = $pdo->prepare("INSERT INTO products (store_id, user_id, category_id, name, description, price, quantity, condition) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$store['id'], $user_id, $category_id, $name, $description, $price, $quantity, $condition]);
        $message = 'تم إضافة المنتج بنجاح.';
    }
}

// Fetch Categories
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

// Fetch Seller's Products
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.store_id = ? ORDER BY p.created_at DESC");
$stmt->execute([$store['id']]);
$products = $stmt->fetchAll();

$page_title = 'إدارة منتجاتي';
include '../includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">إدارة منتجاتي</h1>
        <button onclick="document.getElementById('productForm').classList.toggle('hidden')" class="btn btn-primary text-sm">
            <i class="fa-solid fa-plus"></i> إضافة منتج جديد
        </button>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-500/10 border border-green-500 text-green-500 p-4 rounded-lg mb-6">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <!-- Add/Edit Form (Hidden by default) -->
    <div id="productForm" class="card p-6 mb-8 hidden">
        <h2 class="text-xl font-bold mb-6">بيانات المنتج</h2>
        <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <input type="hidden" name="product_id" id="form_product_id">
            <div class="col-span-1 md:col-span-2">
                <label class="block text-sm font-medium mb-1">اسم المنتج</label>
                <input type="text" name="name" id="form_name" required
                    class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div class="col-span-1 md:col-span-2">
                <label class="block text-sm font-medium mb-1">وصف المنتج</label>
                <textarea name="description" id="form_description" rows="4" required
                    class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">السعر (د.ع)</label>
                <input type="number" name="price" id="form_price" required
                    class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">الكمية المتوفرة</label>
                <input type="number" name="quantity" id="form_quantity" value="1" required
                    class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">القسم</label>
                <select name="category_id" id="form_category_id" required
                    class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">الحالة</label>
                <select name="condition" id="form_condition" required
                    class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="new">جديد</option>
                    <option value="used">مستعمل</option>
                </select>
            </div>
            <div class="col-span-1 md:col-span-2 flex gap-2">
                <button type="submit" class="btn btn-primary">حفظ المنتج</button>
                <button type="button" onclick="document.getElementById('productForm').classList.add('hidden')" class="btn btn-secondary">إلغاء</button>
            </div>
        </form>
    </div>

    <div class="card overflow-x-auto">
        <table class="w-full text-right border-collapse">
            <thead>
                <tr class="bg-slate-100 dark:bg-slate-700/50">
                    <th class="p-4 border-b dark:border-slate-700">المنتج</th>
                    <th class="p-4 border-b dark:border-slate-700">القسم</th>
                    <th class="p-4 border-b dark:border-slate-700">السعر</th>
                    <th class="p-4 border-b dark:border-slate-700">الكمية</th>
                    <th class="p-4 border-b dark:border-slate-700">الحالة</th>
                    <th class="p-4 border-b dark:border-slate-700">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                        <td class="p-4 border-b dark:border-slate-700 font-bold"><?php echo $product['name']; ?></td>
                        <td class="p-4 border-b dark:border-slate-700 text-sm"><?php echo $product['category_name']; ?></td>
                        <td class="p-4 border-b dark:border-slate-700 font-mono text-sm"><?php echo format_price($product['price']); ?></td>
                        <td class="p-4 border-b dark:border-slate-700 text-sm"><?php echo $product['quantity']; ?></td>
                        <td class="p-4 border-b dark:border-slate-700">
                            <?php if ($product['condition'] === 'new'): ?>
                                <span class="bg-blue-500/10 text-blue-500 px-2 py-1 rounded text-xs">جديد</span>
                            <?php else: ?>
                                <span class="bg-orange-500/10 text-orange-500 px-2 py-1 rounded text-xs">مستعمل</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-4 border-b dark:border-slate-700">
                            <div class="flex gap-2">
                                <button onclick="editProduct(<?php echo htmlspecialchars(json_encode($product)); ?>)" class="text-blue-500 hover:underline text-xs">تعديل</button>
                                <a href="?action=delete&id=<?php echo $product['id']; ?>" class="text-red-500 hover:underline text-xs" onclick="return confirm('هل أنت متأكد؟')">حذف</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$products): ?>
                    <tr><td colspan="6" class="p-10 text-center text-slate-500">لا توجد منتجات حالياً. أضف أول منتج لك!</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function editProduct(product) {
    document.getElementById('form_product_id').value = product.id;
    document.getElementById('form_name').value = product.name;
    document.getElementById('form_description').value = product.description;
    document.getElementById('form_price').value = product.price;
    document.getElementById('form_quantity').value = product.quantity;
    document.getElementById('form_category_id').value = product.category_id;
    document.getElementById('form_condition').value = product.condition;

    document.getElementById('productForm').classList.remove('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

<?php include '../includes/footer.php'; ?>
