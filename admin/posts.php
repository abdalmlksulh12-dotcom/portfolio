<?php
include 'includes/header.php';

$message = '';

// معالجة الحذف
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // محاولة حذف الصورة المرتبطة
    $stmtImg = $pdo->prepare("SELECT image FROM posts WHERE id = ?");
    $stmtImg->execute([$id]);
    $img = $stmtImg->fetchColumn();
    if ($img && $img != 'default.jpg') {
        @unlink("../images/uploads/" . $img);
    }

    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = "<div style='color: green; margin-bottom:15px;'>تم حذف المنشور بنجاح.</div>";
    }
}

// جلب المشاركات
$stmt = $pdo->query("
    SELECT p.id, p.title, p.published_at, c.name as category_name 
    FROM posts p 
    JOIN categories c ON p.category_id = c.id 
    ORDER BY p.id DESC
");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<div style="display: flex; justify-content: space-between; align-items: center;" class="page-title">
    <h2>المنشورات والأبحاث</h2>
    <a href="add_post.php" class="btn btn-primary"><i class="fas fa-plus"></i> إضافة منشور جديد</a>
</div>

<?php echo $message; ?>

<table class="admin-table">
    <thead>
        <tr>
            <th>الرقم</th>
            <th>العنوان</th>
            <th>القسم</th>
            <th>تاريخ النشر</th>
            <th>إجراءات</th>
        </tr>
    </thead>
    <tbody>
        <?php if(count($posts) > 0): ?>
            <?php foreach($posts as $post): ?>
                <tr>
                    <td><?php echo $post['id']; ?></td>
                    <td><?php echo htmlspecialchars($post['title']); ?></td>
                    <td><?php echo htmlspecialchars($post['category_name']); ?></td>
                    <td><?php echo date('Y-m-d H:i', strtotime($post['published_at'])); ?></td>
                    <td>
                        <a href="posts.php?delete=<?php echo $post['id']; ?>" class="btn btn-danger" onclick="return confirm('تأكيد الحذف؟')">حذف</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" style="text-align:center;">لا يوجد أي منشورات حالياً</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>
