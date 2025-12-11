<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman <?= $data['judul']; ?></title>
    
    <link rel="stylesheet" href="<?= BASEURL; ?>/css/bootstrap.min.css"> 
    <link rel="stylesheet" href="<?= BASEURL; ?>/css/style.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <script src="<?= BASEURL; ?>/js/bootstrap.bundle.min.js"></script>

    <style>
        /* Gradasi Biru Keren */
        .navbar-trustip {
            background: linear-gradient(90deg, #0052d4 0%, #4364f7 50%, #6fb1fc 100%);
            padding-top: 15px;
            padding-bottom: 15px;
        }
        
        /* Efek Menu saat didekati mouse */
        .nav-link { font-weight: 500; transition: 0.3s; }
        .nav-link:hover { transform: translateY(-2px); color: #fff !important; text-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        .nav-link.active { font-weight: 700; border-bottom: 2px solid rgba(255,255,255,0.7); }

        /* Kolom Pencarian Bulat */
        .form-search { border-radius: 50px 0 0 50px; border: none; padding-left: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .btn-search { border-radius: 0 50px 50px 0; background: #fff; color: #0052d4; border: none; font-weight: bold; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: 0.3s; }
        .btn-search:hover { background: #f0f0f0; color: #003bb3; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-trustip shadow sticky-top">
  <div class="container-fluid px-4">
    
    <a class="navbar-brand fw-bold fs-4 d-flex align-items-center" href="<?= BASEURL; ?>">
        <i class="bi bi-bag-heart-fill me-2 text-warning"></i> Trustip
    </a>
    
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      
      <div class="navbar-nav me-auto">
        <a class="nav-link <?= ($data['judul'] == 'Dashboard') ? 'active' : ''; ?>" href="<?= BASEURL; ?>/home">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>
        <a class="nav-link <?= ($data['judul'] == 'Keranjang') ? 'active' : ''; ?>" href="<?= BASEURL; ?>/keranjang">
            <i class="bi bi-cart4"></i> Keranjang
        </a>
        <a class="nav-link <?= ($data['judul'] == 'Riwayat Pembelian') ? 'active' : ''; ?>" href="<?= BASEURL; ?>/pembelian">
            <i class="bi bi-receipt-cutoff"></i> Transaksi
        </a>
      </div> 

      <form action="<?= BASEURL; ?>/dashboard/cari" method="post" class="d-flex mx-auto me-lg-5 pe-lg-5" role="search" style="width: 450px;"> 
        <input 
            class="form-control form-search" 
            type="search" 
            placeholder="Mau cari barang apa?" 
            name="keyword" 
            id="keyword" 
            autocomplete="off"
            value="<?= $data['keyword'] ?? ''; ?>" 
        >
        <button class="btn btn-search px-4" type="submit" id="tombolCari">
            <i class="bi bi-search"></i>
        </button>
      </form>

      <div class="navbar-nav ms-auto d-flex align-items-center">
        <?php if(isset($_SESSION['login'])) : ?>
            
            <span class="text-white fw-bold me-3 d-none d-lg-block">
                👋 Hai, <?= explode(' ', $_SESSION['nama_lengkap'])[0]; ?>
            </span>

            <a href="<?= BASEURL; ?>/login/logout" 
               class="btn btn-light text-danger fw-bold rounded-pill px-4 shadow-sm"
               onclick="return confirm('Yakin ingin keluar?');">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>

        <?php else : ?>
            
            <a href="<?= BASEURL; ?>/login" class="btn btn-light text-primary fw-bold rounded-pill px-4 shadow-sm">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </a>

        <?php endif; ?>
      </div>

    </div>
  </div>
</nav>