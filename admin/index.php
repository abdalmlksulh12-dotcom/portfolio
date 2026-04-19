<?php
include 'includes/header.php';

// Get total posts
$stmtPost = $pdo->query("SELECT COUNT(*) as count FROM posts");
$postCount = $stmtPost->fetch()['count'];

// Get total categories
$stmtCat = $pdo->query("SELECT COUNT(*) as count FROM categories");
$catCount = $stmtCat->fetch()['count'];

$currentAdminStmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
$currentAdminStmt->execute([$_SESSION['admin_id'] ?? 0]);
$currentAdmin = $currentAdminStmt->fetch();
$is_super = ($currentAdmin && ($currentAdmin['is_super_admin'] == 1 || $currentAdmin['can_settings'] == 1));

$user_message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_admin']) && $is_super) {
    $new_username = trim($_POST['new_username']);
    $new_password = $_POST['new_password'];
    $can_publish = isset($_POST['can_publish']) ? 1 : 0;
    $can_edit = isset($_POST['can_edit']) ? 1 : 0;
    $can_delete = isset($_POST['can_delete']) ? 1 : 0;
    $can_settings = isset($_POST['can_settings']) ? 1 : 0;
    
    if (!empty($new_username) && !empty($new_password)) {
        $check = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
        $check->execute([$new_username]);
        if ($check->rowCount() > 0) {
            $user_message = "<div style='color: red; margin-bottom:15px; padding:10px; background:#ffe0e0; border:1px solid #e8b5b5; border-radius:4px;'>اسم المستخدم موجود بالفعل.</div>";
        } else {
            $hash = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO admins (username, password_hash, can_publish, can_edit, can_delete, can_settings) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$new_username, $hash, $can_publish, $can_edit, $can_delete, $can_settings]);
            $user_message = "<div style='color: green; margin-bottom:15px; padding:10px; background:#eaffea; border:1px solid #b5e8b5; border-radius:4px;'>تم إضافة المدير بنجاح!</div>";
        }
    } else {
        $user_message = "<div style='color: red; margin-bottom:15px; padding:10px; background:#ffe0e0; border:1px solid #e8b5b5; border-radius:4px;'>يرجى إدخال اسم المستخدم وكلمة المرور.</div>";
    }
}

if (isset($_GET['delete_admin']) && $is_super) {
    $del_id = (int)$_GET['delete_admin'];
    if ($del_id != $_SESSION['admin_id']) {
        $pdo->prepare("DELETE FROM admins WHERE id = ?")->execute([$del_id]);
        $user_message = "<div style='color: green; margin-bottom:15px; padding:10px; background:#eaffea; border:1px solid #b5e8b5; border-radius:4px;'>تم حذف المدير بنجاح!</div>";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_admin_submit']) && $is_super) {
    $edit_id = (int)$_POST['edit_id'];
    $edit_username = trim($_POST['edit_username']);
    $edit_password = $_POST['edit_password'];
    $can_publish = isset($_POST['can_publish']) ? 1 : 0;
    $can_edit = isset($_POST['can_edit']) ? 1 : 0;
    $can_delete = isset($_POST['can_delete']) ? 1 : 0;
    $can_settings = isset($_POST['can_settings']) ? 1 : 0;
    
    if (!empty($edit_username)) {
        $check = $pdo->prepare("SELECT id FROM admins WHERE username = ? AND id != ?");
        $check->execute([$edit_username, $edit_id]);
        if ($check->rowCount() > 0) {
            $user_message = "<div style='color: red; margin-bottom:15px; padding:10px; background:#ffe0e0; border:1px solid #e8b5b5; border-radius:4px;'>اسم المستخدم موجود بالفعل.</div>";
        } else {
            if (!empty($edit_password)) {
                $hash = password_hash($edit_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE admins SET username = ?, password_hash = ?, can_publish = ?, can_edit = ?, can_delete = ?, can_settings = ? WHERE id = ?");
                $stmt->execute([$edit_username, $hash, $can_publish, $can_edit, $can_delete, $can_settings, $edit_id]);
            } else {
                $stmt = $pdo->prepare("UPDATE admins SET username = ?, can_publish = ?, can_edit = ?, can_delete = ?, can_settings = ? WHERE id = ?");
                $stmt->execute([$edit_username, $can_publish, $can_edit, $can_delete, $can_settings, $edit_id]);
            }
            $user_message = "<div style='color: green; margin-bottom:15px; padding:10px; background:#eaffea; border:1px solid #b5e8b5; border-radius:4px;'>تم تعديل بيانات المدير بنجاح!</div>";
        }
    } else {
        $user_message = "<div style='color: red; margin-bottom:15px; padding:10px; background:#ffe0e0; border:1px solid #e8b5b5; border-radius:4px;'>يرجى إدخال اسم المستخدم.</div>";
    }
}

?>

<h2 class="page-title">نظرة عامة (الرئيسية)</h2>

<div class="dash-cards">
    <div class="dash-card">
        <div class="dash-card-info">
            <h3><?php echo $postCount; ?></h3>
            <p>إجمالي المنشورات والأبحاث</p>
        </div>
        <div class="dash-card-icon">
            <i class="fas fa-file-alt"></i>
        </div>
    </div>
    
    <div class="dash-card">
        <div class="dash-card-info">
            <h3><?php echo $catCount; ?></h3>
            <p>وحدات وأقسام المركز</p>
        </div>
        <div class="dash-card-icon">
            <i class="fas fa-sitemap"></i>
        </div>
    </div>
</div>

<?php
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_settings'])) {
    $site_name = trim($_POST['site_name']);
    $site_desc = trim($_POST['site_description']);
    
    // Update texts
    $fields = ['site_name', 'site_description', 'hero_title', 'hero_subtitle', 'hero_button_text', 'footer_about', 'contact_address', 'contact_email', 'contact_phone', 'footer_copyright'];
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            $val = trim($_POST[$field]);
            $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?")->execute([$val, $field]);
        }
    }
    
    // Update logo
    if (isset($_FILES['site_logo']) && $_FILES['site_logo']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
        $filename = $_FILES['site_logo']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_name = 'logo_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['site_logo']['tmp_name'], '../images/' . $new_name)) {
                $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'site_logo'")->execute([$new_name]);
            }
        }
    }
    
    // Refresh settings global
    $stmtSettings = $pdo->query("SELECT setting_key, setting_value FROM settings");
    while ($row = $stmtSettings->fetch(PDO::FETCH_ASSOC)) {
        $site_settings[$row['setting_key']] = $row['setting_value'];
    }
    
    $message = "<div style='color: green; margin-bottom:15px; padding:10px; background:#eaffea; border:1px solid #b5e8b5; border-radius:4px;'>تم تحديث إعدادات الموقع بنجاح!</div>";
}
?>

<?php if ($is_super): ?>
<div class="admin-form" style="margin-top: 30px;">
    <h3>إعدادات الموقع المظهرية والمحتوى</h3>
    <?php echo $message; ?>
    <form method="POST" action="index.php" enctype="multipart/form-data" style="margin-top: 20px;">
        
        <h4 style="margin-top: 20px; margin-bottom: 15px; color: var(--primary-color); border-bottom: 1px solid #ddd; padding-bottom: 5px;">الإعدادات الأساسية الشعار</h4>
        <div class="form-group">
            <label>اسم الموقع</label>
            <input type="text" name="site_name" class="form-control" value="<?php echo htmlspecialchars($site_settings['site_name'] ?? ''); ?>" required>
        </div>
        
        <div class="form-group">
            <label>وصف الموقع (النص المصاحب)</label>
            <input type="text" name="site_description" class="form-control" value="<?php echo htmlspecialchars($site_settings['site_description'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label>شعار الموقع (Logo)</label>
            <?php if(!empty($site_settings['site_logo'])): ?>
                <div style="margin-bottom: 10px;">
                    <img src="../images/<?php echo htmlspecialchars($site_settings['site_logo']); ?>" alt="Logo" style="max-height: 60px; background: #f0f0f0; padding: 5px; border-radius: 4px;">
                </div>
            <?php endif; ?>
            <input type="file" name="site_logo" class="form-control" accept="image/*">
            <small style="color: #666;">اتركه فارغاً إذا لم ترغب بتغيير الشعار الحالي. الصيغ: JPG, PNG, GIF, WEBP</small>
        </div>

        <h4 style="margin-top: 30px; margin-bottom: 15px; color: var(--primary-color); border-bottom: 1px solid #ddd; padding-bottom: 5px;">محتوى الصفحة الرئيسية (الترويسة الكبيرة)</h4>
        <div class="form-group">
            <label>العنوان الرئيسي</label>
            <input type="text" name="hero_title" class="form-control" value="<?php echo htmlspecialchars($site_settings['hero_title'] ?? 'رؤية ثاقبة وتحليل عميق للمستقبل'); ?>">
        </div>
        <div class="form-group">
            <label>النص الفرعي</label>
            <textarea name="hero_subtitle" class="form-control" rows="3"><?php echo htmlspecialchars($site_settings['hero_subtitle'] ?? 'نعمل على تقديم أبحاث استراتيجية، ودراسات معمقة، وتقييمات دقيقة تسهم في تشكيل رؤى صناع القرار وفهم الأحداث المحيطة بناءً على أسس علمية وموثوقة.'); ?></textarea>
        </div>
        <div class="form-group">
            <label>نص الزر</label>
            <input type="text" name="hero_button_text" class="form-control" value="<?php echo htmlspecialchars($site_settings['hero_button_text'] ?? 'احــداث الشرق الاوسط'); ?>">
        </div>

        <h4 style="margin-top: 30px; margin-bottom: 15px; color: var(--primary-color); border-bottom: 1px solid #ddd; padding-bottom: 5px;">إعدادات الفوتر (أسفل الصفحة) والتواصل</h4>
        <div class="form-group">
            <label>نص "عن المركز"</label>
            <textarea name="footer_about" class="form-control" rows="3"><?php echo htmlspecialchars($site_settings['footer_about'] ?? 'مركز الدراسات والأبحاث هو مؤسسة رائدة تهدف إلى تقديم رؤى وتقييمات استراتيجية دقيقة في مختلف المجالات...'); ?></textarea>
        </div>
        <div class="form-group">
            <label>العنوان الجغرافي</label>
            <input type="text" name="contact_address" class="form-control" value="<?php echo htmlspecialchars($site_settings['contact_address'] ?? 'شارع البحث العلمي، العاصمة'); ?>">
        </div>
        <div class="form-group">
            <label>البريد الإلكتروني</label>
            <input type="email" name="contact_email" class="form-control" value="<?php echo htmlspecialchars($site_settings['contact_email'] ?? 'info@researchcenter.com'); ?>">
        </div>
        <div class="form-group">
            <label>رقم الهاتف</label>
            <input type="text" name="contact_phone" class="form-control" value="<?php echo htmlspecialchars($site_settings['contact_phone'] ?? '+967 1 234 567'); ?>">
        </div>
        <div class="form-group">
            <label>نص حقوق النشر (Copyright)</label>
            <input type="text" name="footer_copyright" class="form-control" value="<?php echo htmlspecialchars($site_settings['footer_copyright'] ?? 'جميع الحقوق محفوظة'); ?>">
        </div>
        
        <button type="submit" name="update_settings" class="btn btn-primary" style="padding: 10px 25px; font-size: 1.1em;">حفظ التعديلات</button>
    </form>
</div>
<?php endif; ?>

<div class="admin-form" style="margin-top: 30px;">
    <h3>مرحباً بك في لوحة الإدارة</h3>
    <p style="margin-top: 15px; color: #64748b;">
        من خلال هذه اللوحة، يمكنك إدارة محتوى الموقع بشكل كامل. يمكنك إضافة أقسام جديدة، وتعديل الأقسام الحالية، بالإضافة إلى نشر المقالات، الأخبار، والدراسات. استخدم القائمة الجانبية للتنقل بين خيارات الإدارة.
    </p>
</div>

<?php if ($is_super): ?>
<div class="admin-form" style="margin-top: 30px;">
    <h3>إدارة المستخدمين والصلاحيات</h3>
    <?php echo $user_message; ?>
    
    <?php
    $admin_to_edit = null;
    if (isset($_GET['edit_admin'])) {
        $stmtEdit = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
        $stmtEdit->execute([(int)$_GET['edit_admin']]);
        $admin_to_edit = $stmtEdit->fetch(PDO::FETCH_ASSOC);
    }
    ?>
    
    <?php if ($admin_to_edit && !$admin_to_edit['is_super_admin']): ?>
    <div style="background: #fffbea; padding: 20px; border-radius: 8px; border: 1px solid #fde68a; margin-bottom: 20px;">
        <h4 style="margin-bottom: 15px; color: #b45309;">تعديل بيانات المدير: <?php echo htmlspecialchars($admin_to_edit['username']); ?></h4>
        <form method="POST" action="index.php">
            <input type="hidden" name="edit_id" value="<?php echo $admin_to_edit['id']; ?>">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label>اسم المستخدم</label>
                    <input type="text" name="edit_username" class="form-control" value="<?php echo htmlspecialchars($admin_to_edit['username']); ?>" required>
                </div>
                <div class="form-group">
                    <label>كلمة المرور الجديدة</label>
                    <input type="password" name="edit_password" class="form-control" placeholder="اتركه فارغاً إذا لم ترغب بتغييرها">
                </div>
            </div>
            
            <div class="form-group" style="margin-top: 15px;">
                <label style="margin-bottom: 10px; display: block;">الصلاحيات الممنوحة:</label>
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <label style="display: flex; align-items: center; gap: 5px; font-weight: normal;">
                        <input type="checkbox" name="can_publish" value="1" <?php echo $admin_to_edit['can_publish'] ? 'checked' : ''; ?>> إضافة / نشر
                    </label>
                    <label style="display: flex; align-items: center; gap: 5px; font-weight: normal;">
                        <input type="checkbox" name="can_edit" value="1" <?php echo $admin_to_edit['can_edit'] ? 'checked' : ''; ?>> تعديل
                    </label>
                    <label style="display: flex; align-items: center; gap: 5px; font-weight: normal;">
                        <input type="checkbox" name="can_delete" value="1" <?php echo $admin_to_edit['can_delete'] ? 'checked' : ''; ?>> حذف
                    </label>
                    <label style="display: flex; align-items: center; gap: 5px; font-weight: normal;">
                        <input type="checkbox" name="can_settings" value="1" <?php echo $admin_to_edit['can_settings'] ? 'checked' : ''; ?>> إعدادات الموقع وإدارة المستخدمين
                    </label>
                </div>
            </div>
            <button type="submit" name="edit_admin_submit" class="btn btn-primary" style="margin-top: 10px;">حفظ التعديلات</button>
            <a href="index.php" class="btn btn-secondary" style="margin-top: 10px; margin-right: 10px; padding: 10px 15px; text-decoration: none; display: inline-block; background: #64748b; color: white; border-radius: 4px;">إلغاء</a>
        </form>
    </div>
    <?php else: ?>
    <div style="background: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 20px;">
        <h4 style="margin-bottom: 15px; color: var(--primary-color);">إضافة مدير جديد</h4>
        <form method="POST" action="index.php">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label>اسم المستخدم</label>
                    <input type="text" name="new_username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>كلمة المرور</label>
                    <input type="password" name="new_password" class="form-control" required>
                </div>
            </div>
            
            <div class="form-group" style="margin-top: 15px;">
                <label style="margin-bottom: 10px; display: block;">الصلاحيات الممنوحة:</label>
                <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                    <label style="display: flex; align-items: center; gap: 5px; font-weight: normal;">
                        <input type="checkbox" name="can_publish" value="1" checked> إضافة / نشر
                    </label>
                    <label style="display: flex; align-items: center; gap: 5px; font-weight: normal;">
                        <input type="checkbox" name="can_edit" value="1" checked> تعديل
                    </label>
                    <label style="display: flex; align-items: center; gap: 5px; font-weight: normal;">
                        <input type="checkbox" name="can_delete" value="1"> حذف
                    </label>
                    <label style="display: flex; align-items: center; gap: 5px; font-weight: normal;">
                        <input type="checkbox" name="can_settings" value="1"> إعدادات الموقع وإدارة المستخدمين
                    </label>
                </div>
            </div>
            <button type="submit" name="add_admin" class="btn btn-primary" style="margin-top: 10px;">إضافة المستخدم</button>
        </form>
    </div>
    <?php endif; ?>

    <h4 style="margin-bottom: 15px; color: var(--primary-color);">المدراء الحاليون</h4>
    <table class="admin-table">
        <thead>
            <tr>
                <th>الرقم</th>
                <th>اسم المستخدم</th>
                <th>الصلاحيات</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmtAdmins = $pdo->query("SELECT * FROM admins ORDER BY id ASC");
            while ($admin = $stmtAdmins->fetch(PDO::FETCH_ASSOC)):
                $perms = [];
                if ($admin['is_super_admin']) $perms[] = '<span style="color:red; font-weight:bold;">مدير عام</span>';
                if ($admin['can_publish']) $perms[] = 'نشر';
                if ($admin['can_edit']) $perms[] = 'تعديل';
                if ($admin['can_delete']) $perms[] = 'حذف';
                if ($admin['can_settings']) $perms[] = 'إعدادات';
            ?>
            <tr>
                <td><?php echo $admin['id']; ?></td>
                <td><?php echo htmlspecialchars($admin['username']); ?></td>
                <td><?php echo implode(' - ', $perms); ?></td>
                <td>
                    <?php if ($admin['id'] != $_SESSION['admin_id'] && !$admin['is_super_admin']): ?>
                        <a href="index.php?edit_admin=<?php echo $admin['id']; ?>" class="btn btn-primary btn-sm" style="margin-left: 5px;">تعديل</a>
                        <a href="index.php?delete_admin=<?php echo $admin['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من حذف هذا المدير؟');">حذف</a>
                    <?php else: ?>
                        <span style="color:#999; font-size:0.9em;">لا يمكن الحذف أو التعديل</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php
include 'includes/footer.php';
?>
