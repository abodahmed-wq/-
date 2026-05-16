<?php
// profile.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$user = get_user($pdo, $_SESSION['user_id']);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = 'تم تحديث البيانات بنجاح (محاكاة).';
}

$page_title = 'الملف الشخصي';
include 'includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mb-8">الملف الشخصي</h1>

        <?php if ($message): ?>
            <div class="bg-green-500/10 border border-green-500 text-green-500 p-4 rounded-lg mb-6">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="card p-8">
            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-bold mb-2 text-slate-500">اسم المستخدم</label>
                    <input type="text" value="<?php echo $user['username']; ?>" disabled
                        class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm opacity-50 cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-2 text-slate-500">نوع الحساب</label>
                    <input type="text" value="<?php echo $user['role']; ?>" disabled
                        class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm opacity-50 cursor-not-allowed uppercase">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-2">تغيير كلمة المرور</label>
                    <input type="password" name="new_password" placeholder="اتركها فارغة إذا كنت لا تريد التغيير"
                        class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
