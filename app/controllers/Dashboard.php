<?php
//ini default
class Dashboard extends Controller {
    
    public function index()
    {
        $data['judul'] = 'Dashboard';
        $data['barang'] = $this->model('Barang_model')->getAllBarang();
        $this->view('templates/header', $data);
        $this->view('dashboard/index',  $data);
        $this->view('templates/footer');
}
    public function cari()
        {
            // 1. Cek jika kolom pencarian kosong, kembalikan ke Dashboard awal
            if (empty($_POST['keyword'])) {
                header('Location: ' . BASEURL . '/home');
                exit;
            }

            $data['judul'] = 'Daftar Barang';
            
            // 2. Ambil data pencarian dari Model
            $data['barang'] = $this->model('Barang_model')->cariDataBarang();
            
            // 3. TAMBAHAN PENTING: Kirim balik keyword ke View agar input tidak hilang
            $data['keyword'] = $_POST['keyword']; 
            
            $this->view('templates/header', $data);
            $this->view('dashboard/index', $data);
            $this->view('templates/footer');
        }
}
     

?>