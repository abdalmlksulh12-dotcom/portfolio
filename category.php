<?php
require_once 'config.php';

$category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$category_id) {
    die("القسم غير موجود. <a href='index.php'>العودة للرئيسية</a>");
}

// جلب معلومات القسم الحالي
$stmtCat = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
$stmtCat->execute([$category_id]);
$current_category = $stmtCat->fetch(PDO::FETCH_ASSOC);

if (!$current_category) {
    die("القسم غير موجود. <a href='index.php'>العودة للرئيسية</a>");
}

// جلب المنشورات الخاصة بهذا القسم
$stmtPosts = $pdo->prepare("SELECT p.*, c.name as cat_name FROM posts p JOIN categories c ON p.category_id = c.id WHERE c.id = ? ORDER BY p.published_at DESC");
$stmtPosts->execute([$category_id]);
$posts = $stmtPosts->fetchAll(PDO::FETCH_ASSOC);

// جلب الأقسام للقوائم المنسدلة
$stmtUnits = $pdo->prepare("SELECT id, name FROM categories WHERE parent_id = 1");
$stmtUnits->execute();
$center_units = $stmtUnits->fetchAll(PDO::FETCH_ASSOC);

$stmtResearch = $pdo->prepare("SELECT id, name FROM categories WHERE parent_id = 7");
$stmtResearch->execute();
$research_units = $stmtResearch->fetchAll(PDO::FETCH_ASSOC);

$stmtProjects = $pdo->prepare("SELECT id, name FROM categories WHERE parent_id = 12");
$stmtProjects->execute();
$project_units = $stmtProjects->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($current_category['name']); ?> - مركز الدراسات والأبحاث</title>
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <style>
        .category-page { padding: 40px 20px; max-width: 1200px; margin: 0 auto; min-height: 50vh; }
        .page-title { margin-bottom: 30px; border-bottom: 2px solid var(--accent-color); padding-bottom: 10px; color: var(--primary-color); }
        .category-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
    </style>
</head>
<body>

    <!-- الترويسة و التنقل من الصفحة الرئيسية -->
    <header class="main-header">
        <div class="logo" style="display: flex; flex-direction: row; align-items: center; gap: 15px;">
            <?php if(!empty($site_settings['site_logo'])): ?>
                <img src="images/<?php echo htmlspecialchars($site_settings['site_logo']); ?>" alt="Logo" style="max-height: 70px;">
            <?php endif; ?>
            <div>
                <h1><?php echo htmlspecialchars($site_settings['site_name'] ?? 'مركز الدراسات'); ?></h1>
                <span><?php echo htmlspecialchars($site_settings['site_description'] ?? 'للأبحاث الاستراتيجية والتقييم'); ?></span>
            </div>
        </div>
    </header>

    <nav class="nav-container">
        <ul class="main-nav">
            <li><a href="index.php"><i class="fas fa-home"></i> الرئيسية</a></li>
            
            <li>
                <a href="#">وحدات المركز <i class="fas fa-chevron-down" style="font-size: 0.8em;"></i></a>
                <ul class="dropdown-menu">
                    <?php if($center_units): ?>
                        <?php foreach($center_units as $unit): ?>
                            <li><a href="category.php?id=<?php echo $unit['id']; ?>"><?php echo htmlspecialchars($unit['name']); ?></a></li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li><a href="#">قريباً</a></li>
                    <?php endif; ?>
                </ul>
            </li>

            <li>
                <a href="#">أوراق بحثية <i class="fas fa-chevron-down" style="font-size: 0.8em;"></i></a>
                <ul class="dropdown-menu">
                    <?php if($research_units): ?>
                        <?php foreach($research_units as $unit): ?>
                            <li><a href="category.php?id=<?php echo $unit['id']; ?>"><?php echo htmlspecialchars($unit['name']); ?></a></li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li><a href="#">قريباً</a></li>
                    <?php endif; ?>
                </ul>
            </li>

            <li><a href="news.php">أخبار</a></li>
            
            <li>
                <a href="#">برامج ومشاريع <i class="fas fa-chevron-down" style="font-size: 0.8em;"></i></a>
                <ul class="dropdown-menu">
                    <?php if(isset($project_units) && $project_units): ?>
                        <?php foreach($project_units as $unit): ?>
                            <li><a href="category.php?id=<?php echo $unit['id']; ?>"><?php echo htmlspecialchars($unit['name']); ?></a></li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li><a href="#">قريباً</a></li>
                    <?php endif; ?>
                </ul>
            </li>
            <li><a href="#">مركز تدريب</a></li>
            <li><a href="#about-us">معلومات عنا</a></li>
        </ul>
    </nav>

    <!-- محتوى صفحة القسم -->
    <section class="category-page">
        <h2 class="page-title">قسم: <?php echo htmlspecialchars($current_category['name']); ?></h2>
        
        <div class="category-grid">
            <?php if(empty($posts)): ?>
                <p>لا توجد منشورات في هذا القسم حالياً.</p>
            <?php else: ?>
                <?php foreach($posts as $post): ?>
                    <div class="card">
                        <div class="card-img">
                            <span class="card-category"><?php echo htmlspecialchars($post['cat_name']); ?></span>
                            <img src="images/uploads/<?php echo htmlspecialchars($post['image']); ?>" alt="صورة المنشور" onerror="this.src='images/<?php echo htmlspecialchars($post['image']); ?>'; this.onerror=null; setTimeout(() => { if(this.naturalHeight === 0) this.src='https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=500&q=80'; }, 100);">
                        </div>
                        <div class="card-content">
                            <h4><?php echo htmlspecialchars($post['title']); ?></h4>
                            <p><?php echo htmlspecialchars(mb_substr($post['content'], 0, 100)) . '...'; ?></p>
                            <a href="post.php?id=<?php echo $post['id']; ?>" class="read-more">اقرأ المزيد <i class="fas fa-arrow-left" style="margin-right: 8px;"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer id="about-us">
        <div class="footer-top">
            <div class="footer-col">
                <h4>عن المركز</h4>
                <p><?php echo htmlspecialchars($site_settings['footer_about'] ?? 'مركز الدراسات والأبحاث هو مؤسسة رائدة تهدف إلى تقديم رؤى وتقييمات استراتيجية دقيقة في مختلف المجالات السياسية والأمنية والمجتمعية لخدمة صناع القرار والمجتمع.'); ?></p>
            </div>
            <div class="footer-col">
                <h4>روابط سريعة</h4>
                <ul>
                    <li><a href="#">من نحن</a></li>
                    <li><a href="#">أوراق بحثية</a></li>
                    <li><a href="#">وحدات المركز</a></li>
                    <li><a href="#">مركز التدريب</a></li>
                    <li><a href="#">اتصل بنا</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>تواصل معنا</h4>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($site_settings['contact_address'] ?? 'شارع البحث العلمي، العاصمة'); ?></li>
                    <li><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($site_settings['contact_email'] ?? 'info@researchcenter.com'); ?></li>
                    <li><i class="fas fa-phone"></i> <span dir="ltr"><?php echo htmlspecialchars($site_settings['contact_phone'] ?? '+967 1 234 567'); ?></span></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_settings['footer_copyright'] ?? 'جميع الحقوق محفوظة'); ?> ل<?php echo htmlspecialchars($site_settings['site_name'] ?? 'مركز الدراسات والأبحاث'); ?>.</p>
        </div>
    </footer>

</body>
</html>
