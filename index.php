<?php
$nama = "Hardi Yanti" ;
$umur = "15" ;
$prodi = "Teknologi Informasi" ;
?>

<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<div class="container">
  <?php include 'includes/sidebar.php'; ?>

  <main class="content">
    <?php
    if (isset($_GET['page'])) {
      $page = $_GET['page'];

      switch ($page) {
        case 'user':
          include 'user.php';
          break;
        case 'setting':
          include 'setting.php';
          break;
        default:
          echo "<h2>Halaman tidak ditemukan!</h2>";
      }
    } else {
      echo '<h1>selamat datang Yantii di halamann</h1>';
    }
    ?>
  </main>
</div>

<?php include 'includes/footer.php'; ?>
