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


    <section class="contact-section py-5">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">تواصل معنا</h2>
    <div class="row gy-4">
      
      <div class="col-lg-5">
        <div class="bg-light p-4 rounded-3 shadow-sm h-100">
          <h5 class="mb-3"> العنوان</h5>
          <p>سوريا-دمشق-المزة</p>

          <h5 class="mt-4 mb-3"> الهاتف</h5>
          <p>0945370973</p>

          <h5 class="mt-4 mb-3"> البريد الإلكتروني</h5>
          <p>info@zawaya.com</p>

          <h5 class="mt-4 mb-3"> وسائل التواصل</h5>
          <div class="d-flex gap-3 social-icons">
            <a href="#" class="facebook"><i class="fab fa-facebook fa-lg"></i></a>
            <a href="#" class="instagram"><i class="fab fa-instagram fa-lg"></i></a>
            <a href="#" class="youtube"><i class="fab fa-youtube fa-lg"></i></a>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <form class="bg-white p-4 rounded-3 shadow-sm">
          <div class="mb-3">
            <label for="name" class="form-label">الاسم الكامل</label>
            <input type="text" class="form-control" id="name" placeholder="أدخل اسمك">
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">البريد الإلكتروني</label>
            <input type="email" class="form-control" id="email" placeholder="example@email.com">
          </div>
          <div class="mb-3">
            <label for="message" class="form-label">الرسالة</label>
            <textarea class="form-control" id="message" rows="4" placeholder="اكتب رسالتك هنا..."></textarea>
          </div>
          <button type="submit" class="btn sendmessage w-100">إرسال الرسالة</button>
        </form>
      </div>

    </div>
  </div>
</section>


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