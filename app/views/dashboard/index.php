<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
    /* 1. Styling Carousel */
    .hero-carousel {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    /* 2. Styling Card Produk */
    .product-card {
        transition: all 0.3s ease;
        border: none;
        background: #fff;
    }
    .product-card:hover {
        transform: translateY(-5px); 
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    .card-img-wrapper {
        height: 250px; 
        overflow: hidden;
        position: relative;
    }
    .card-img-top {
        height: 100%;
        width: 100%;
        object-fit: cover; 
        transition: transform 0.5s;
    }
    .product-card:hover .card-img-top {
        transform: scale(1.05); 
    }
    
    /* 3. Badge Status */
    .badge-float {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(255, 255, 255, 0.9);
        color: #0d6efd;
        font-weight: bold;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
</style>

<div class="container mt-4 mb-5">
  <div id="carouselExampleCaptions" class="carousel slide hero-carousel" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"></button>
    </div>
    
    <div class="carousel-inner">
      
      <div class="carousel-item active" data-bs-interval="3000">
        <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
             class="d-block w-100" style="height: 400px; object-fit: cover; filter: brightness(0.6);" alt="Promo">
        <div class="carousel-caption d-none d-md-block text-start">
            <h2 class="fw-bold text-warning display-5">FLASH SALE TOKO</h2>
            <p class="lead">Diskon besar untuk semua kategori barang hari ini.</p>
        </div>
      </div>

      <div class="carousel-item" data-bs-interval="3000">
        <img src="https://images.unsplash.com/photo-1556911220-e15b29be8c8f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
             class="d-block w-100" style="height: 400px; object-fit: cover; filter: brightness(0.6);" alt="Elektronik">
        <div class="carousel-caption d-none d-md-block text-start">
            <h2 class="fw-bold display-5">ELEKTRONIK & GADGET</h2>
            <p class="lead">Kulkas, Kipas, hingga Blender kondisi prima harga miring.</p>
        </div>
      </div>

      <div class="carousel-item" data-bs-interval="3000">
        <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" 
             class="d-block w-100" style="height: 400px; object-fit: cover; filter: brightness(0.6);" alt="Fashion">
        <div class="carousel-caption d-none d-md-block text-start">
            <h2 class="fw-bold display-5">FASHION BRANDED</h2>
            <p class="lead">Tampil gaya dengan koleksi thrift pilihan.</p>
        </div>
      </div>

    </div>
    
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
    </button>
  </div>
</div>

<div class="container mt-4 mb-5">
    
    <div class="d-flex align-items-center mb-4">
        <h3 class="fw-bold mb-0"><i class="bi bi-fire text-danger"></i> Rekomendasi Pilihan</h3>
        <hr class="flex-grow-1 ms-3">
    </div>

    <div class="row">

        <?php if(empty($data['barang'])) : ?>
            <div class="col-12 text-center py-5">
                <div class="py-5 bg-light rounded-4">
                    <i class="bi bi-search display-1 text-muted opacity-50"></i>
                    <h4 class="mt-3 text-muted">Barang tidak ditemukan.</h4>
                    <p class="text-muted">Coba kata kunci lain atau kembali ke awal.</p>
                    <a href="<?= BASEURL; ?>/home" class="btn btn-outline-primary rounded-pill px-4 mt-2">Lihat Semua Barang</a>
                </div>
            </div>
        <?php else : ?>

            <?php foreach($data['barang'] as $barang) : ?>
            
            <div class="col-md-3 mb-4 d-flex align-items-stretch">
                <div class="card product-card shadow-sm w-100 rounded-4 overflow-hidden">

                    <div class="card-img-wrapper">
                        <img src="<?= $barang['link_gambar']; ?>" class="card-img-top" alt="<?= $barang['nama_barang']; ?>">
                        <span class="badge-float shadow-sm">
                            <i class="bi bi-geo-alt-fill"></i> <?= $barang['asal_barang']; ?>
                        </span>
                    </div>

                    <div class="card-body d-flex flex-column p-3">
                        <h5 class="card-title fw-bold text-dark mb-1 text-truncate" title="<?= $barang['nama_barang']; ?>">
                            <?= $barang['nama_barang']; ?>
                        </h5>
                        
                        <h5 class="text-primary fw-bold mb-3">
                            Rp<?= number_format($barang['harga'], 0, ',', '.'); ?>
                        </h5>

                        <button class="btn btn-outline-primary w-100 mt-auto rounded-pill fw-bold"
                            data-bs-toggle="modal"
                            data-bs-target="#modalBarang<?= $barang['id_barang']; ?>">
                            <i class="bi bi-bag-plus"></i> Lihat Detail
                        </button>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalBarang<?= $barang['id_barang']; ?>" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered"> 
                    <div class="modal-content rounded-4 border-0 shadow-lg">
                        
                        <div class="modal-header border-bottom-0">
                            <h5 class="modal-title fw-bold">Detail Produk</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body p-0">
                            <div class="row g-0">
                                <div class="col-md-6 bg-light d-flex align-items-center justify-content-center">
                                    <img src="<?= $barang['link_gambar']; ?>" class="img-fluid" style="max-height: 400px; object-fit: contain;">
                                </div>

                                <div class="col-md-6 p-4">
                                    <span class="badge bg-warning text-dark mb-2">Thrift Quality</span>
                                    <h3 class="fw-bold mb-3"><?= $barang['nama_barang']; ?></h3>
                                    
                                    <h2 class="text-primary fw-bold mb-4">
                                        Rp<?= number_format($barang['harga'], 0, ',', '.'); ?>
                                    </h2>

                                    <div class="mb-4">
                                        <h6 class="fw-bold text-muted text-uppercase small">Kondisi Barang</h6>
                                        <ul class="list-unstyled mt-2">
                                            <li class="mb-2 text-success">
                                                <i class="bi bi-check-circle-fill me-2"></i> 
                                                <strong>Kelebihan:</strong> <?= $barang['kelebihan']; ?>
                                            </li>
                                            <li class="mb-2 text-danger">
                                                <i class="bi bi-exclamation-circle-fill me-2"></i> 
                                                <strong>Kekurangan:</strong> <?= $barang['minus']; ?>
                                            </li>
                                            <li class="text-secondary">
                                                <i class="bi bi-geo-alt-fill me-2"></i> 
                                                <strong>Asal:</strong> <?= $barang['asal_barang']; ?>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="d-grid gap-2">
                                        <a href="<?= BASEURL; ?>/keranjang/tambah/<?= $barang['id_barang']; ?>" 
                                           class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm">
                                           <i class="bi bi-cart-plus-fill me-2"></i> Masukkan Keranjang
                                        </a>
                                        <button class="btn btn-light rounded-pill text-muted" data-bs-dismiss="modal">
                                            Kembali
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>

            <?php endforeach; ?>
            
        <?php endif; ?>

    </div>
</div>