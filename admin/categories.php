<?php
include 'includes/header.php';

$message = '';
// معالجة الإضافة
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    $parent_id = !empty($_POST['parent_id']) ? $_POST['parent_id'] : NULL;
    
    if (!empty($name)) {
        $stmt = $pdo->prepare("INSERT INTO categories (name, parent_id) VALUES (?, ?)");
        if ($stmt->execute([$name, $parent_id])) {
            $message = "<div style='color: green; margin-bottom:15px;'>تمت إضافة القسم بنجاح.</div>";
        } else {
            $message = "<div style='color: red; margin-bottom:15px;'>حدث خطأ أثناء الإضافة.</div>";
        }
    }
}

// معالجة الحذف
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = "<div style='color: green; margin-bottom:15px;'>تم حذف القسم.</div>";
    }
}

// جلب جميع الأقسام لعرضها
$stmtList = $pdo->query("
    SELECT c1.id, c1.name, c2.name as parent_name 
    FROM categories c1 
    LEFT JOIN categories c2 ON c1.parent_id = c2.id 
    ORDER BY c1.id DESC
");
$categories = $stmtList->fetchAll(PDO::FETCH_ASSOC);

// جلب الأقسام الرئيسية للاختيار منها في حقل Parent
$stmtParent = $pdo->query("SELECT id, name FROM categories WHERE parent_id IS NULL");
$parents = $stmtParent->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 class="page-title">إدارة الأقسام والوحدات</h2>

<?php echo $message; ?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px;">
    
    <!-- فورم الإضافة -->
    <div class="admin-form">
        <h3 style="margin-bottom: 20px;">إضافة قسم جديد</h3>
        <form method="POST" action="categories.php">
            <div class="form-group">
                <label>اسم القسم / الوحدة</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>القسم الأب (اختياري)</label>
                <select name="parent_id" class="form-control">
                    <option value="">بدون (قسم رئيسي)</option>
                    <?php foreach ($parents as $p): ?>
                        <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" name="add_category" class="btn btn-primary">إضافة القسم</button>
        </form>
    </div>

    <!-- جدول الأقسام -->
    <div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>الرقم</th>
                    <th>الاسم</th>
                    <th>القسم الرئيسي</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($categories) > 0): ?>
                    <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><?php echo $cat['id']; ?></td>
                        <td><?php echo htmlspecialchars($cat['name']); ?></td>
                        <td><?php echo $cat['parent_name'] ? htmlspecialchars($cat['parent_name']) : '<span style="color:red">-</span>'; ?></td>
                        <td>
                            <a href="categories.php?delete=<?php echo $cat['id']; ?>" class="btn btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center;">لا يوجد أقسام</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
