<?php
// admin/tickets.php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!is_admin()) {
    redirect('../login.php');
}

$message = '';

// Handle Reply
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ticket_id'])) {
    $ticket_id = (int)$_POST['ticket_id'];
    $reply = clean($_POST['reply']);

    if (!empty($reply)) {
        $stmt = $pdo->prepare("INSERT INTO ticket_replies (ticket_id, user_id, message) VALUES (?, ?, ?)");
        $stmt->execute([$ticket_id, $_SESSION['user_id'], $reply]);

        $stmt = $pdo->prepare("UPDATE tickets SET status = 'replied' WHERE id = ?");
        $stmt->execute([$ticket_id]);

        $message = 'تم إرسال الرد بنجاح.';
    }
}

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM tickets WHERE id = ?");
    $stmt->execute([$id]);
    $message = 'تم حذف التذكرة بنجاح.';
}

// Fetch Tickets
$stmt = $pdo->query("SELECT t.*, u.username FROM tickets t JOIN users u ON t.user_id = u.id ORDER BY t.created_at DESC");
$tickets = $stmt->fetchAll();

$page_title = 'إدارة التذاكر';
include '../includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">إدارة التذاكر والدعم</h1>
        <div class="text-sm text-slate-500">إجمالي التذاكر: <?php echo count($tickets); ?></div>
    </div>

    <?php if ($message): ?>
        <div class="bg-green-500/10 border border-green-500 text-green-500 p-4 rounded-lg mb-6">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="space-y-6">
        <?php foreach ($tickets as $ticket): ?>
            <div class="card p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">تذكرة #<?php echo $ticket['id']; ?></span>
                        <h3 class="text-xl font-bold"><?php echo $ticket['subject'] ?: 'بدون عنوان'; ?></h3>
                        <div class="text-sm text-slate-500 mt-1">
                            بواسطة: <span class="font-bold text-slate-700 dark:text-slate-300"><?php echo $ticket['username']; ?></span> |
                            التاريخ: <?php echo date('Y-m-d H:i', strtotime($ticket['created_at'])); ?>
                        </div>
                    </div>
                    <div>
                        <?php if ($ticket['status'] === 'open'): ?>
                            <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-xs font-bold">مفتوحة</span>
                        <?php elseif ($ticket['status'] === 'replied'): ?>
                            <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-bold">تم الرد</span>
                        <?php else: ?>
                            <span class="bg-slate-500 text-white px-3 py-1 rounded-full text-xs font-bold">مغلقة</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="bg-slate-50 dark:bg-slate-700/30 p-4 rounded-lg mb-6 text-sm leading-relaxed">
                    <?php echo nl2br($ticket['message']); ?>
                </div>

                <!-- Replies -->
                <?php
                $stmt = $pdo->prepare("SELECT tr.*, u.username FROM ticket_replies tr JOIN users u ON tr.user_id = u.id WHERE tr.ticket_id = ? ORDER BY tr.created_at ASC");
                $stmt->execute([$ticket['id']]);
                $replies = $stmt->fetchAll();
                ?>

                <?php if ($replies): ?>
                    <div class="border-r-2 border-blue-500 mr-4 pr-4 space-y-4 mb-6">
                        <?php foreach ($replies as $reply): ?>
                            <div class="text-sm">
                                <div class="font-bold text-blue-500"><?php echo $reply['username']; ?>:</div>
                                <div class="text-slate-600 dark:text-slate-400"><?php echo nl2br($reply['message']); ?></div>
                                <div class="text-[10px] text-slate-500 mt-1"><?php echo date('Y-m-d H:i', strtotime($reply['created_at'])); ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="flex gap-2">
                    <input type="hidden" name="ticket_id" value="<?php echo $ticket['id']; ?>">
                    <textarea name="reply" placeholder="اكتب ردك هنا..." required
                        class="flex-grow bg-slate-100 dark:bg-slate-700 border-none rounded-lg p-2 text-sm focus:ring-1 focus:ring-blue-500 outline-none h-10"></textarea>
                    <button type="submit" class="btn btn-primary text-xs py-2">رد</button>
                    <a href="?action=delete&id=<?php echo $ticket['id']; ?>" class="btn btn-secondary text-xs py-2 text-red-500" onclick="return confirm('حذف التذكرة؟')">حذف</a>
                </form>
            </div>
        <?php endforeach; ?>

        <?php if (!$tickets): ?>
            <div class="text-center py-20 text-slate-500">لا توجد تذاكر حالياً.</div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
