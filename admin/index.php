<?php
// admin/index.php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!is_admin()) {
    redirect('../login.php');
}

// Stats fetching
$users_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$sellers_count = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'seller'")->fetchColumn();
$stores_count = $pdo->query("SELECT COUNT(*) FROM stores")->fetchColumn();
$products_count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$used_count = $pdo->query("SELECT COUNT(*) FROM products WHERE condition = 'used'")->fetchColumn();
$orders_count = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(total_price) FROM orders WHERE status = 'completed'")->fetchColumn() ?: 0;
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$tickets_count = $pdo->query("SELECT COUNT(*) FROM tickets")->fetchColumn();

$page_title = 'لوحة المطور';
include '../includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">إحصائيات النظام</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6 mb-12">
        <div class="card p-6 border-b-4 border-blue-500">
            <div class="text-slate-500 text-xs mb-1">المستخدمين</div>
            <div class="text-2xl font-bold"><?php echo $users_count; ?></div>
        </div>
        <div class="card p-6 border-b-4 border-green-500">
            <div class="text-slate-500 text-xs mb-1">البائعين</div>
            <div class="text-2xl font-bold"><?php echo $sellers_count; ?></div>
        </div>
        <div class="card p-6 border-b-4 border-purple-500">
            <div class="text-slate-500 text-xs mb-1">المتاجر</div>
            <div class="text-2xl font-bold"><?php echo $stores_count; ?></div>
        </div>
        <div class="card p-6 border-b-4 border-orange-500">
            <div class="text-slate-500 text-xs mb-1">المنتجات</div>
            <div class="text-2xl font-bold"><?php echo $products_count; ?></div>
        </div>
        <div class="card p-6 border-b-4 border-yellow-500">
            <div class="text-slate-500 text-xs mb-1">القطع المستعملة</div>
            <div class="text-2xl font-bold"><?php echo $used_count; ?></div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <div class="card p-6">
            <div class="text-slate-500 text-xs mb-1">إجمالي الإيرادات</div>
            <div class="text-xl font-bold font-mono text-green-500"><?php echo format_price($total_revenue); ?></div>
        </div>
        <div class="card p-6">
            <div class="text-slate-500 text-xs mb-1">إجمالي الطلبات</div>
            <div class="text-xl font-bold"><?php echo $orders_count; ?></div>
        </div>
        <div class="card p-6">
            <div class="text-slate-500 text-xs mb-1">طلبات معلقة</div>
            <div class="text-xl font-bold text-orange-500"><?php echo $pending_orders; ?></div>
        </div>
        <div class="card p-6">
            <div class="text-slate-500 text-xs mb-1">التذاكر المفتوحة</div>
            <div class="text-xl font-bold"><?php echo $tickets_count; ?></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="card p-6">
            <h2 class="font-bold mb-4">إدارة سريعة</h2>
            <div class="grid grid-cols-2 gap-4">
                <a href="users.php" class="btn btn-secondary text-center text-sm">المستخدمين</a>
                <a href="stores.php" class="btn btn-secondary text-center text-sm">المتاجر</a>
                <a href="products.php" class="btn btn-secondary text-center text-sm">المنتجات</a>
                <a href="tickets.php" class="btn btn-secondary text-center text-sm">التذاكر</a>
            </div>
        </div>
        <div class="card p-6">
            <h2 class="font-bold mb-4">أحدث العمليات</h2>
            <div class="space-y-4 text-sm text-slate-500">
                <p>لا توجد عمليات أخيرة للعرض.</p>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
