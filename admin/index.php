<?php
session_start();

// Proteksi halaman jika belum login akan otomatis ke halam login
if (!isset($_SESSION['login'])) {

  header("location: pages/login/index.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<?php include('partials/head.php') ?>

<body>
  <div class="admin-shell">
    <!-- Sidebar Start -->
    <?php include('components/sidebar.php') ?>
    <!-- Sidebar End -->

    <div class="admin-main">
      <!-- Header Start -->
      <?php include('components/header.php') ?>
      <!-- Header End -->
      </nav>

      <main class="dashboard-content">
        <?php
        $page = isset($_GET['page']) ? $_GET['page'] : "dashbord";
        // fungsinya untuk mengubah halaman inti admin 
        switch ($page) {
          // untuk menamai halaman yang mau diarahkan 
          // dashbord
          case 'dashbord':
            // halaman yang dibuka
            include 'pages/dashbord.php';
            // menahan unlimited looping
            break;
          // About Page
          case 'about':
            include 'pages/about/about.php';
            break;
          case 'about-tambah':
            include 'pages/about/tambah.php';
            break;

          // halaman hero
          case 'hero':
            include 'pages/hero/hero.php';
            break;
          case 'hero-tambah':
            include 'pages/hero/tambah.php';
            break;
          case 'hero-update';
            include 'pages/hero/update.php';
            break;

          // halaman profile
          case 'portfolio':
            include 'pages/portfolio/portfolio.php';
            break;
          // halaman contact
          case 'contact':
            include 'pages/contact/contact.php';
            break;
          // halaman about
          case 'about':
            include 'pages/about/index.php';
            break;

          case 'about-tambah':
            include 'pages/about/tambah.php';
            break;

          case 'about-update':
            include 'pages/about/update.php';
            break;
          case 'portfolio';
            include 'pages/portfolio/portfolio.php';
            break;
          case 'portfolio-tambah':
            include 'pages/portfolio/tambah.php';
            break;
          case 'portfolio-update';
            include 'pages/portfolio/update.php';
            break;

          default:
            include 'pages/dashbord.php';
            break;
        }
        ?>
      </main>

      <!-- Footer Start -->
      <?php include('components/footer.php') ?>
      <!-- Footer End  -->
    </div>
  </div>

  <!-- Script start -->
  <?php include('partials/script.php') ?>
  <!-- Script End -->
</body>

</html>