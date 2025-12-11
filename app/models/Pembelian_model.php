<?php
class Pembelian_model {
    private $dbh;
    private $stmt;

    public function __construct()
    {
        // Sesuaikan DB Name
        $dsn = 'mysql:host=localhost;dbname=phpmvc';

        try{
            $this->dbh = new PDO($dsn, 'root', '');
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e){
            die($e->getMessage());
        }
    }

    public function getAllPembelian()
    {
        // JOIN tabel agar nama barang muncul
        $query = "SELECT pembelian.*, barang.nama_barang 
                  FROM pembelian 
                  JOIN barang ON pembelian.id_barang = barang.id_barang
                  ORDER BY pembelian.id_pembelian DESC";
                  
        $this->stmt = $this->dbh->prepare($query);
        $this->stmt->execute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tambahPembelian($data, $file = [])
    {
        // PERBAIKAN: Hapus kata 'VALUES' yang ganda
        $query = "INSERT INTO pembelian 
                    (id_barang, total_harga, metode_pembayaran, alamat_pengiriman, status, tanggal_pembelian)
                  VALUES 
                    (:id_barang, :harga, :bank, :alamat, 'Sedang Dicek', NOW())";
        
        $this->stmt = $this->dbh->prepare($query);
        
        // BINDING DATA
        $this->stmt->bindValue(':id_barang', $data['id_barang']);
        $this->stmt->bindValue(':harga', $data['harga']);
        $this->stmt->bindValue(':bank', $data['bank']);
        $this->stmt->bindValue(':alamat', $data['alamat']);

        $this->stmt->execute();
        return $this->stmt->rowCount();
    }
}