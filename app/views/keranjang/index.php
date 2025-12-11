<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
    /* CSS Card Keranjang */
    .card-cart {
        transition: transform 0.2s, box-shadow 0.2s;
        border: 1px solid #f0f0f0;
    }
    .card-cart:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
        border-color: #0d6efd;
    }
    .img-cart {
        height: 160px; 
        width: 100%; 
        object-fit: cover;
        border-radius: 10px;
    }
    .price-tag {
        font-size: 1.5rem; /* Harga diperbesar sedikit */
        color: #198754; 
    }
    /* Animasi Centang Sukses */
    .success-animation { margin-bottom: 20px; }
    .checkmark { width: 80px; height: 80px; border-radius: 50%; display: block; stroke-width: 2; stroke: #198754; stroke-miterlimit: 10; margin: 0 auto; box-shadow: inset 0px 0px 0px #198754; animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both; }
    .checkmark__circle { stroke-dasharray: 166; stroke-dashoffset: 166; stroke-width: 2; stroke-miterlimit: 10; stroke: #198754; fill: #fff; animation: stroke .6s cubic-bezier(0.65, 0, 0.45, 1) forwards; }
    .checkmark__check { transform-origin: 50% 50%; stroke-dasharray: 48; stroke-dashoffset: 48; animation: stroke .3s cubic-bezier(0.65, 0, 0.45, 1) .8s forwards; }
    @keyframes stroke { 100% { stroke-dashoffset: 0; } }
    @keyframes scale { 0%, 100% { transform: none; } 50% { transform: scale3d(1.1, 1.1, 1); } }
    @keyframes fill { 100% { box-shadow: inset 0px 0px 0px 30px #198754; } }
</style>

<div class="container mt-5 mb-5" style="max-width: 900px;">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">🛒 Keranjang Belanja</h3>
        <a href="<?= BASEURL; ?>/home" class="btn btn-outline-secondary btn-sm">Lanjut Belanja</a>
    </div>

    <?php if(empty($data['keranjang'])) : ?>
        <div class="text-center py-5 bg-light rounded-4 border">
            <i class="bi bi-cart-x display-1 text-muted"></i>
            <h4 class="mt-3 text-muted">Keranjangmu kosong.</h4>
            <p class="text-muted">Barang thrift unik menunggumu!</p>
            <a href="<?= BASEURL; ?>/home" class="btn btn-primary mt-3 px-4">Mulai Berburu Barang</a>
        </div>
    <?php else : ?>

        <?php foreach($data['keranjang'] as $barang) : ?>
        <div class="card card-cart shadow-sm rounded-4 mb-4 overflow-hidden">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    
                    <div class="col-md-3 mb-3 mb-md-0">
                        <img src="<?= $barang['link_gambar']; ?>" 
                             class="img-cart shadow-sm" 
                             alt="<?= $barang['nama_barang']; ?>">
                    </div>

                    <div class="col-md-6 mb-3 mb-md-0 border-end-md">
                        <h5 class="fw-bold text-dark mb-1"><?= $barang['nama_barang']; ?></h5>
                        
                        <div class="text-muted small mb-2">
                            <i class="bi bi-geo-alt-fill text-danger"></i> Asal: <?= $barang['asal_barang'] ?? '-'; ?>
                        </div>

                        <div class="mb-2">
                            <span class="badge bg-light text-dark border"><i class="bi bi-plus-circle"></i> <?= substr($barang['kelebihan'], 0, 25); ?>...</span>
                            <span class="badge bg-light text-dark border"><i class="bi bi-dash-circle"></i> <?= substr(($barang['minus'] ?? '-'), 0, 20); ?></span>
                        </div>
                    </div>

                    <div class="col-md-3 text-md-end text-center">
                        <small class="text-muted d-block mb-1">Harga</small>
                        
                        <div class="price-tag fw-bold mb-3">
                            Rp<?= number_format($barang['harga'], 0, ',', '.'); ?>
                        </div>

                        <div class="d-grid gap-2 d-md-block">
                            <button type="button" class="btn btn-primary fw-bold beli-btn shadow-sm"
                                data-id="<?= $barang['id_barang']; ?>"
                                data-nama="<?= $barang['nama_barang']; ?>"
                                data-harga="<?= $barang['harga']; ?>"
                                data-bs-toggle="modal" data-bs-target="#modalPembayaran">
                                <i class="bi bi-bag-check-fill"></i> Beli
                            </button>

                            <a href="<?= BASEURL; ?>/Keranjang/hapus/<?= $barang['id_keranjang']; ?>" 
                               class="btn btn-outline-danger"
                               data-bs-toggle="tooltip" title="Hapus dari keranjang"
                               onclick="return confirm('Hapus barang ini?');">
                               <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <?php endforeach; ?>

    <?php endif; ?>

</div>

<div class="modal fade" id="modalPembayaran" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content rounded-4 border-0 shadow-lg">
      <div class="modal-header bg-primary text-white rounded-top-4">
        <h5 class="modal-title fw-bold"><i class="bi bi-wallet2"></i> Pembayaran (1/2)</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        
        <div class="alert alert-light border text-center mb-4">
            <small class="text-muted d-block">Barang yang akan dibeli:</small>
            <strong id="display-nama-barang" class="fs-5 text-primary"></strong>
        </div>

        <form id="form-step-1">
            <input type="hidden" id="input-id-barang">
            <input type="hidden" id="input-harga-asli">

            <div class="form-floating mb-3">
                <select class="form-select" id="input-bank">
                    <option value="" selected disabled>Pilih opsi...</option>
                    <option value="BCA">Bank BCA (Transfer)</option>
                    <option value="BRI">Bank BRI (Transfer)</option>
                    <option value="Dana">E-Wallet Dana</option>
                    <option value="COD">COD (Bayar di Tempat)</option>
                </select>
                <label for="input-bank">Metode Pembayaran</label>
            </div>

            <div class="form-floating">
                <textarea class="form-control" id="input-alamat" style="height: 100px" placeholder="Alamat"></textarea>
                <label for="input-alamat">Alamat Lengkap Pengiriman</label>
            </div>
        </form>

      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-primary w-100 rounded-pill py-2 fw-bold" id="btn-lanjut-step-2">
            Lanjut ke Rincian <i class="bi bi-arrow-right"></i>
        </button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalLangkah2" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog">
    <div class="modal-content rounded-4 border-0 shadow-lg">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title fw-bold">Ringkasan Pesanan</h5>
        <button type="button" class="btn btn-sm btn-outline-secondary ms-auto rounded-pill px-3" id="btn-kembali-step-1">Edit</button>
      </div>
      <div class="modal-body p-4">
        
        <div class="bg-light p-3 rounded-3 border border-dashed">
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Metode Bayar</span>
                <span class="fw-bold" id="review-bank">-</span>
            </div>
            <div class="mb-3">
                <span class="text-muted d-block mb-1">Alamat Kirim</span>
                <p class="mb-0 small fw-bold text-dark" id="review-alamat" style="line-height: 1.4;">-</p>
            </div>
            <hr class="my-2">
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold">Total Tagihan</span>
                <span class="fs-4 fw-bold text-success" id="review-harga">Rp 0</span>
            </div>
        </div>

        <div class="alert alert-warning d-flex align-items-center mt-3 small mb-0">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
            <div>Barang Thrift: Cek kembali sebelum membayar.</div>
        </div>

      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-success w-100 rounded-pill py-2 fw-bold shadow" id="btn-final-bayar">
            <i class="bi bi-lock-fill"></i> Bayar Sekarang
        </button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalSukses" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered text-center">
    <div class="modal-content rounded-4 border-0">
      <div class="modal-body p-5">
        
        <div class="success-animation">
            <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52"><circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none" /><path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8" /></svg>
        </div>

        <h3 class="fw-bold text-dark mb-2">Pembayaran Berhasil!</h3>
        <p class="text-muted mb-4">Terima kasih, barang akan segera kami kirim.</p>

        <a href="<?= BASEURL; ?>/pembelian/index" class="btn btn-outline-success rounded-pill px-4">
            Lihat Status Pembelian
        </a>

      </div>
    </div>
  </div>
</div>