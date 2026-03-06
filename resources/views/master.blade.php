<!DOCTYPE html>
<html lang='en'>

<head>
  <title>@yield('title')</title>
  <meta charset='utf-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1'>
  <link href='{{asset("css/bootstrap.min.css")}}' rel='stylesheet'>
  <script src='{{asset("js/bootstrap.bundle.min.js")}}'></script>
</head>

<body>
  <nav class="navbar navbar-expand-sm bg-light border">
    <div class="container-fluid">
      <ul class="navbar-nav">

        <li class="nav-item">
          <a class="nav-link text-dark fw-bold" href="/home">HOME</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-dark fw-bold" href="#" role="button" data-bs-toggle="dropdown">
            DATA
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/laptop">Data Laptop</a></li>
             <li><a class="dropdown-item" href="/detillaptop">Detil Laptop</a></li>
            <li><a class="dropdown-item" href="/pelanggan">Data Pelanggan</a></li>
            <li><a class="dropdown-item" href="/penjualan">Data Penjualan</a></li>
            <li><a class="dropdown-item" href="/detilpenjualan"> Detil Penjualan</a></li>
            <li><a class="dropdown-item" href="/retur">Retur</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-dark fw-bold" href="#" role="button" data-bs-toggle="dropdown">
            LAPORAN
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="/lap1">Laporan Penjualan</a></li>
            <li><a class="dropdown-item" href="/lap2">Laporan Retur</a></li>
            <li><a class="dropdown-item" href="/lap3">Rekap Per Total Harga (TOP 3)</a></li>
            <li><a class="dropdown-item" href="/lap4">Rekap Penjualan Terbanyak Berdasarkan Merk</a></li>
            <li><a class="dropdown-item" href="/lap5">Rekap Per Tanggal</a></li>
          </ul>
        </li>

      </ul>
    </div>
  </nav>


  @yield('content')

  <footer class="bg-dark py-4 text-white mt-4">
    <div class="container text-center">
      <small class="text-center">Sistem Informasi Penjualan Laptop
        <BR>Rumah Laptop</small>
    </div>
  </footer>
</body>

</html>