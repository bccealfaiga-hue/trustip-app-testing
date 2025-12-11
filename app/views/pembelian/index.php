<div class="container mt-4" style="max-width: 800px;">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">📦 Riwayat Belanja</h3>
        <a href="<?= BASEURL; ?>/home" class="btn btn-outline-secondary btn-sm">Kembali Belanja</a>
    </div>

    <?php if(empty($data['pembelian'])): ?>
        
        <div class="alert alert-light text-center py-5 shadow-sm border-0">
            <h4 class="text-muted">Belum ada transaksi</h4>
            <p>Yuk, mulai belanja barang-barang menarik!</p>
            <a href="<?= BASEURL; ?>/home" class="btn btn-primary">Cari Barang</a>
        </div>

    <?php else: ?>

        <div class="list-group">
            <?php foreach($data['pembelian'] as $row) : ?>
                
                <?php 
                    $badgeWarna = 'bg-secondary';
                    $iconStatus = '🕒'; 
                    
                    switch($row['status']) {
                        case 'Sedang Dicek': 
                            $badgeWarna = 'bg-warning text-dark'; 
                            $iconStatus = '⏳';
                            break;
                        case 'Dikemas':      
                            $badgeWarna = 'bg-info text-dark'; 
                            $iconStatus = '📦';
                            break;
                        case 'Dikirim':      
                            $badgeWarna = 'bg-primary'; 
                            $iconStatus = '🚚';
                            break;
                        case 'Selesai':      
                            $badgeWarna = 'bg-success'; 
                            $iconStatus = '✅';
                            break;
                    }
                ?>

                <div class="card mb-3 border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            
                            <div class="col-md-3 border-end-md mb-3 mb-md-0">
                                <small class="text-muted d-block">Tanggal Transaksi</small>
                                <span class="fw-bold text-dark">
                                    <?= date('d M Y', strtotime($row['tanggal_pembelian'])); ?>
                                </span>
                                <br>
                                <small class="text-muted" style="font-size: 0.8rem;">
                                    Jam: <?= date('H:i', strtotime($row['tanggal_pembelian'])); ?>
                                </small>
                            </div>

                            <div class="col-md-5 mb-3 mb-md-0">
                                <h5 class="fw-bold mb-1 text-primary">
                                    <?= $row['nama_barang'] ?? 'Item #' . $row['id_barang']; ?>
                                </h5>
                                <div class="mt-2">
                                    <span class="badge rounded-pill <?= $badgeWarna; ?> px-3 py-2">
                                        <?= $iconStatus; ?> <?= $row['status']; ?>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-4 text-md-end">
                                <small class="text-muted">Total Bayar</small>
                                <h4 class="fw-bold text-success">
                                    Rp<?= number_format($row['total_harga'], 0, ',', '.'); ?>
                                </h4>
                            </div>

                        </div>
                    </div>
                </div>

            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</div>