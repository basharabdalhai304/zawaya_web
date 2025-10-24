<?php 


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


// 4. Database connection
$host = 'sql110.infinityfree.com';
$dbname = 'if0_40247109_active1';
$user = 'if0_40247109';
$pass = 'B123456ashar';
$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);

session_start();
$id = $_GET["id"];
?>





<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل الفعالية - دليل فعاليات المدينة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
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
          <a href="index.php?lang=ar" class="nav-link p-1 mx-1"><img src="https://flagcdn.com/w40/sy.png" alt="العربية"></a>
          <a href="index.php?lang=en" class="nav-link p-1 mx-1"><img src="https://flagcdn.com/w40/us.png" alt="English"></a>
        </li>
      </ul>
    </div>
  </div>
</nav>
    </header>

    <main class="container my-5">
<div class="event-hero position-relative">
  <?php
  $stmt = $pdo->query("SELECT * FROM evente WHERE id = $id");
  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "
    <div class='hero-image' style='background-image: url({$row['image']});'></div>
    <div class='hero-overlay'></div>
    <div class='hero-content container'>
      <div class='row'>
        <div class='col-lg-8'>
          <h1 class='display-5 fw-bold text-white mb-3'>{$row['title']}</h1>
          <div class='d-flex flex-wrap gap-3 text-white mb-4'>
            <span><i class='far fa-calendar-alt me-1'></i> {$row['date']}</span>
            <span><i class='fas fa-map-marker-alt me-1'></i> {$row['location']}</span>
            <span class='badge bg-warning text-dark'>{$row['category']}</span>
          </div>
          <p class='lead text-white'>{$row['description']}</p>
        </div>
        <div class='col-lg-4'>
          <div class='info-box bg-white p-4 rounded shadow-sm'>
            <h5 class='fw-semibold mb-3'>📌 معلومات الفعالية</h5>
            <p><strong>التاريخ:</strong> {$row['date']}</p>
            <p><strong>المكان:</strong> {$row['location']}</p>
            <p><strong>التصنيف:</strong> {$row['category']}</p>
          </div>
        </div>
      </div>
    </div>
    ";
  }
  ?>
</div>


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
   
</body>

</html>