<?php
// 1. Start session to remember language choice
session_start();

// 2. Language switching logic
if (isset($_GET['lang'])) {
  $_SESSION['lang'] = $_GET['lang'];
}

// 3. Set default language to Arabic and include the language file
$lang_file = 'lang_ar.php';
if (isset($_SESSION['lang']) && $_SESSION['lang'] == 'en') {
  $lang_file = 'lang_en.php';
}
include($lang_file);

?>
<!DOCTYPE html>
<html lang="<?php echo $lang['html_lang']; ?>" dir="<?php echo $lang['html_dir']; ?>">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $lang['page_title']; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link
    href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Tajawal:wght@400;500;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="css/styles.css">
  <style>
    /* Optional: better alignment for flags in the navbar */
    .lang-switcher a {
      display: inline-block;
      vertical-align: middle;
    }

    .lang-switcher img {
      width: 25px;
      height: auto;
    }
  </style>
</head>

<body>
  <header>
    <nav class="navbar navbar-expand-lg navbar-light bg-transparent shadow-sm fixed-top custom-navbar">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
          <span class="fw-bold"><?php echo $lang['navbar_brand']; ?></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
          aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
          <ul class="navbar-nav align-items-center">
            <li class="nav-item"><a class="nav-link" href="index.php"><?php echo $lang['nav_home']; ?></a></li>
            <li class="nav-item"><a class="nav-link" href="events.php"><?php echo $lang['nav_events']; ?></a></li>
            <li class="nav-item"><a class="nav-link" href="about.php"><?php echo $lang['nav_about']; ?></a></li>
            <li class="nav-item"><a class="nav-link" href="contact.php"><?php echo $lang['nav_contact']; ?></a></li>
            <li class="nav-item lang-switcher d-flex ms-3">
              <a href="index.php?lang=ar" class="nav-link p-1 mx-1"><img src="https://flagcdn.com/w40/sy.png"
                  alt="العربية"></a>
              <a href="index.php?lang=en" class="nav-link p-1 mx-1"><img src="https://flagcdn.com/w40/us.png"
                  alt="English"></a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

  </header>

    <main class="container my-5">
<section class="aboutsection text-white py-5 position-relative">
  <div class="overlay"></div>
  <div class="container position-relative">
    <h1 class="text-center text-warning fw-bold mb-5">من نحن؟</h1>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="bg-dark bg-opacity-75 p-4 rounded-4 shadow-lg">
          <h2 class="text-warning mb-3"> رؤيتنا</h2>
          <p class="fs-5 lh-lg">أن نكون الوجهة الأولى لكل من يبحث عن الفعاليات والأنشطة في مدينته. نطمح إلى إحياء المشهد الثقافي والاجتماعي من خلال تقديم محتوى دقيق ومحدث يغطي كل حدث يستحق الحضور.</p>

          <h2 class="text-warning mt-4 mb-3"> رسالتنا</h2>
          <p class="fs-5 lh-lg">نهدف إلى تسهيل اكتشاف الفعاليات، دعم المنظمين في الوصول إلى جمهورهم، وتمكين أفراد المجتمع من الانخراط في تجارب تثري حياتهم وتفتح أمامهم آفاقًا جديدة.    </p>
        </div>
      </div>
    </div>
  </div>
</section>



<section class="mb-5 mt-5">
  <div class="container">
    <h2 class="text-center text-warning fw-bold mb-5">ماذا يقول المستخدمون؟</h2>
    <div class="d-flex flex-wrap justify-content-center gap-4">
      
      <div class="card user-review flex-fill shadow-sm border-0" style="max-width: 320px;">
        <div class="card-body">
          <div class="d-flex align-items-center mb-3">
            <img src="img/user.webp" class="rounded-circle me-3" width="80" height="50" alt="مستخدم">
            <div>
              <h6 class="mb-0">ليلى الحسن</h6>
              <small class="text-muted">زائرة دائمة</small>
            </div>
          </div>
          <p class="mb-3">منصة زوايا ساعدتني أكتشف فعاليات لم أكن أعرف عنها من قبل. تجربة رائعة وسهلة الاستخدام!</p>
          <div class="text-warning">★★★★★</div>
        </div>
      </div>

      <div class="card user-review flex-fill shadow-sm border-0" style="max-width: 320px;">
        <div class="card-body">
          <div class="d-flex align-items-center mb-3">
            <img src="img/user.webp" class="rounded-circle me-3" width="80" height="50" alt="مستخدم">
            <div>
              <h6 class="mb-0">سامي الجندي</h6>
              <small class="text-muted">منظم فعاليات</small>
            </div>
          </div>
          <p class="mb-3">أستخدم زوايا للترويج لفعالياتي، وساعدني كثيرًا في الوصول لجمهور جديد. دعم ممتاز!</p>
          <div class="text-warning">★★★★☆</div>
        </div>
      </div>

      <div class="card user-review flex-fill shadow-sm border-0" style="max-width: 320px;">
        <div class="card-body">
          <div class="d-flex align-items-center mb-3">
            <img src="img/user.webp" class="rounded-circle me-3" width="80" height="50" alt="مستخدم">
            <div>
              <h6 class="mb-0">رنا يوسف</h6>
              <small class="text-muted">طالبة جامعية</small>
            </div>
          </div>
          <p class="mb-3">أحببت طريقة عرض الفعاليات، والفلترة حسب الاهتمامات. الموقع أنيق وسهل التصفح.</p>
          <div class="text-warning">★★★★★</div>
        </div>
      </div>

    </div>
  </div>
</section>

    </main>

  <footer class="text-white py-4 mt-5">
    <div class="container">
      <div class="row">
        <div class="col-md-3">
          <h3><?php echo $lang['navbar_brand']; ?></h3>
          <p><?php echo $lang['footer_platform_desc']; ?></p>
        </div>
        <div class="col-md-3">
          <h5><?php echo $lang['footer_pages']; ?></h5>
          <ul class="list-unstyled">
            <li><a href="index.php" class="text-white"><?php echo $lang['nav_home']; ?></a></li>
            <li><a href="events.php" class="text-white"><?php echo $lang['nav_events']; ?></a></li>
            <li><a href="about.php" class="text-white"><?php echo $lang['nav_about']; ?></a></li>
            <li><a href="contact.php" class="text-white"><?php echo $lang['nav_contact']; ?></a></li>
          </ul>
        </div>
        <div class="col-md-3">
          <h5><?php echo $lang['footer_contact_us']; ?></h5>
          <p><?php echo $lang['footer_email']; ?></p>
          <p><?php echo $lang['footer_phone']; ?></p>

        </div>
        <div class="col-md-3">
          <h5><?php echo $lang['footer_social']; ?></h5>
          <div class="social-links">
            <a href="#" class="social-icon facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="social-icon youtube"><i class="fab fa-youtube"></i></a>
            <a href="#" class="social-icon instagram"><i class="fab fa-instagram"></i></a>
          </div>

        </div>
      </div>
      <hr>
      <div class="text-center">
        <p class="mb-0"><?php echo $lang['footer_copyright']; ?></p>

      </div>
    </div>
  </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="js/main.js"></script>
</body>

</html>