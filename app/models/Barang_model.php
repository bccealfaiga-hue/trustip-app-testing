<?php
class Barang_model{
    private $dbh;
    private $stmt;

    public function __construct()
    {
        // Data source name
        $dsn = 'mysql:host=localhost;dbname=phpmvc';

        try{
            $this->dbh = new PDO($dsn, 'root', '');
            // Tambahkan ini biar kalau error SQL kelihatan
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e){
            die($e->getMessage());
        }
    }

    public function getAllBarang()
    {
        // 1. Siapkan Query (Logika: Sembunyikan barang yang sudah dibeli)
        $query = "SELECT * FROM barang 
                  WHERE id_barang NOT IN (SELECT id_barang FROM pembelian)";
        
        // 2. Gunakan $this->dbh dan prepare (BUKAN $this->db)
        $this->stmt = $this->dbh->prepare($query);
        
        // 3. Eksekusi
        $this->stmt->execute();
        
        // 4. Ambil semua data (fetchAll)
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Fungsi untuk mencari barang berdasarkan keyword
    public function cariDataBarang()
    {
        $keyword = $_POST['keyword'];
        
        // Gunakan LIKE untuk mencari nama yang mirip (tidak harus persis)
        $query = "SELECT * FROM barang WHERE nama_barang LIKE :keyword";
        
        $this->stmt = $this->dbh->prepare($query);
        
        // Tambahkan tanda persen (%) di kiri kanan keyword untuk fitur "mengandung kata"
        $this->stmt->bindValue(':keyword', "%$keyword%");
        
        $this->stmt->execute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>