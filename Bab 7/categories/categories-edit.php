<?php
session_start();
if (empty($_SESSION['username'])) {
    header('location:../login.php');
    exit;
}
include '../koneksi.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('Tidak ada ID yang Terdeteksi'); window.location = 'categories.php';</script>";
    exit;
}

$id = (int) $_GET['id'];
$result = mysqli_query($koneksi, "SELECT * FROM tb_categories WHERE id = $id");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan'); window.location = 'categories.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <link rel="icon" href="../assets/icon.png" />
    <link rel="stylesheet" href="../css/admin.css" />
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Catshop Admin | Categories Edit</title>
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
                <a href="../categories/categories.php" class="active">
                    <i class="bx bx-box"></i>
                    <span class="links_name">Categories</span>
                </a>
            </li>
            <li>
                <a href="../Bab 7/transactions/transactions.php">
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
            <h3>Edit Categories</h3>
            <div class="form-login">
                <form action="categories-proses.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= $data['id'] ?>">
                    <input type="hidden" name="photoLama" value="<?= htmlspecialchars($data['photo']) ?>">

                    <label for="categories">Categories</label>
                    <input class="input" type="text" name="categories" id="categories"
                        placeholder="Categories" value="<?= htmlspecialchars($data['categories']) ?>" />

                    <label for="price">Price</label>
                    <input class="input" type="text" name="price" id="price"
                        placeholder="Price" value="<?= htmlspecialchars($data['price']) ?>" />

                    <label for="description">Description</label>
                    <input class="input" type="text" name="description" id="description"
                        placeholder="Description" value="<?= htmlspecialchars($data['description']) ?>" />

                    <label for="photo">Photo</label>
                    <img src="../img_categories/<?= htmlspecialchars($data['photo']) ?>" alt="" width="200px">
                    <input type="file" name="photo" id="photo" style="margin-bottom: 20px" />

                    <button type="submit" class="btn btn-simpan" name="edit">Edit</button>
                </form>
            </div>
        </div>
    </section>
    <script>
        let sidebar = document.querySelector(".sidebar");
        let sidebarBtn = document.querySelector(".sidebarBtn");
        sidebarBtn.onclick = function () {
            sidebar.classList.toggle("active");
            if (sidebar.classList.contains("active")) {
                sidebarBtn.classList.replace("bx-menu", "bx-menu-alt-right");
            } else sidebarBtn.classList.replace("bx-menu-alt-right", "bx-menu");
        };
    </script>
</body>
</html>