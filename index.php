<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="author" content="Untree.co" />


  <meta name="description" content="" />
  <meta name="keywords" content="bootstrap, bootstrap5" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <link rel="stylesheet" href="fonts/icomoon/style.css" />
  <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css" />

  <link rel="stylesheet" href="css/tiny-slider.css" />
  <link rel="stylesheet" href="css/aos.css" />
  <link rel="stylesheet" href="css/style.css" />

  <title>
    Motor2nd
  </title>
</head>

<body>
  <div class="site-mobile-menu site-navbar-target">
    <div class="site-mobile-menu-header">
      <div class="site-mobile-menu-close">
        <span class="icofont-close js-menu-toggle"></span>
      </div>
    </div>
    <div class="site-mobile-menu-body"></div>
  </div>

  <nav class="site-nav">
    <div class="container">
      <div class="menu-bg-wrap">
        <div class="site-navigation">
          <a href="index.php" class="logo m-0 float-start">Motor2nd</a>

          <ul class="js-clone-nav d-none d-lg-inline-block text-start site-menu float-end">
            <li class="active"><a href="index.php">Beranda</a></li>
            <li><a href="index.php#tentang">Tentang Kami</a></li>
            <li class="has-children">
              <a href="index.php">Formulir</a>
              <ul class="dropdown">
                <li><a href="index.php?target=form">Form Input</a></li>
                <li><a href="index.php?target=barang">Formulir Data Produk</a></li>
                <li><a href="index.php?target=crud">Formulir Tambah Produk</a></li>
              </ul>
            </li>
            <li><a href="index.php?target=produk">Produk</a></li>
            <li><a href="index.php?target=kalkulator">Kalkulator Cicilan</a></li>
            <li><a href="index.php?target=kontak">Kontak</a></li>
            <?php if (isset($_SESSION['username'])) : ?>
              <li class="nav-item nav-link">
                <button class="btn btn-success nav-link" onclick="confirmLogout()">Logout</button>
              </li>
            <?php else : ?>
              <li class="nav-item nav-link"><a href="login.php" class="btn btn-danger nav-link">Login</a></li>
            <?php endif; ?>

          </ul>

          <a href="#" class="burger light me-auto float-end mt-1 site-menu-toggle js-menu-toggle d-inline-block d-lg-none" data-toggle="collapse" data-target="#main-navbar">
            <span></span>
          </a>
        </div>
      </div>
    </div>
  </nav>

  <?php
  include('cek.php');
  if (!isset($_GET['target'])) {
    require('home.php');
  } else if ($_GET['target'] == "form") {
    require('form.php');
  } else if ($_GET['target'] == "produk") {
    require('produk.php');
  } else if ($_GET['target'] == "kontak") {
    require('kontak.php');
  } else if ($_GET['target'] == "terima") {
    require('terima.php');
  } else if ($_GET['target'] == "kalkulator") {
    require('kalkulator.php');
  } else if ($_GET['target'] == "terima2") {
    require('terima2.php');
  } else if ($_GET['target'] == "barang") {
    require('barang.php');
  } else if ($_GET['target'] == "terima3") {
    require('terima3.php');
  } else if ($_GET['target'] == "crud") {
    require('crud.php');
  } else if ($_GEt['target'] == "kelola") {
    require('kelola.php');
  } else {
    require('eror.php');
  }
  ?>



  <div class="site-footer">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <div class="widget">
            <h3>Contact</h3>
            <address>Boyolali, Jawa Tengah</address>
            <ul class="list-unstyled links">
              <li><a href="tel://11234567890">+1(123)-456-7890</a></li>
              <li><a href="tel://11234567890">+1(123)-456-7890</a></li>
              <li>
                <a href="mailto:info@mydomain.com">info@motor2nd</a>
              </li>
            </ul>
          </div>
          <!-- /.widget -->
        </div>
        <!-- /.col-lg-4 -->
        <div class="col-lg-4">
          <div class="widget">
            <h3>Sources</h3>
            <ul class="list-unstyled float-start links">
              <li><a href="#">About us</a></li>
              <li><a href="#">Services</a></li>
              <li><a href="#">Vision</a></li>
              <li><a href="#">Mission</a></li>
              <li><a href="#">Terms</a></li>
              <li><a href="#">Privacy</a></li>
            </ul>
            <ul class="list-unstyled float-start links">
              <li><a href="#">Partners</a></li>
              <li><a href="#">Business</a></li>
              <li><a href="#">Careers</a></li>
              <li><a href="#">Blog</a></li>
              <li><a href="#">FAQ</a></li>
              <li><a href="#">Creative</a></li>
            </ul>
          </div>
          <!-- /.widget -->
        </div>
        <!-- /.col-lg-4 -->
        <div class="col-lg-4">
          <div class="widget">
            <h3>Links</h3>
            <ul class="list-unstyled links">
              <li><a href="#">Our Vision</a></li>
              <li><a href="#">About us</a></li>
              <li><a href="#">Contact us</a></li>
            </ul>

            <ul class="list-unstyled social">
              <li>
                <a href="#"><span class="icon-instagram"></span></a>
              </li>
              <li>
                <a href="#"><span class="icon-twitter"></span></a>
              </li>
              <li>
                <a href="#"><span class="icon-facebook"></span></a>
              </li>
              <li>
                <a href="#"><span class="icon-linkedin"></span></a>
              </li>
              <li>
                <a href="#"><span class="icon-pinterest"></span></a>
              </li>
              <li>
                <a href="#"><span class="icon-dribbble"></span></a>
              </li>
            </ul>
          </div>
          <!-- /.widget -->
        </div>
        <!-- /.col-lg-4 -->
      </div>
      <!-- /.row -->


      <!-- Preloader -->
      <div id="overlayer"></div>
      <div class="loader">
        <div class="spinner-border" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
      </div>
      </nav>

      <div>


      </div>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/tiny-slider.js"></script>
    <script src="js/aos.js"></script>
    <script src="js/navbar.js"></script>
    <script src="js/counter.js"></script>
    <script src="js/custom.js"></script>
    <script type="text/javascript">
      function confirmLogout() {
        if (confirm("Apakah Anda yakin ingin logout?")) {
          window.location.href = 'logout.php';
        } else {
          window.location.href = 'index.php';
        }
      }
    </script>
</body>

</html>