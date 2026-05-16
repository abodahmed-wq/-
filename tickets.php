<?php
// tickets.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$message = '';

// Handle New Ticket
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_ticket'])) {
    $subject = clean($_POST['subject']);
    $content = clean($_POST['message']);

    $stmt = $pdo->prepare("INSERT INTO tickets (user_id, subject, message) VALUES (?, ?, ?)");
    if ($stmt->execute([$user_id, $subject, $content])) {
        $message = 'تم فتح التذكرة بنجاح. سنرد عليك في أقرب وقت.';
    }
}

// Fetch User Tickets
$stmt = $pdo->prepare("SELECT * FROM tickets WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$tickets = $stmt->fetchAll();

$page_title = 'تذاكر الدعم';
include 'includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">تذاكر الدعم</h1>
        <button onclick="document.getElementById('ticketForm').classList.toggle('hidden')" class="btn btn-primary">
            فتح تذكرة جديدة
        </button>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-500/10 border border-green-500 text-green-500 p-4 rounded-lg mb-8">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div id="ticketForm" class="card p-6 mb-12 hidden">
        <h2 class="text-xl font-bold mb-6">فتح تذكرة جديدة</h2>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="new_ticket" value="1">
            <div>
                <label class="block text-sm font-medium mb-1">العنوان</label>
                <input type="text" name="subject" required
                    class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">الرسالة</label>
                <textarea name="message" rows="5" required
                    class="w-full bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">إرسال التذكرة</button>
        </form>
    </div>

    <div class="space-y-6">
        <?php foreach ($tickets as $ticket): ?>
            <div class="card p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-lg"><?php echo $ticket['subject']; ?></h3>
                    <?php if ($ticket['status'] === 'open'): ?>
                        <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-[10px] font-bold">مفتوحة</span>
                    <?php elseif ($ticket['status'] === 'replied'): ?>
                        <span class="bg-green-500 text-white px-3 py-1 rounded-full text-[10px] font-bold">تم الرد</span>
                    <?php else: ?>
                        <span class="bg-slate-500 text-white px-3 py-1 rounded-full text-[10px] font-bold">مغلقة</span>
                    <?php endif; ?>
                </div>
                <p class="text-sm text-slate-500 mb-4"><?php echo nl2br($ticket['message']); ?></p>
                <div class="text-[10px] text-slate-400"><?php echo date('Y-m-d H:i', strtotime($ticket['created_at'])); ?></div>
            </div>
        <?php endforeach; ?>

        <?php if (!$tickets): ?>
            <div class="text-center py-20 text-slate-500 bg-slate-50 dark:bg-slate-800/50 rounded-2xl">
                لا توجد تذاكر دعم لديك.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
