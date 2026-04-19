<?php
require_once 'config.php';

$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($post_id) {
    $stmt = $pdo->prepare("SELECT p.*, c.name as cat_name FROM posts p JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
    $stmt->execute([$post_id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$post_id || empty($post)) {
    die("المنشور غير موجود. <a href='index.php'>العودة للرئيسية</a>");
}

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
    <title><?php echo htmlspecialchars($post['title']); ?> - مركز الدراسات والأبحاث</title>
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <style>
        .post-page { padding: 40px 20px; max-width: 900px; margin: 0 auto; min-height: 50vh; background: #fff; margin-top:30px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-radius:8px;}
        .post-title { font-size: 2rem; color: var(--primary-color); margin-bottom: 15px; }
        .post-meta { color: #777; margin-bottom: 25px; border-bottom: 1px solid #eee; padding-bottom: 15px; }
        .post-meta span { margin-left: 15px; }
        .post-image { width: 100%; height: auto; max-height: 500px; object-fit: cover; border-radius: 8px; margin-bottom: 30px; }
        .post-content { line-height: 1.8; font-size: 1.1rem; color: #333; }
        .post-content p { margin-bottom: 15px; }
    </style>
</head>
<body style="background: #f8f9fa;">

    <!-- الترويسة و التنقل من الصفحة الرئيسية -->
    <header class="main-header" style="background:#fff;">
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
                    <?php if(isset($center_units) && $center_units): ?>
                        <?php foreach($center_units as $unit): ?>
                            <li><a href="category.php?id=<?php echo $unit['id']; ?>"><?php echo htmlspecialchars($unit['name']); ?></a></li>
                        <?php endforeach; ?>
                    <?php elseif(isset($center_units)): ?>
                        <li><a href="#">قريباً</a></li>
                    <?php endif; ?>
                </ul>
            </li>

            <li>
                <a href="#">أوراق بحثية <i class="fas fa-chevron-down" style="font-size: 0.8em;"></i></a>
                <ul class="dropdown-menu">
                    <?php if(isset($research_units) && $research_units): ?>
                        <?php foreach($research_units as $unit): ?>
                            <li><a href="category.php?id=<?php echo $unit['id']; ?>"><?php echo htmlspecialchars($unit['name']); ?></a></li>
                        <?php endforeach; ?>
                    <?php elseif(isset($research_units)): ?>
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

    <!-- محتوى المنشور -->
    <section class="post-page">
        <h1 class="post-title"><?php echo htmlspecialchars($post['title']); ?></h1>
        <div class="post-meta">
            <span><i class="fas fa-folder"></i> <?php echo htmlspecialchars($post['cat_name']); ?></span>
            <span><i class="fas fa-calendar-alt"></i> <?php echo date('d M Y', strtotime($post['published_at'])); ?></span>
            <span><i class="fas fa-user-edit"></i> <?php echo htmlspecialchars($post['author']); ?></span>
        </div>
        
        <img src="images/uploads/<?php echo htmlspecialchars($post['image']); ?>" alt="صورة المقال" class="post-image" onerror="this.src='images/<?php echo htmlspecialchars($post['image']); ?>'; this.onerror=null; setTimeout(() => { if(this.naturalHeight === 0) this.src='https://images.unsplash.com/photo-1495020689067-958852a7765e?auto=format&fit=crop&w=800&q=80'; }, 100);">
        
        <div class="post-content">
            <?php echo nl2br(htmlspecialchars($post['content'])); ?>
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
