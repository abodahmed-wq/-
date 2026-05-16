<?php
// includes/header.php
require_once 'includes/db.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>ســوك</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#3b82f6',
                        dark: '#0f172a',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-100 min-h-screen flex flex-col">
    <!-- Navbar -->
    <nav class="bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="/index.php" class="text-2xl font-bold text-blue-600 dark:text-blue-500">ســوك</a>

                <div class="hidden md:flex items-center gap-6">
                    <a href="/index.php" class="hover:text-blue-500 transition">الرئيسية</a>
                    <a href="/search.php" class="hover:text-blue-500 transition">جميع المنتجات</a>
                    <a href="/used-market.php" class="hover:text-blue-500 transition">سوق المستعمل</a>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <?php if (is_logged_in()): ?>
                    <div class="flex items-center gap-4">
                        <?php if (is_admin()): ?>
                            <a href="/admin/index.php" class="text-sm bg-blue-600/10 text-blue-500 px-3 py-1 rounded-full font-bold">لوحة المطور</a>
                        <?php elseif (is_seller()): ?>
                            <a href="/seller/index.php" class="text-sm bg-green-600/10 text-green-500 px-3 py-1 rounded-full font-bold">لوحة البائع</a>
                        <?php endif; ?>

                        <?php
                        $cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
                        ?>
                        <a href="/cart.php" class="relative hover:text-blue-500 transition">
                            <i class="fa-solid fa-cart-shopping text-xl"></i>
                            <?php if ($cart_count > 0): ?>
                                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] w-4 h-4 flex items-center justify-center rounded-full"><?php echo $cart_count; ?></span>
                            <?php endif; ?>
                        </a>

                        <div class="relative group">
                            <button class="flex items-center gap-2 hover:text-blue-500 transition">
                                <i class="fa-solid fa-circle-user text-2xl"></i>
                                <span class="hidden sm:inline"><?php echo $_SESSION['username']; ?></span>
                            </button>
                            <div class="absolute left-0 mt-2 w-48 bg-white dark:bg-slate-800 rounded-lg shadow-xl border border-slate-200 dark:border-slate-700 hidden group-hover:block overflow-hidden">
                                <a href="/profile.php" class="block px-4 py-2 hover:bg-slate-100 dark:hover:bg-slate-700">الملف الشخصي</a>
                                <a href="/orders.php" class="block px-4 py-2 hover:bg-slate-100 dark:hover:bg-slate-700">طلباتي</a>
                                <a href="/logout.php" class="block px-4 py-2 text-red-500 hover:bg-slate-100 dark:hover:bg-slate-700">تسجيل الخروج</a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="/login.php" class="btn btn-secondary text-sm">تسجيل الدخول</a>
                    <a href="/register.php" class="btn btn-primary text-sm">إنشاء حساب</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="flex-grow">
