<?php
declare(strict_types=1);
require __DIR__ . '/api/gates/jelajahi_profil.php';

use App\Models\SiteSetting;
use App\Support\SessionAuth;

$user = SessionAuth::user();
$jelajahiUnlock = SessionAuth::canViewJelajahiCandidates($user);

$jelajahiLockTitle = 'Akses Jelajahi Profil';
$jelajahiLockText = '';
$jelajahiLockCtaHref = 'produk.html';
$jelajahiLockCtaLabel = 'Lihat Produk Kami';

if (!$jelajahiUnlock && $user !== null) {
    if (!SessionAuth::jelajahiEnabled() && $user->role !== 'admin') {
        $jelajahiLockTitle = 'Jelajahi Profil tidak tersedia';
        $jelajahiLockText = SiteSetting::get(
            'jelajahi_profil_message',
            'Fitur Jelajahi Profil sedang tidak tersedia.'
        );
    } elseif ($user->role !== 'admin' && !SessionAuth::hasActiveSubscription($user)) {
        $jelajahiLockTitle = 'Aktifkan langganan';
        $jelajahiLockText =
            'Untuk menjelajahi profil kandidat, diperlukan langganan yang aktif. '
            . 'Pilih paket yang sesuai di halaman Produk Kami.';
    } else {
        $jelajahiLockTitle = 'Menunggu aktivasi';
        $jelajahiLockText =
            'Paket Anda aktif, namun tim kami mengaktifkan fitur ini setelah verifikasi singkat. '
            . 'Lihat paket dan kebutuhan di halaman Produk Kami, atau tunggu konfirmasi dari admin.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> Welcome to Berjodoh </title>
     
    <!-- ======= Google Font =======-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&amp;display=swap" rel="stylesheet">
    <!-- End Google Font-->

    <!-- logo  -->
    <link rel="shortcut icon" href="assets/images/logo/logo-baru.svg">
    
    <!-- ======= Styles =======-->
    <link href="assets/vendors/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendors/bootstrap-icons/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/vendors/glightbox/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendors/swiper/swiper-bundle.min.css" rel="stylesheet">
    <link href="assets/vendors/aos/aos.css" rel="stylesheet">
    <!-- End Styles-->
    
    <!-- ======= Theme Style =======-->
    <link href="assets/css/kandidat.css" rel="stylesheet">
    <link href="assets/css/asa-nav-auth.css" rel="stylesheet">
    <!-- End Theme Style-->
    
    <!-- ======= Apply theme =======-->
    <script>
      // Apply the theme as early as possible to avoid flicker
      (function() {
      const storedTheme = localStorage.getItem('theme') || 'light';
      document.documentElement.setAttribute('data-bs-theme', storedTheme);
      })();
    </script>
  </head>
  <body>
    
    
    <!-- ======= Site Wrap =======-->
    <div class="site-wrap">
      
      
      <!-- ======= Header =======-->
      <header class="fbs__net-navbar navbar navbar-expand-lg dark" aria-label="freebootstrap.net navbar">
        <div class="container d-flex align-items-center justify-content-between">
          
          
          <!-- Start Logo-->
          <a class="navbar-brand w-auto" href="index.html">
            <!-- If you use a text logo, uncomment this if it is commented-->
            <!-- Vertex--> 
            
            <!-- If you plan to use an image logo, uncomment this if it is commented-->
            
            <!-- logo dark--><img class="logo dark img-fluid" src="assets/images/logo/logo-app.svg" width="95" alt="FreeBootstrap.net image placeholder"> 
            
            <!-- logo light--><img class="logo light img-fluid" src="assets/images/logo/logo-app.svg" alt="FreeBootstrap.net image placeholder">
            
            </a>
          <!-- End Logo-->
          
          <!-- Start offcanvas-->
          <div class="offcanvas offcanvas-start w-75" id="fbs__net-navbars" tabindex="-1" aria-labelledby="fbs__net-navbarsLabel">
            
            
            <div class="offcanvas-header">
              <div class="offcanvas-header-logo">
                <!-- If you use a text logo, uncomment this if it is commented-->
                
                <!-- h5#fbs__net-navbarsLabel.offcanvas-title Vertex-->
                
                <!-- If you plan to use an image logo, uncomment this if it is commented-->
                <a class="logo-link" id="fbs__net-navbarsLabel" href="index.html">
                  
                  
                  <!-- logo dark--><img class="logo dark img-fluid" src="assets/images/logo/logo-app.svg" > 
                  
                  <!-- logo light--><img class="logo light img-fluid" src="assets/images/logo/logo-app.svg" ></a>
                
              </div>
              <button class="btn-close btn-close-black" type="button" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            
            <div class="offcanvas-body align-items-lg-center">
              
              
              <ul class="navbar-nav nav me-auto ps-lg-5 mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link scroll-link" href="index.html">Home</a></li>
                <li class="nav-item"><a class="nav-link scroll-link" href="produk.html">Produk Kami</a></li>
                <li class="nav-item"><a class="nav-link scroll-link active" aria-current="page" href="kandidat.php">Jelajahi Profil</a></li>
                <li class="nav-item"><a class="nav-link scroll-link" href="artikel.html">Artikel</a></li>
                <li class="nav-item"><a class="nav-link scroll-link" href="tentang.html">Tentang Kami</a></li>
              </ul>
              
            </div>
          </div>
          <!-- End offcanvas-->
          
          <div class="ms-auto w-auto">
            
            
            <div class="header-social d-flex align-items-center gap-1"><a class="btn btn-primary py-2" href="login.html">Login</a>
              
              <button class="fbs__net-navbar-toggler justify-content-center align-items-center ms-auto" data-bs-toggle="offcanvas" data-bs-target="#fbs__net-navbars" aria-controls="fbs__net-navbars" aria-label="Toggle navigation" aria-expanded="false">
                <svg class="fbs__net-icon-menu" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <line x1="21" x2="3" y1="6" y2="6"></line>
                  <line x1="15" x2="3" y1="12" y2="12"></line>
                  <line x1="17" x2="3" y1="18" y2="18"></line>
                </svg>
                <svg class="fbs__net-icon-close" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M18 6 6 18"></path>
                  <path d="m6 6 12 12"></path>
                </svg>
              </button>
              
            </div>
            
          </div>
        </div>
      </header>
      <!-- End Header-->
      

      <section class="header">

        <div class="header-section">
            <img src="assets/images/about/5.jpg" alt="Header Image" class="header-image">
            <div class="header-text">
                <h1>Jelajahi Profil</h1>
                <p>Temukan Belahan Jiwa mu</p>
            </div>
        </div>

    </section>

     <!-- team  -->
    <section id="team" class="<?php echo $jelajahiUnlock ? '' : 'jelajahi-locked'; ?>" data-jelajahi-unlocked="<?php echo $jelajahiUnlock ? '1' : '0'; ?>">

        <!-- heading  -->
        <div class="team-heading">
            <h3>Langkah Baik Dimulai di Sini</h3>
            <p>Dengan niat yang tepat, segalanya terasa lebih ringan.</p>
        </div>

        <!-- fitur filter -->
        <div class="team-filter">
          <select id="filterReligion">
            <option value="all">Semua Agama</option>
            <option value="muslim">Muslim</option>
            <option value="christian">Kristen</option>
            <option value="hindu">Hindu</option>
          </select>

          <select id="filterLocation">
            <option value="all">Semua Lokasi</option>
            <option value="tangerang">Tangerang</option>
            <option value="jakarta">Jakarta</option>
            <option value="bandung">Bandung</option>
          </select>
        </div>

        <!-- container  -->
        <div class="team-box-container">

            <div class="no-result" id="noResult">Tidak tersedia</div>

            <?php if (!$jelajahiUnlock) : ?>
            <div class="jelajahi-lock-overlay" role="dialog" aria-labelledby="jelajahi-lock-title" aria-describedby="jelajahi-lock-desc">
              <div class="jelajahi-lock-card">
                <h4 id="jelajahi-lock-title" class="jelajahi-lock-title"><?php echo htmlspecialchars($jelajahiLockTitle, ENT_QUOTES, 'UTF-8'); ?></h4>
                <p id="jelajahi-lock-desc" class="jelajahi-lock-text"><?php echo htmlspecialchars($jelajahiLockText, ENT_QUOTES, 'UTF-8'); ?></p>
                <a class="btn btn-primary jelajahi-lock-cta" href="<?php echo htmlspecialchars($jelajahiLockCtaHref, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($jelajahiLockCtaLabel, ENT_QUOTES, 'UTF-8'); ?></a>
              </div>
            </div>
            <?php endif; ?>

            <!-- Swiper | responsive breakpoints-->
            <div class="swiper mySwiperteam">
            <div class="swiper-wrapper">

                <!-- slide 1  -->
                <div class="swiper-slide" data-religion="muslim" data-location="tangerang">
                    <!-- box  -->
                    <div class="team-box">
                        <!-- img  -->
                        <div class="team-img">
                            <img src="assets/images/kandidat/gambar4.jpg" alt="">
                        </div>
                        <!-- text  -->
                        <div class="team-text">
                            <strong>Zakie</strong>
                            <span>Psychiatric Specialist</span>
                        </div>

                        <div class="team-info">

                        <!-- location & like -->
                        <div class="team-meta">
                          <span class="location">
                            ðŸ“ Tangerang, Banten
                          </span>
                          <button class="like-btn">
                            <span class="heart">â™¡</span>
                          </button>
                        </div>

                        <!-- About me -->
                        <div class="info-block">
                          <h6>About me</h6>
                          <div class="tags">
                            <span class="tag">ðŸ‘¤ Man</span>
                            <span class="tag">ðŸ˜Š Muslim</span>
                          </div>
                        </div>

                        <!-- Looking for -->
                        <div class="info-block">
                          <h6>I'm looking for</h6>
                          <div class="tags">
                            <span class="tag">ðŸ” A long-term relationship</span>
                            <span class="tag">A life partner</span>
                            <span class="tag">Empathy</span>
                            <span class="tag">Humor</span>
                            <span class="tag">Humility</span>
                          </div>
                        </div>

                        <!-- Interests -->
                        <div class="info-block">
                          <h6>My interests</h6>
                          <div class="tags">
                            <span class="tag">ðŸŽµ Concerts</span>
                            <span class="tag">ðŸ› Museums & galleries</span>
                            <span class="tag">â˜• Coffee</span>
                            <span class="tag">â›° Hiking trips</span>
                          </div>
                        </div>
                        </div>
                    </div>
                </div><!--slide end-->

                <!-- slide 2  -->
                <div class="swiper-slide" data-religion="christian" data-location="jakarta">
                    <!-- box  -->
                    <div class="team-box">
                        <!-- img  -->
                        <div class="team-img">
                            <img src="assets/images/kandidat/gambar7.jpg" alt="">
                        </div>
                        <!-- text  -->
                        <div class="team-text">
                            <strong>Dr. Annisa</strong>
                            <span>Mental Specialist</span>
                        </div>

                         <div class="team-info">

                        <!-- location & like -->
                        <div class="team-meta">
                          <span class="location">
                            ðŸ“ Tangerang, Banten
                          </span>
                          <button class="like-btn">
                            <span class="heart">â™¡</span>
                          </button>
                        </div>

                        <!-- About me -->
                        <div class="info-block">
                          <h6>About me</h6>
                          <div class="tags">
                            <span class="tag">ðŸ‘¤ Woman</span>
                            <span class="tag">ðŸ˜Š Muslim</span>
                          </div>
                        </div>

                        <!-- Looking for -->
                        <div class="info-block">
                          <h6>I'm looking for</h6>
                          <div class="tags">
                            <span class="tag">ðŸ” A long-term relationship</span>
                            <span class="tag">A life partner</span>
                            <span class="tag">Empathy</span>
                            <span class="tag">Humor</span>
                            <span class="tag">Humility</span>
                          </div>
                        </div>

                        <!-- Interests -->
                        <div class="info-block">
                          <h6>My interests</h6>
                          <div class="tags">
                            <span class="tag">ðŸŽµ Concerts</span>
                            <span class="tag">ðŸ› Museums & galleries</span>
                            <span class="tag">â˜• Coffee</span>
                            <span class="tag">â›° Hiking trips</span>
                          </div>
                        </div>
                        </div>
                    </div>
                </div><!--slide end-->

                <!-- slide 3  -->
                <div class="swiper-slide" data-religion="muslim" data-location="tangerang">
                    <!-- box  -->
                    <div class="team-box">
                        <!-- img  -->
                        <div class="team-img">
                            <img src="assets/images/kandidat/gambar5.jpg" alt="">
                        </div>
                        <!-- text  -->
                        <div class="team-text">
                            <strong>Dr. Dimas</strong>
                            <span>Mental Specialist</span>
                        </div>

                         <div class="team-info">

                        <!-- location & like -->
                        <div class="team-meta">
                          <span class="location">
                            ðŸ“ Tangerang, Banten
                          </span>
                          <button class="like-btn">
                            <span class="heart">â™¡</span>
                          </button>
                        </div>

                        <!-- About me -->
                        <div class="info-block">
                          <h6>About me</h6>
                          <div class="tags">
                            <span class="tag">ðŸ‘¤ Man</span>
                            <span class="tag">ðŸ˜Š Muslim</span>
                          </div>
                        </div>

                        <!-- Looking for -->
                        <div class="info-block">
                          <h6>I'm looking for</h6>
                          <div class="tags">
                            <span class="tag">ðŸ” A long-term relationship</span>
                            <span class="tag">A life partner</span>
                            <span class="tag">Empathy</span>
                            <span class="tag">Humor</span>
                            <span class="tag">Humility</span>
                          </div>
                        </div>

                        <!-- Interests -->
                        <div class="info-block">
                          <h6>My interests</h6>
                          <div class="tags">
                            <span class="tag">ðŸŽµ Concerts</span>
                            <span class="tag">ðŸ› Museums & galleries</span>
                            <span class="tag">â˜• Coffee</span>
                            <span class="tag">â›° Hiking trips</span>
                          </div>
                        </div>
                        </div>
                    </div>
                </div><!--slide end-->

                <!-- slide 4  -->
                <div class="swiper-slide" data-religion="muslim" data-location="jakarta">
                    <!-- box  -->
                    <div class="team-box">
                        <!-- img  -->
                        <div class="team-img">
                            <img src="assets/images/kandidat/gambar5.jpg" alt="">
                        </div>
                        <!-- text  -->
                        <div class="team-text">
                            <strong>Dr. Dimas</strong>
                            <span>Mental Specialist</span>
                        </div>

                         <div class="team-info">

                        <!-- location & like -->
                        <div class="team-meta">
                          <span class="location">
                            ðŸ“ Tangerang, Banten
                          </span>
                          <button class="like-btn">
                            <span class="heart">â™¡</span>
                          </button>
                        </div>

                        <!-- About me -->
                        <div class="info-block">
                          <h6>About me</h6>
                          <div class="tags">
                            <span class="tag">ðŸ‘¤ Man</span>
                            <span class="tag">ðŸ˜Š Muslim</span>
                          </div>
                        </div>

                        <!-- Looking for -->
                        <div class="info-block">
                          <h6>I'm looking for</h6>
                          <div class="tags">
                            <span class="tag">ðŸ” A long-term relationship</span>
                            <span class="tag">A life partner</span>
                            <span class="tag">Empathy</span>
                            <span class="tag">Humor</span>
                            <span class="tag">Humility</span>
                          </div>
                        </div>

                        <!-- Interests -->
                        <div class="info-block">
                          <h6>My interests</h6>
                          <div class="tags">
                            <span class="tag">ðŸŽµ Concerts</span>
                            <span class="tag">ðŸ› Museums & galleries</span>
                            <span class="tag">â˜• Coffee</span>
                            <span class="tag">â›° Hiking trips</span>
                          </div>
                        </div>
                        </div>
                    </div>
                </div><!--slide end-->

                <!-- slide 5  -->
                <div class="swiper-slide" data-religion="muslim" data-location="jakarta">
                    <!-- box  -->
                    <div class="team-box">
                        <!-- img  -->
                        <div class="team-img">
                            <img src="assets/images/kandidat/gambar4.jpg" alt="">
                        </div>
                        <!-- text  -->
                        <div class="team-text">
                            <strong>Dr. Dimas</strong>
                            <span>Mental Specialist</span>
                        </div>

                         <div class="team-info">

                        <!-- location & like -->
                        <div class="team-meta">
                          <span class="location">
                            ðŸ“ Tangerang, Banten
                          </span>
                          <button class="like-btn">
                            <span class="heart">â™¡</span>
                          </button>
                        </div>

                        <!-- About me -->
                        <div class="info-block">
                          <h6>About me</h6>
                          <div class="tags">
                            <span class="tag">ðŸ‘¤ Man</span>
                            <span class="tag">ðŸ˜Š Muslim</span>
                          </div>
                        </div>

                        <!-- Looking for -->
                        <div class="info-block">
                          <h6>I'm looking for</h6>
                          <div class="tags">
                            <span class="tag">ðŸ” A long-term relationship</span>
                            <span class="tag">A life partner</span>
                            <span class="tag">Empathy</span>
                            <span class="tag">Humor</span>
                            <span class="tag">Humility</span>
                          </div>
                        </div>

                        <!-- Interests -->
                        <div class="info-block">
                          <h6>My interests</h6>
                          <div class="tags">
                            <span class="tag">ðŸŽµ Concerts</span>
                            <span class="tag">ðŸ› Museums & galleries</span>
                            <span class="tag">â˜• Coffee</span>
                            <span class="tag">â›° Hiking trips</span>
                          </div>
                        </div>
                        </div>
                    </div>
                </div><!--slide end-->

                <!-- slide 6  -->
                <div class="swiper-slide" data-religion="christian" data-location="tangerang">
                    <!-- box  -->
                    <div class="team-box">
                        <!-- img  -->
                        <div class="team-img">
                            <img src="assets/images/kandidat/gambar3.jpg" alt="">
                        </div>
                        <!-- text  -->
                        <div class="team-text">
                            <strong>Dr. Dimas</strong>
                            <span>Mental Specialist</span>
                        </div>

                         <div class="team-info">

                        <!-- location & like -->
                        <div class="team-meta">
                          <span class="location">
                            ðŸ“ Tangerang, Banten
                          </span>
                          <button class="like-btn">
                            <span class="heart">â™¡</span>
                          </button>
                        </div>

                        <!-- About me -->
                        <div class="info-block">
                          <h6>About me</h6>
                          <div class="tags">
                            <span class="tag">ðŸ‘¤ Man</span>
                            <span class="tag">ðŸ˜Š Muslim</span>
                          </div>
                        </div>

                        <!-- Looking for -->
                        <div class="info-block">
                          <h6>I'm looking for</h6>
                          <div class="tags">
                            <span class="tag">ðŸ” A long-term relationship</span>
                            <span class="tag">A life partner</span>
                            <span class="tag">Empathy</span>
                            <span class="tag">Humor</span>
                            <span class="tag">Humility</span>
                          </div>
                        </div>

                        <!-- Interests -->
                        <div class="info-block">
                          <h6>My interests</h6>
                          <div class="tags">
                            <span class="tag">ðŸŽµ Concerts</span>
                            <span class="tag">ðŸ› Museums & galleries</span>
                            <span class="tag">â˜• Coffee</span>
                            <span class="tag">â›° Hiking trips</span>
                          </div>
                        </div>
                        </div>
                    </div>
                </div><!--slide end-->
                 
                </div><!--wrapper end-->
                <div class="swiper-pagination"></div>
            </div><!--swiper end-->


        </div> <!--container end-->

    </section><!--team end-->



<!-- ======= Footer =======-->
        <footer class="footer pt-5 pb-5">
          <div class="container">
            <div class="row mb-5 pb-4">
              <div class="col-md-7">
                <h2 class="fs-5">Join our newsletter</h2>
                <p>Stay updated with our latest templates and offersâ€”join our newsletter today!</p>
              </div>
              <div class="col-md-5">
                <form class="d-flex gap-2">
                  <input class="form-control" type="email" placeholder="Email your email" required="">
                  <button class="btn btn-primary fs-6" type="submit">Subscribe</button>
                </form>
              </div>
            </div>
            <div class="row justify-content-between mb-5 g-xl-5">
              <div class="col-md-4 mb-5 mb-lg-0">
                <h3 class="mb-3">About</h3>
                <p class="mb-4">Utilize our tools to develop your concepts and bring your vision to life. Once complete, effortlessly share your creations.</p>
              </div>
              <div class="col-md-7">
                <div class="row g-2">
                  <div class="col-md-6 col-lg-4 mb-4 mb-lg-0">
                    <h3 class="mb-3">Company</h3>
                    <ul class="list-unstyled">
                      <li><a href="page-about.html">Leadership</a></li>
                      <li><a href="page-careers.html">Careers <span class="badge ms-1">we're hiring</span></a></li>
                      <li><a href="page-case-studies.html">Case Studies</a></li>
                      <li><a href="page-terms-conditions.html">Terms &amp; Conditions</a></li>
                      <li><a href="page-privacy-policy.html">Privacy Policy</a></li>
                      <li><a href="page-404.html">404 page</a></li>
                    </ul>
                  </div>
                  <div class="col-md-6 col-lg-4 mb-4 mb-lg-0">
                    <h3 class="mb-3">Accounts</h3>
                    <ul class="list-unstyled">
                      <li><a href="page-signup.html">Register</a></li>
                      <li><a href="page-signin.html">Sign in</a></li>
                      <li><a href="page-forgot-password.html">Fogot Password</a></li>
                      <li><a href="page-coming-soon.html">Coming soon</a></li>
                      <li><a href="page-portfolio-masonry.html">Portfolio Masonry</a></li>
                    </ul>
                  </div>
                  <div class="col-md-6 col-lg-4 mb-4 mb-lg-0 quick-contact">
                    <h3 class="mb-3">Contact</h3>
                    <p class="d-flex mb-3"><i class="bi bi-geo-alt-fill me-3"></i><span>123 Main Street Apt 4B Springfield, <br> IL 62701 United States</span></p><a class="d-flex mb-3" href="mailto:info@mydomain.com"><i class="bi bi-envelope-fill me-3"></i><span>info@mydomain.com</span></a><a class="d-flex mb-3" href="tel://+123456789900"><i class="bi bi-telephone-fill me-3"></i><span>+1 (234) 5678 9900</span></a><a class="d-flex mb-3" href="https://freebootstrap.net"><i class="bi bi-globe me-3"></i><span>FreeBootstrap.net</span></a>
                  </div>
                </div>
              </div>
            </div>
            <div class="row credits pt-3">
              <div class="col-xl-8 text-center text-xl-start mb-3 mb-xl-0">
                
                &copy;
                <script>document.write(new Date().getFullYear());</script> Nova. 
                 All rights reserved. Designed with <i class="bi bi-heart-fill text-danger"></i> by <a href="https://freebootstrap.net">FreeBootstrap.net</a>
              </div>
              <div class="col-xl-4 justify-content-start justify-content-xl-end quick-links d-flex flex-column flex-xl-row text-center text-xl-start gap-1">Distributed by<a href="https://themewagon.com" target="_blank">ThemeWagon</a></div>
            </div>
          </div>
        </footer>
        <!-- End Footer-->
        
      </main>
    </div>
    
    <!-- ======= Back to Top =======-->
    <button id="back-to-top"><i class="bi bi-arrow-up-short"></i></button>
    <!-- End Back to top-->
    
    <!-- ======= Javascripts =======-->
    <script src="assets/vendors/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="assets/vendors/gsap/gsap.min.js"></script>
    <script src="assets/vendors/imagesloaded/imagesloaded.pkgd.min.js"></script>
    <script src="assets/vendors/isotope/isotope.pkgd.min.js"></script>
    <script src="assets/vendors/glightbox/glightbox.min.js"></script>
    <script src="assets/vendors/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendors/aos/aos.js"></script>
    <script src="assets/vendors/purecounter/purecounter.js"></script>
    <script src="assets/js/custom.js"></script>
    <script src="assets/js/api.js"></script>
    <script src="assets/js/cms-runtime.js"></script>

    <!-- Initialize Swiper (only sliders that exist on this page; kandidat has none of these) -->
    <script>
      (function () {
        var elSvc = document.querySelector(".mySwiperservices");
        if (elSvc) {
          var pagSvc = elSvc.querySelector(".swiper-pagination");
          new Swiper(".mySwiperservices", {
            slidesPerView: 1,
            spaceBetween: 10,
            pagination: pagSvc ? { el: pagSvc, clickable: true } : undefined,
            navigation: {
              nextEl: ".swiper-button-next",
              prevEl: ".swiper-button-prev",
            },
            breakpoints: {
              700: { slidesPerView: 2, spaceBetween: 40 },
              1024: { slidesPerView: 3, spaceBetween: 30 },
            },
          });
        }
        var elTesti = document.querySelector(".mySwipertesti");
        if (elTesti) {
          var pagTesti = elTesti.querySelector(".swiper-pagination");
          new Swiper(".mySwipertesti", {
            pagination: pagTesti ? { el: pagTesti } : undefined,
          });
        }
      })();
    </script>

    <script src="assets/js/kandidat.js"></script>

    <!-- End JavaScripts-->
  </body>
</html>

