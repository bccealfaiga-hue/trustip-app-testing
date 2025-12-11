<?php

class Keranjang_model {
    private $dbh;
    private $stmt;

    public function __construct()
    {
        // Konfigurasi Database (Sesuaikan kalau password XAMPP kamu bukan kosong)
        $dsn = 'mysql:host=localhost;dbname=phpmvc';

        try {
            $this->dbh = new PDO($dsn, 'root', '');
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Tambahan biar kalau error ketahuan
        } catch(PDOException $e) {
            die($e->getMessage());
        }
    }

    public function getAllKeranjang()
    {
        // Query ini sudah BENAR (mengambil data gabungan Keranjang + Barang)
        $query = "SELECT keranjang.id_keranjang, 
                         keranjang.id_barang, 
                         keranjang.jumlah,
                         barang.nama_barang, 
                         barang.harga, 
                         barang.minus, 
                         barang.link_gambar, 
                         barang.kelebihan, 
                         barang.asal_barang
                  FROM keranjang 
                  JOIN barang ON keranjang.id_barang = barang.id_barang";
                  
        $this->stmt = $this->dbh->prepare($query);
        $this->stmt->execute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tambahKeKeranjang($id_barang)
    {
        // Cek apakah barang sudah ada biar tidak duplikat
        if ($this->cekBarang($id_barang) > 0) {
            return 0; // Gagal (barang sudah ada)
        }

        $query = "INSERT INTO keranjang (id_barang, jumlah) VALUES (:id_barang, 1)";
        $this->stmt = $this->dbh->prepare($query);
        $this->stmt->bindValue(':id_barang', $id_barang);
        $this->stmt->execute();

        return $this->stmt->rowCount();
    }

    public function cekBarang($id_barang)
    {
        $query = "SELECT * FROM keranjang WHERE id_barang = :id_barang";
        $this->stmt = $this->dbh->prepare($query);
        $this->stmt->bindValue(':id_barang', $id_barang);
        $this->stmt->execute();

        return $this->stmt->rowCount();
    }

    public function hapusKeranjang($id)
    {
        $query = "DELETE FROM keranjang WHERE id_keranjang = :id";
        $this->stmt = $this->dbh->prepare($query);
        $this->stmt->bindValue(':id', $id);
        $this->stmt->execute();
        
        // SAYA UBAH SEDIKIT DISINI:
        // Mengembalikan rowCount agar Controller bisa mengecek if(hapus > 0)
        return $this->stmt->rowCount();
    }

        public function hapusItemKeranjang($id_barang)
    {
        // 1. Siapkan Query
        $query = "DELETE FROM keranjang WHERE id_barang = :id_barang";
        
        // 2. Gunakan $this->dbh dan prepare (sesuai codingan kakak)
        $this->stmt = $this->dbh->prepare($query);
        
        // 3. Gunakan bindValue
        $this->stmt->bindValue(':id_barang', $id_barang);
        
        // 4. Eksekusi
        $this->stmt->execute();
        
        // 5. Kembalikan jumlah baris yang terhapus
        return $this->stmt->rowCount();
    }
}