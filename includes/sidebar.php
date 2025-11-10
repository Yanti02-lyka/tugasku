<aside class="sidebar">
  <?php
    // Cek halaman aktif berdasarkan parameter ?page
    $current_page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
  ?>
  <ul>
    <li class="<?= $current_page == 'dashboard' ? 'active' : '' ?>">
      <a href="index.php">🏠 Dashboard</a>
    </li>
    <li class="<?= $current_page == 'user' ? 'active' : '' ?>">
      <a href="index.php?page=user">👤 Users</a>
    </li>
    <li class="<?= $current_page == 'setting' ? 'active' : '' ?>">
      <a href="index.php?page=setting">⚙️ Settings</a>
    </li>
  </ul>
</aside>
