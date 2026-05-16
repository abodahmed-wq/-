<?php
// includes/footer.php
?>
    </main>

    <footer class="bg-white dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700 py-12 mt-20">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-1">
                    <h2 class="text-2xl font-bold text-blue-600 dark:text-blue-500 mb-4">ســوك</h2>
                    <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">
                        أكبر منصة عراقية متخصصة بالقطع الإلكترونية والتقنية. نربط البائعين بالمشترين في بيئة آمنة وسهلة.
                    </p>
                </div>

                <div>
                    <h3 class="font-bold mb-4">روابط سريعة</h3>
                    <ul class="space-y-2 text-sm text-slate-500 dark:text-slate-400">
                        <li><a href="/index.php" class="hover:text-blue-500">الرئيسية</a></li>
                        <li><a href="/search.php" class="hover:text-blue-500">جميع المنتجات</a></li>
                        <li><a href="/used-market.php" class="hover:text-blue-500">سوق المستعمل</a></li>
                        <li><a href="/categories.php" class="hover:text-blue-500">الأقسام</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-bold mb-4">الدعم والمساعدة</h3>
                    <ul class="space-y-2 text-sm text-slate-500 dark:text-slate-400">
                        <li><a href="/tickets.php" class="hover:text-blue-500">تذاكر الدعم</a></li>
                        <li><a href="/terms.php" class="hover:text-blue-500">الشروط والأحكام</a></li>
                        <li><a href="/privacy.php" class="hover:text-blue-500">سياسة الخصوصية</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-bold mb-4">تابعنا</h3>
                    <div class="flex gap-4">
                        <a href="#" class="text-slate-400 hover:text-blue-500 text-xl"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#" class="text-slate-400 hover:text-pink-500 text-xl"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="text-slate-400 hover:text-blue-400 text-xl"><i class="fa-brands fa-twitter"></i></a>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-200 dark:border-slate-700 mt-12 pt-8 text-center text-slate-500 text-sm">
                &copy; <?php echo date('Y'); ?> ســوك. جميع الحقوق محفوظة.
            </div>
        </div>
    </footer>
    <script src="/assets/js/main.js"></script>
</body>
</html>
