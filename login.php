<?php
// login.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        if ($user['status'] === 'blocked') {
            $error = 'تم حظر حسابك. يرجى التواصل مع الإدارة.';
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Update last login
            $stmt = $pdo->prepare("UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE id = ?");
            $stmt->execute([$user['id']]);

            if ($user['role'] === 'admin') {
                redirect('admin/index.php');
            } elseif ($user['role'] === 'seller') {
                redirect('seller/index.php');
            } else {
                redirect('index.php');
            }
        }
    } else {
        $error = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - ســوك</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen">
    <div class="max-w-md w-full p-8 bg-slate-800 rounded-xl shadow-2xl">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-blue-500">ســوك</h1>
            <p class="text-slate-400 mt-2">مرحباً بك مجدداً في منصة ســوك</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-500/10 border border-red-500 text-red-500 p-3 rounded-md mb-6 text-sm text-center">
                <?php echo $error; ?>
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
            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition duration-200 shadow-lg">
                تسجيل الدخول
            </button>
        </form>

        <div class="mt-8 text-center text-slate-400 text-sm">
            ليس لديك حساب؟ <a href="register.php" class="text-blue-500 hover:underline">سجل الآن</a>
        </div>
    </div>
</body>
</html>
