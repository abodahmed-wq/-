<?php
// admin/users.php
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

    if ($action === 'block') {
        $stmt = $pdo->prepare("UPDATE users SET status = 'blocked' WHERE id = ? AND role != 'admin'");
        $stmt->execute([$id]);
        $message = 'تم حظر المستخدم بنجاح.';
    } elseif ($action === 'unblock') {
        $stmt = $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'تم إلغاء حظر المستخدم بنجاح.';
    } elseif ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
        $stmt->execute([$id]);
        $message = 'تم حذف المستخدم بنجاح.';
    }
}

// Fetch Users
$stmt = $pdo->query("SELECT u.*, s.name as store_name FROM users u LEFT JOIN stores s ON u.id = s.user_id ORDER BY created_at DESC");
$users = $stmt->fetchAll();

$page_title = 'إدارة المستخدمين';
include '../includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">إدارة المستخدمين</h1>
        <div class="text-sm text-slate-500">إجمالي المستخدمين: <?php echo count($users); ?></div>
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
                    <th class="p-4 border-b dark:border-slate-700">اسم المستخدم</th>
                    <th class="p-4 border-b dark:border-slate-700">نوع الحساب</th>
                    <th class="p-4 border-b dark:border-slate-700">اسم المتجر</th>
                    <th class="p-4 border-b dark:border-slate-700">تاريخ التسجيل</th>
                    <th class="p-4 border-b dark:border-slate-700">الحالة</th>
                    <th class="p-4 border-b dark:border-slate-700">الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                        <td class="p-4 border-b dark:border-slate-700 font-bold"><?php echo $user['username']; ?></td>
                        <td class="p-4 border-b dark:border-slate-700 text-sm">
                            <?php
                            $role_map = ['admin' => 'مطور', 'seller' => 'بائع', 'buyer' => 'مشتري'];
                            echo $role_map[$user['role']] ?? $user['role'];
                            ?>
                        </td>
                        <td class="p-4 border-b dark:border-slate-700 text-sm"><?php echo $user['store_name'] ?: '-'; ?></td>
                        <td class="p-4 border-b dark:border-slate-700 text-sm"><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                        <td class="p-4 border-b dark:border-slate-700">
                            <?php if ($user['status'] === 'active'): ?>
                                <span class="bg-green-500/10 text-green-500 px-2 py-1 rounded text-xs">نشط</span>
                            <?php else: ?>
                                <span class="bg-red-500/10 text-red-500 px-2 py-1 rounded text-xs">محظور</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-4 border-b dark:border-slate-700">
                            <div class="flex gap-2">
                                <?php if ($user['role'] !== 'admin'): ?>
                                    <?php if ($user['status'] === 'active'): ?>
                                        <a href="?action=block&id=<?php echo $user['id']; ?>" class="text-orange-500 hover:underline text-xs" onclick="return confirm('هل أنت متأكد من حظر هذا المستخدم؟')">حظر</a>
                                    <?php else: ?>
                                        <a href="?action=unblock&id=<?php echo $user['id']; ?>" class="text-blue-500 hover:underline text-xs">إلغاء الحظر</a>
                                    <?php endif; ?>
                                    <a href="?action=delete&id=<?php echo $user['id']; ?>" class="text-red-500 hover:underline text-xs" onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟ لا يمكن التراجع عن هذا الإجراء.')">حذف</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
