<?php 

ini_set('display_errors', 1);
error_reporting(E_ALL);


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

// 4. Database connection
$host = 'sql110.infinityfree.com';
$dbname = 'if0_40247109_active1';
$user = 'if0_40247109';
$pass = 'B123456ashar';
$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);

?>
<!DOCTYPE html>
<html lang="<?php echo $lang['html_lang']; ?>" dir="<?php echo $lang['html_dir']; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang['page_title']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        /* Optional: better alignment for flags in the navbar */
        .lang-switcher a { display: inline-block; vertical-align: middle; }
        .lang-switcher img { width: 25px; height: auto; }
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
          <a href="index.php?lang=ar" class="nav-link p-1 mx-1"><img src="https://flagcdn.com/w40/sy.png" alt="العربية"></a>
          <a href="index.php?lang=en" class="nav-link p-1 mx-1"><img src="https://flagcdn.com/w40/us.png" alt="English"></a>
        </li>
      </ul>
    </div>
  </div>
</nav>
</header>


                
    <main class="container my-5">
        <h1 class="text-center mb-4">جميع الفعاليات</h1>

        <div class="container d-flex justify-content-around gap-5">
            <select class="form-select" id="categoryFilter">
                    <option value="all">جميع التصنيفات</option>
                    <option value="ثقافة">ثقافة</option>
                    <option value="رياضة">رياضة</option>
                    <option value="موسيقى">موسيقى</option>
                    <option value="تعليم">تعليم</option>
                    <option value="ترفيه">ترفيه</option>
            </select>
            <div class="input-group">
                    <input type="text" id="searchInput" class="form-control" placeholder="ابحث عن فعالية...">
                    <button class="btn btn-search" type="button">
                        <i class="fas fa-search"></i>
                    </button>
            </div>

        </div>

       <section class="featured-events mt-5 mb-5">
            <h2 class="text-center mb-4"><?php echo $lang['featured_events_title']; ?></h2>
            <div class="cards d-flex justify-content-between align-items-center flex-wrap gap-3 m-auto text-center" id="featuredEvents">
                <?php
                $stmt = $pdo->query("SELECT * FROM evente"); 
                while ( $row = $stmt->fetch(PDO::FETCH_ASSOC) ) { 
                    echo "
                        <div >
                            <div class='card h-100 event-card' data-id=".$row['id'].">
                            <a href='event.php?id=".$row['id']."'>   <img src=".$row['image']." class='card-img-top' alt=".$row['title']."></a>
                                <div class='card-body'>
                                    <span class='badge mb-2'>".$row['category']."</span>
                                    <h5 class='card-title'>".$row['title']."</h5>
                                </div>
                                <div class='card-footer bg-transparent'>
                                    <small class='text-muted'><i class='far fa-calendar-alt me-1'></i> ".$row['date']."| <i class='far fa-clock me-1'></i></small>
                                    <small class='text-muted'><i class='fas fa-map-marker-alt me-1'></i> ".$row['location']."</small>
                                </div>
                            </div>
                        </div>
                    ";
                } 
                ?>
            </div>
        </section>

        <nav aria-label="Page navigation" class="mt-5">
            <ul class="pagination justify-content-center">
                <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1">السابق</a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">التالي</a>
                </li>
            </ul>
        </nav>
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