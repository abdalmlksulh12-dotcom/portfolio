<?php
require_once 'config.php';

// يمكن إضافة استعلامات لاحقاً لجلب البيانات من قاعدة البيانات
// دالة لجلب المنشورات الأخيرة
function getLatestPosts($pdo, $category_name = null, $limit = 3) {
    if ($category_name) {
        $stmt = $pdo->prepare("SELECT p.*, c.name as cat_name FROM posts p JOIN categories c ON p.category_id = c.id WHERE c.name = ? ORDER BY p.published_at DESC LIMIT ?");
        $stmt->bindParam(1, $category_name);
        $stmt->bindValue(2, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
    } else {
        $stmt = $pdo->prepare("SELECT p.*, c.name as cat_name FROM posts p JOIN categories c ON p.category_id = c.id ORDER BY p.published_at DESC LIMIT ?");
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// جلب الأخبار
$latest_news = getLatestPosts($pdo, 'أخبار', 4);

// جلب الدراسات والأبحاث والمقالات
$stmtStudies = $pdo->prepare("SELECT p.*, c.name as cat_name FROM posts p JOIN categories c ON p.category_id = c.id WHERE c.name IN ('الدراسات', 'التقييمات', 'المقالات', 'مقالات') ORDER BY p.published_at DESC LIMIT 4");
$stmtStudies->execute();
$latest_studies = $stmtStudies->fetchAll(PDO::FETCH_ASSOC);

// جلب وحدات المركز والأبحاث من قاعدة البيانات لتحديث القائمة المنسدلة تلقائياً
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
    <title>مركز الدراسات والأبحاث</title>
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- ترويسة الشعار -->
    <header class="main-header">
        <div class="logo" style="display: flex; flex-direction: row; align-items: center; gap: 12px;">
            <?php if(!empty($site_settings['site_logo'])): ?>
                <img src="images/<?php echo htmlspecialchars($site_settings['site_logo']); ?>" alt="Logo" style="max-height: 90px;">
            <?php endif; ?>
            <div>
                <h1><?php echo htmlspecialchars($site_settings['site_name'] ?? 'مركز الدراسات'); ?></h1>
                <span><?php echo htmlspecialchars($site_settings['site_description'] ?? 'للأبحاث الاستراتيجية والتقييم'); ?></span>
            </div>
        </div>
        <div class="search-box" style="display: flex; flex-direction: column; align-items: center; gap: 10px;">
            <form action="" style="display: flex; align-items: center;">
                <input type="text" placeholder="ابحث في المركز..." style="padding: 10px; border: 1px solid #ccc; border-radius: 0 4px 4px 0; outline: none;">
                <button type="submit" style="padding: 10px 15px; background: var(--accent-color); border: none; color: white; border-radius: 4px 0 0 4px; cursor: pointer;"><i class="fas fa-search"></i></button>
            </form>
            <div class="header-social-links" style="display: flex; gap: 15px;">
                <a href="#" style="color: #1DA1F2; font-size: 1.3em; transition: transform 0.3s;"><i class="fab fa-twitter"></i></a>
                <a href="#" style="color: #1877F2; font-size: 1.3em; transition: transform 0.3s;"><i class="fab fa-facebook-f"></i></a>
                <a href="#" style="color: #25D366; font-size: 1.3em; transition: transform 0.3s;"><i class="fab fa-whatsapp"></i></a>
                <a href="#" style="color: #000000; font-size: 1.3em; transition: transform 0.3s;"><i class="fab fa-tiktok"></i></a>
            </div>
        </div>
    </header>

    <!-- شريط التنقل الرئيسي والقوائم المنسدلة -->
    <nav class="nav-container">
        <ul class="main-nav">
            <li><a href="index.php"><i class="fas fa-home"></i> الرئيسية</a></li>
            <li><a href="news.php">أخبار</a></li>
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

           
            <li>
                <a href="#">برامج ومشاريع <i class="fas fa-chevron-down" style="font-size: 0.8em;"></i></a>
                <ul class="dropdown-menu">
                    <?php if($project_units): ?>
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

    <!-- المنطقة البارزة (Hero) -->
    <section class="hero">
        <div class="hero-content">
            <h2><?php echo htmlspecialchars($site_settings['hero_title'] ?? 'رؤية ثاقبة وتحليل عميق للمستقبل'); ?></h2>
            <p><?php echo htmlspecialchars($site_settings['hero_subtitle'] ?? 'نعمل على تقديم أبحاث استراتيجية، ودراسات معمقة، وتقييمات دقيقة تسهم في تشكيل رؤى صناع القرار وفهم الأحداث المحيطة بناءً على أسس علمية وموثوقة.'); ?></p>
            <a href="#" class="btn-primary"><?php echo htmlspecialchars($site_settings['hero_button_text'] ?? 'احــداث الشرق الاوسط'); ?></a>
        </div>
    </section>

    <!-- الأقسام الرئيسية في الصفحة -->
    <section class="main-content">
        <div class="dual-section">
            
            <!-- قسم المقالات والدراسات (الجانب الأيمن/الأوسع) -->
            <div class="articles-section">
                <div class="section-title">
                    <h3>أحدث الدراسات والمقالات</h3>
                </div>
                
                <div class="grid-container">
                    <!-- بطاقة دراسة -->
                    <?php if(empty($latest_studies)): ?>
                    <div class="card">
                        <div class="card-img">
                            <span class="card-category">الدراسات</span>
                            <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=500&q=80" alt="دراسة">
                        </div>
                        <div class="card-content">
                            <h4>دراسة معمقة حول التأثير الاقتصادي</h4>
                            <p>هذه الدراسة تسلط الضوء على التأثيرات الاقتصادية طويلة المدى للأزمات الإقليمية، وتقدم توصيات استراتيجية.</p>
                            <a href="#" class="read-more">اقرأ المزيد <i class="fas fa-arrow-left" style="margin-right: 8px;"></i></a>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-img">
                            <span class="card-category">التقييمات</span>
                            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=500&q=80" alt="تقييم">
                        </div>
                        <div class="card-content">
                            <h4>تقييم الأداء المؤسسي لعام 2023</h4>
                            <p>تقرير شامل يقيم الأداء العام للقطاعات المختلفة ويستعرض الفرص والتحديات.</p>
                            <a href="#" class="read-more">اقرأ المزيد <i class="fas fa-arrow-left" style="margin-right: 8px;"></i></a>
                        </div>
                    </div>
                    <?php else: ?>
                        <?php foreach($latest_studies as $post): ?>
                            <div class="card">
                                <div class="card-img">
                                    <span class="card-category"><?php echo htmlspecialchars($post['cat_name']); ?></span>
                                    <img src="images/uploads/<?php echo htmlspecialchars($post['image']); ?>" alt="صورة" onerror="this.src='images/<?php echo htmlspecialchars($post['image']); ?>'; this.onerror=null; setTimeout(() => { if(this.naturalHeight === 0) this.src='https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=500&q=80'; }, 100);">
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
            </div>

            <!-- قسم الأخبار (الجانب الأيسر/الضيق) -->
            <div class="news-section">
                <div class="side-widget">
                    <h4>أحدث الأخبار</h4>
                    <ul class="news-list">
                        <?php if(empty($latest_news)): ?>
                        <li>
                            <a href="#">ندوة سياسية حول التطورات الراهنة تعقد في مقر المركز</a>
                            <span class="news-date"><i class="fas fa-calendar-alt"></i> 18 أبريل 2026</span>
                        </li>
                        <li>
                            <a href="#">الوحدة الإعلامية تطلق منصة رقمية لنشر الوعي</a>
                            <span class="news-date"><i class="fas fa-calendar-alt"></i> 15 أبريل 2026</span>
                        </li>
                        <li>
                            <a href="#">شراكة استراتيجية مع جامعات دولية لتعزيز الأبحاث</a>
                            <span class="news-date"><i class="fas fa-calendar-alt"></i> 10 أبريل 2026</span>
                        </li>
                        <li>
                            <a href="#">اختتام الدورة التدريبية للقادة الشباب في المجال السياسي</a>
                            <span class="news-date"><i class="fas fa-calendar-alt"></i> 05 أبريل 2026</span>
                        </li>
                        <?php else: ?>
                            <?php foreach($latest_news as $news): ?>
                                <li>
                                    <a href="post.php?id=<?php echo $news['id']; ?>"><?php echo htmlspecialchars($news['title']); ?></a>
                                    <span class="news-date"><i class="fas fa-calendar-alt"></i> <?php echo date('d M Y', strtotime($news['published_at'])); ?></span>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                    <div style="text-align: center; margin-top: 20px;">
                         <a href="news.php" class="btn-primary" style="padding: 8px 15px; font-size: 0.9rem;">المزيد من الأخبار</a>
                    </div>
                </div>
                
                <!-- ويدجت إضافي لوحدات المركز يمكن إظهاره كقائمة سريعة -->
                <div class="side-widget" style="margin-top: 30px;">
                    <h4>وحدات المركز</h4>
                    <ul class="news-list">
                        <?php if($center_units): ?>
                            <?php foreach($center_units as $unit): ?>
                                <li><a href="#"><i class="fas fa-landmark" style="color: var(--accent-color); margin-left:10px;"></i> <?php echo htmlspecialchars($unit['name']); ?></a></li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li><a href="#">لا توجد وحدات بعد</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            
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
                    <li><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($site_settings['contact_address'] ?? ''); ?></li>
                    <li><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($site_settings['contact_email'] ?? 'info@researchcenter.com'); ?></li>
                    <li><i class="fas fa-phone"></i> <span dir="ltr"><?php echo htmlspecialchars($site_settings['contact_phone'] ?? '+967 770 777 111'); ?></span></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_settings['footer_copyright'] ?? ' جميع الحقوق محفوظة'); ?> <?php echo htmlspecialchars($site_settings['site_name'] ?? ''); ?>.</p>
        </div>
    </footer>

</body>
</html>
