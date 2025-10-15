<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Rajamahendri Institute of Engineering and Technology</title>
    <!-- bootstrap files -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous"/>
    <!-- owl carousel -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.css" integrity="sha512-OTcub78R3msOCtY3Tc6FzeDJ8N9qvQn1Ph49ou13xgA9VsH9+LRxoFU6EqLhW4+PKRfU+/HReXmSZXHEkpYoOA==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <!-- UIkit CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/uikit@3.19.4/dist/css/uikit.min.css" />
    <!-- my styles -->
    <link rel="stylesheet" href="css/riet-styles.css" />
    <link rel="stylesheet" href="css/riet-responsive-styles.css" />
  </head>
  <body>
    <!-- ************************************* -->
    <!-- ######## header section ############# -->
    <!-- ************************************* -->
    <header class="riet__header-sec-main">
        <div class="riet__top-strip-full-width-contact-details d-none d-lg-flex">
            <div class="container">
                <div class="row">
                    <div class="col-4 d-flex align-items-center">
                        <div class="riet_top-strip-contact">
                            <ul>
                                <li>
                                    <a href="tel:7386582999"><img src="assets/icons/phone-icon.svg" alt="call">+91 7386582999</a>
                                </li>
                                <li>
                                    <a href="mailto:office@rietrjy.co.in"><img src="assets/icons/email-icon.svg" alt="call">office@rietrjy.co.in</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="riet_top-strip-naac-sec">
                            <p>ACCREDITED BY <span>NAAC</span></p>
                        </div>
                    </div>
                    <div class="col-5">
                        <div class="riet_top-strip-code-sec">
                            <p>EAPCET & ECET Counselling Code <span>RIET</span></p>
                        </div>
                    </div>
                </div>
            </div>
           
        </div>
         <!-- *************  header logo section  ***************** -->
         <div class="riet__logo-sec-main" id="nav-menu">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-8 col-lg-3">
                        <div class="riet-logo">
                        <a href="index.php"> <img src="assets/images/header/riet-college-logo-with-title.svg" alt="RIET logo"></a>
                        </div>
                    </div>
                    <div class="col-4 col-lg-9">
                      <div class="d-none d-lg-block">
                        <?php include 'includes/nav-menu.php';?>
                      </div>
                      <div class="d-flex justify-content-center d-lg-none">
                          <button class="btn navbar-open-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#staticBackdrop" aria-controls="staticBackdrop">
                            <img src="assets/images/header/nav-icon.png" alt="RIET">
                          </button>

                          <div class="offcanvas offcanvas-start" data-bs-backdrop="static" tabindex="-1" id="staticBackdrop" aria-labelledby="staticBackdropLabel">
                            <div class="offcanvas-header">
                            <img src="assets/images/header/riet-college-logo-with-title.svg" alt="RIET logo">
                              <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                            </div>
                            <div class="offcanvas-body">
                              <div>
                                <?php include 'includes/nav-menu.php';?>
                              </div>
                            </div>
                          </div>
                       
                      </div>
                    </div>
                </div>
            </div>
            
        </div>
        <div class="riet__second_strip_main">
          <div class="container">
            <div class="row">
              <div class="col-12">
               <ul>
                <li>
                  <a href="#">
                    <img src="assets/icons/nav-strip/sub-nav-login-icon.svg" alt="student login">
                    RIET Login
                  </a>
                </li>
                <li>
                  <a href="#">
                    <img src="assets/icons/nav-strip/subnav-pdf-icon.svg" alt="ARIIA">
                    ARIIA
                  </a>
                </li>
                <li>
                  <a href="#">
                    <img src="assets/icons/nav-strip/subnav-pdf-icon.svg" alt="NISP">
                    NISP
                  </a>
                </li>
                <li>
                  <a href="#">
                    <img src="assets/icons/nav-strip/subnav-pdf-icon.svg" alt="NIRF">
                    NIRF
                  </a>
                </li>
                <li>
                  <a href="#">
                    <img src="assets/icons/nav-strip/subnav-pdf-icon.svg" alt="AICTE">
                    AICTE
                  </a>
                </li>
                <li>
                  <a href="#">
                    <img src="assets/icons/nav-strip/subnav-hat-icon.svg" alt="Admission Enquiry">
                    Admission Enquiry
                  </a>
                </li>
                <li>
                  <a href="#">
                    <img src="assets/icons/nav-strip/sub-nav-login-icon.svg" alt="Alumni">
                    Alumni
                  </a>
                </li>
                <li>
                  <a href="#">
                    <img src="assets/icons/nav-strip/subnav-downloads-icon.svg" alt="Downloads">
                    Downloads
                  </a>
                </li>
                <li>
                  <a href="#">
                    <img src="assets/icons/nav-strip/sub-placements-icon.svg" alt="Placements">
                    Placements
                  </a>
                </li>
                <li>
                  <div>
                    <a href="#"><img src="assets/icons/nav-strip/fb-icon.svg" alt="facebook"></a>
                    <a href="#"><img src="assets/icons/nav-strip/insta-icon.svg" alt="instagram"></a>
                    <a href="#"><img src="assets/icons/nav-strip/youtube-icon.svg" alt="youtube"></a>
                  </div>
                </li>

              </ul>
              </div>
            </div>
          </div>
        </div>
        <div class="riet__headlines-main">
          <div class="container">
            <div class="row">
              <div class="col-4 col-md-2 p-0">
                <div class="riet__headlines_heading">
                  <h3>HEADLINES</h3>
                </div>
              </div>
              <div class="col-8 col-md-10 p-0">
                <div class="riet__headlines-text-main">
                  <div class="riet_headlines-text">
                    <p><a href="#">MISSIONS OPEN: Admissions are open for the year 2024-25. For more details and prospects contact: +91 9999999999</a></p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
    </header>
