<?php
class Pembelian extends Controller{

    // halaman daftar pembelian (tracking)
    public function index()
    {
        $data['judul'] = 'Daftar Pembelian';
        $data['pembelian'] = $this->model('Pembelian_model')->getAllPembelian();

        $this->view('templates/header', $data);
        $this->view('pembelian/index', $data);
        $this->view('templates/footer');
    }

    // halaman checkout by id barang
    public function checkout($id_barang)
    {
        $data['judul'] = 'Checkout Pembelian';
        $data['barang'] = $this->model('Barang_model')->getBarangById($id_barang);

        $this->view('templates/header', $data);
        $this->view('pembelian/checkout', $data);
        $this->view('templates/footer');
    }

    // proses simpan ke database
    public function proses()
    {
        if ($this->model('Pembelian_model')->tambahPembelian($_POST, $_FILES) > 0) {

            // hapus otomatis dari keranjang
            $this->model('Keranjang_model')->hapusItemKeranjang($_POST['id_barang']);

            // redirect ke halaman "berhasil"
            header('Location: ' . BASEURL . '/pembelian/berhasil');
            exit;
        } else {
            echo "Gagal menyimpan pembayaran.";
        }
    }

    // halaman popup success
    public function berhasil()
    {
        $data['judul'] = "Pembayaran Berhasil";
        $this->view('templates/header', $data);
        $this->view('pembelian/berhasil');
        $this->view('templates/footer');
    }

    public function proses_ajax()
    {
        // Cek post data
        if (empty($_POST)) {
            echo json_encode(['status' => 'error', 'pesan' => 'Data kosong']);
            exit;
        }

        // TAMBAHKAN '[]' (Array Kosong) SEBAGAI PARAMETER KEDUA
        // Agar sesuai dengan permintaan Model: tambahPembelian($data, $file)
       // Tambahkan tanda kurung siku [] sebagai parameter kedua (pengganti $_FILES)
if( $this->model('Pembelian_model')->tambahPembelian($_POST, []) > 0 ) {
            
            $id_barang = $_POST['id_barang'];
            $this->model('Keranjang_model')->hapusItemKeranjang($id_barang);

            echo json_encode(['status' => 'sukses']);
            exit;
        } else {
            echo json_encode(['status' => 'gagal', 'pesan' => 'Database Insert Gagal']);
            exit;
        }
    }


}
?>
