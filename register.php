<?php
// register.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = clean($_POST['role']);

    if (empty($username) || empty($password) || empty($role)) {
        $error = 'يرجى ملء جميع الحقول.';
    } elseif (!in_array($role, ['buyer', 'seller'])) {
        $error = 'نوع الحساب غير صالح.';
    } else {
        // Check if username exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'اسم المستخدم موجود بالفعل.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            if ($stmt->execute([$username, $password, $role])) {
                $user_id = $pdo->lastInsertId();

                if ($role === 'seller') {
                    // Create a basic store for the seller
                    $store_name = $username . " Store";
                    $stmt = $pdo->prepare("INSERT INTO stores (user_id, name) VALUES (?, ?)");
                    $stmt->execute([$user_id, $store_name]);
                }

                $success = 'تم إنشاء الحساب بنجاح! يمكنك الآن تسجيل الدخول.';
            } else {
                $error = 'حدث خطأ أثناء إنشاء الحساب.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب - ســوك</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen">
    <div class="max-w-md w-full p-8 bg-slate-800 rounded-xl shadow-2xl">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-blue-500">ســوك</h1>
            <p class="text-slate-400 mt-2">انضم إلى أكبر منصة تقنية في العراق</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500 text-red-500 p-3 rounded-md mb-6 text-sm text-center">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="bg-green-500/10 border border-green-500 text-green-500 p-3 rounded-md mb-6 text-sm text-center">
                <?php echo $success; ?>
                <div class="mt-2">
                    <a href="login.php" class="font-bold underline">انتقل لصفحة تسجيل الدخول</a>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-6">
            <div>
                <label class="block text-slate-300 mb-2 mr-1">اسم المستخدم</label>
                <input type="text" name="username" required
                    class="w-full bg-slate-700 border-none rounded-lg p-3 text-white focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-slate-300 mb-2 mr-1">كلمة المرور</label>
                <input type="password" name="password" required
                    class="w-full bg-slate-700 border-none rounded-lg p-3 text-white focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-slate-300 mb-2 mr-1">نوع الحساب</label>
                <select name="role" required
                    class="w-full bg-slate-700 border-none rounded-lg p-3 text-white focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="buyer">مشتري (للتصفح والشراء)</option>
                    <option value="seller">بائع (لفتح متجر وبيع المنتجات)</option>
                </select>
            </div>
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition duration-200 shadow-lg">
                إنشاء الحساب
            </button>
        </form>

        <div class="mt-8 text-center text-slate-400 text-sm">
            لديك حساب بالفعل؟ <a href="login.php" class="text-blue-500 hover:underline">سجل دخولك</a>
        </div>
    </div>
</body>
</html>
