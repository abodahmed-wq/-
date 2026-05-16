<?php
// admin/settings.php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!is_admin()) {
    redirect('../login.php');
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // In a real app, these would be saved to a settings table in DB.
    // For this prototype, we simulate saving.
    $message = 'تم حفظ الإعدادات بنجاح (محاكاة).';
}

$page_title = 'إعدادات النظام';
include '../includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">إعدادات النظام</h1>

    <?php if ($message): ?>
        <div class="bg-green-500/10 border border-green-500 text-green-500 p-4 rounded-lg mb-6">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="max-w-2xl">
        <form method="POST" class="card p-6 space-y-6">
            <div>
                <label class="block text-sm font-bold mb-2">اسم الموقع</label>
                <input type="text" name="site_name" value="ســوك"
                    class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-bold mb-2">شعار الموقع (URL)</label>
                <input type="text" name="site_logo" value="/assets/img/logo.png"
                    class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold mb-2">اللون الأساسي</label>
                    <input type="color" name="primary_color" value="#3b82f6"
                        class="w-full h-12 bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-1 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-2">وضع التصميم</label>
                    <select name="theme" class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="dark">داكن (Dark Mode)</option>
                        <option value="light">فاتح (Light Mode)</option>
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t dark:border-slate-700 flex justify-between items-center">
                <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                <button type="button" class="text-red-500 text-sm hover:underline" onclick="return confirm('سيتم مسح جميع البيانات، هل أنت متأكد؟')">إعادة تعيين النظام</button>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
