<?php
include 'includes/header.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_post'])) {
    $title = trim($_POST['title']);
    $category_id = (int)$_POST['category_id'];
    $content = trim($_POST['content']);
    $image = 'default.jpg';
    
    // معالجة رفع الصورة إذا وجدت
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_name = uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], '../images/uploads/' . $new_name)) {
                $image = $new_name;
            }
        }
    }
    
    if (!empty($title) && !empty($content)) {
        $stmt = $pdo->prepare("INSERT INTO posts (category_id, title, content, image) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$category_id, $title, $content, $image])) {
            $message = "<div style='color: green; margin-bottom:15px;'>تمت إضافة المنشور بنجاح!</div>";
        } else {
            $message = "<div style='color: red; margin-bottom:15px;'>حدث خطأ، يرجى المحاولة مرة أخرى.</div>";
        }
    } else {
        $message = "<div style='color: red; margin-bottom:15px;'>الرجاء إدخال العنوان والمحتوى.</div>";
    }
}

// جلب الأقسام للاختيار منها
$stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<h2 class="page-title">إضافة منشور / بحث جديد</h2>

<?php echo $message; ?>

<div class="admin-form" style="max-width: 800px;">
    <form method="POST" action="add_post.php" enctype="multipart/form-data">
        
        <div class="form-group">
            <label>عنوان المنشور</label>
            <input type="text" name="title" class="form-control" placeholder="أدخل العنوان هنا..." required>
        </div>
        
        <div class="form-group">
            <label>القسم / الوحدة</label>
            <select name="category_id" class="form-control" required>
                <option value="">اختر القسم...</option>
                <?php foreach($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>صورة الغلاف (اختياري)</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            <small style="color: #666;">الصيغ المسموحة: JPG, PNG, GIF, WEBP</small>
        </div>
        
        <div class="form-group">
            <label>محتوى المنشور (المقالة أو البحث)</label>
            <textarea name="content" class="form-control" placeholder="محتوى المنشور يكتب هنا..." required></textarea>
        </div>
        
        <button type="submit" name="add_post" class="btn btn-primary" style="padding: 10px 25px; font-size: 1.1em;">نشر</button>
        <a href="posts.php" class="btn btn-danger" style="margin-right: 15px;">عودة للإلغاء</a>
        
    </form>
</div>

<?php include 'includes/footer.php'; ?>
