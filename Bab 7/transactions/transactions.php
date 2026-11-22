<?php
/** @var mysqli $koneksi */
session_start();
if (empty($_SESSION['username'])) {
   header('location:../login.php');
   exit;
}
include '../koneksi.php';

$result = mysqli_query($koneksi, "SELECT * FROM tb_transaction");

// helper kecil biar output aman dari XSS
function e($value)
{
   return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8" />
   <link rel="icon" href="../assets/icon.png" />
   <link rel="stylesheet" href="../css/admin.css" />
   <!-- Boxicons CDN Link -->
   <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>Catshop Admin | Transaction</title>
</head>

<body>
   <div class="sidebar">
      <div class="logo-details">
         <i class="bx bx-category"></i>
         <span class="logo_name">CatShop</span>
      </div>
      <ul class="nav-links">
         <li>
            <a href="../admin.php">
               <i class="bx bx-grid-alt"></i>
               <span class="links_name">Dashboard</span>
            </a>
         </li>
         <li>
            <a href="../categories/categories.php">
               <i class="bx bx-box"></i>
               <span class="links_name">Categories</span>
            </a>
         </li>
         <li>
            <a href="transactions.php" class="active">
               <i class="bx bx-list-ul"></i>
               <span class="links_name">Transaction</span>
            </a>
         </li>
         <li>
            <a href="../logout.php">
               <i class="bx bx-log-out"></i>
               <span class="links_name">Log out</span>
            </a>
         </li>
      </ul>
   </div>

   <section class="home-section">
      <nav>
         <div class="sidebar-button">
            <i class="bx bx-menu sidebarBtn"></i>
         </div>
         <div class="profile-details">
            <span class="admin_name">Catshop Admin</span>
         </div>
      </nav>

      <div class="home-content">
         <h3>Transaction</h3>
         <a href="transaction-cetak.php" target="_blank" class="btn_detail" style="text-decoration:none; display:inline-block; margin-bottom:10px;">Cetak PDF</a>
         <table class="table-data">
            <thead>
               <tr>
                  <th>Tanggal</th>
                  <th>Nama</th>
                  <th>Kategori</th>
                  <th>Harga</th>
                  <th>Status</th>
                  <th>Action</th>
               </tr>
            </thead>
            <tbody>
               <?php if (mysqli_num_rows($result) == 0) : ?>
                  <tr>
                     <td colspan="6" style="color: red;">Data Kosong</td>
                  </tr>
               <?php endif; ?>

               <?php while ($data = mysqli_fetch_assoc($result)) : ?>
                  <tr>
                     <td><?= e($data['tanggal']) ?></td>
                     <td><?= e($data['nama']) ?></td>
                     <td><?= e($data['jenis']) ?></td>
                     <td><?= e($data['harga']) ?></td>
                     <td><p class="success"><?= e($data['status']) ?></p></td>
                     <td>
                        <button class="btn_detail"
                           data-tanggal="<?= e($data['tanggal']) ?>"
                           data-nama="<?= e($data['nama']) ?>"
                           data-kategori="<?= e($data['jenis']) ?>"
                           data-harga="<?= e($data['harga']) ?>"
                           data-status="<?= e($data['status']) ?>"
                           data-nomorhp="<?= e($data['nomor_hp']) ?>">Detail</button>
                     </td>
                  </tr>
               <?php endwhile; ?>
            </tbody>
         </table>
      </div>
   </section>

   <script>
      let sidebar = document.querySelector(".sidebar");
      let sidebarBtn = document.querySelector(".sidebarBtn");
      sidebarBtn.onclick = function() {
         sidebar.classList.toggle("active");
         if (sidebar.classList.contains("active")) {
            sidebarBtn.classList.replace("bx-menu", "bx-menu-alt-right");
         } else sidebarBtn.classList.replace("bx-menu-alt-right", "bx-menu");
      };

      // satu handler untuk semua tombol Detail, data diambil dari atribut data-*
      document.querySelectorAll(".btn_detail").forEach(function(btn) {
         btn.addEventListener("click", function() {
            const d = btn.dataset;
            alert(
               `Tanggal: ${d.tanggal}\nNama: ${d.nama}\nKategori: ${d.kategori}\nHarga: ${d.harga}\nNomor HP: ${d.nomorhp}\nStatus: ${d.status}`
            );
         });
      });
   </script>
</body>

</html>