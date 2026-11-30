<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <link rel="icon" href="{{ asset('favicon.ico') }}" />
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
  <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title')</title>
</head>

<body>
  @include('partials.sidebar')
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
      @if (session('error'))
        <p class="error" role="alert">{{ session('error') }}</p>
      @endif
      @if (session('success'))
        <p class="success" role="status">{{ session('success') }}</p>
      @endif
      @yield('content')
    </div>
  </section>

  <script>
    const sidebar = document.querySelector('.sidebar');
    const sidebarButton = document.querySelector('.sidebarBtn');

    if (sidebar && sidebarButton) {
      sidebarButton.addEventListener('click', () => {
        sidebar.classList.toggle('active');
        sidebarButton.classList.toggle('bx-menu-alt-right');
        sidebarButton.classList.toggle('bx-menu');
      });
    }

    function showDetails(button) {
      const details = button.dataset;
      alert(`Tanggal: ${details.tanggal}\nNama: ${details.nama}\nKategori: ${details.kategori}\nHarga: ${details.harga}\nNomor HP: ${details.nomorhp}\nAlamat: ${details.alamat}\nStatus: ${details.status}`);
    }
  </script>
</body>

</html>
