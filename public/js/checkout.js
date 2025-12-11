document.addEventListener("DOMContentLoaded", function() {

    // --- KONFIGURASI ---
    const URL_PROSES = (typeof BASEURL !== 'undefined' ? BASEURL : '') + '/pembelian/proses_ajax';

    // Variabel Penampung Sementara
    let dataTransaksi = {
        id_barang: '',
        harga: 0,
        bank: '',
        alamat: ''
    };

    // Ambil Elemen Modal
    const modalPembayaranEl = document.getElementById('modalPembayaran');
    const modalLangkah2El = document.getElementById('modalLangkah2');
    const modalSuksesEl = document.getElementById('modalSukses');

    // Cek Library Bootstrap
    if (typeof bootstrap === 'undefined') {
        console.error("Bootstrap JS belum dimuat!");
        return;
    }

    const modal1 = new bootstrap.Modal(modalPembayaranEl);
    const modal2 = new bootstrap.Modal(modalLangkah2El);
    const modal3 = new bootstrap.Modal(modalSuksesEl);

    // 1. SAAT TOMBOL "BELI" DIKLIK -> BUKA MODAL 1
    modalPembayaranEl.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget; 
        
        const id = button.getAttribute('data-id');
        const nama = button.getAttribute('data-nama');
        const harga = button.getAttribute('data-harga');

        document.getElementById('input-bank').value = "";
        document.getElementById('input-alamat').value = "";

        modalPembayaranEl.querySelector('#display-nama-barang').textContent = nama;
        modalPembayaranEl.querySelector('#input-id-barang').value = id;
        modalPembayaranEl.querySelector('#input-harga-asli').value = harga;
    });

    // 2. DARI MODAL 1 -> LANJUT KE RINCIAN
    const btnLanjut = document.getElementById('btn-lanjut-step-2');
    if (btnLanjut) {
        btnLanjut.addEventListener('click', function() {
            const bank = document.getElementById('input-bank').value;
            const alamat = document.getElementById('input-alamat').value;
            const harga = document.getElementById('input-harga-asli').value;

            if (bank === "" || alamat === "") {
                alert("Mohon lengkapi Metode Pembayaran dan Alamat!");
                return;
            }

            dataTransaksi.id_barang = document.getElementById('input-id-barang').value;
            dataTransaksi.harga = harga;
            dataTransaksi.bank = bank;
            dataTransaksi.alamat = alamat;

            document.getElementById('review-bank').textContent = bank;
            document.getElementById('review-alamat').textContent = alamat;

            try {
                const hargaFmt = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(harga);
                document.getElementById('review-harga').textContent = hargaFmt;
            } catch (e) {
                document.getElementById('review-harga').textContent = "Rp " + harga;
            }

            modal1.hide();
            modal2.show();
        });
    }

    // 3. TOMBOL KEMBALI
    const btnKembali = document.getElementById('btn-kembali-step-1');
    if (btnKembali) {
        btnKembali.addEventListener('click', function() {
            modal2.hide();
            modal1.show();
        });
    }

    // 4. FINAL: BAYAR SEKARANG
    const btnBayar = document.getElementById('btn-final-bayar');
    if (btnBayar) {
        btnBayar.addEventListener('click', function() {
            const btn = this;
            
            // Efek Loading
            btn.textContent = 'Memproses...';
            btn.disabled = true;

            let formData = new FormData();
            formData.append('id_barang', dataTransaksi.id_barang);
            formData.append('harga', dataTransaksi.harga);
            formData.append('bank', dataTransaksi.bank);
            formData.append('alamat', dataTransaksi.alamat);

            fetch(URL_PROSES, {
                method: 'POST',
                body: formData
            })
            .then(response => {
                // Cek apakah responnya JSON valid?
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.status === 'sukses') {
                    setTimeout(() => {
                        modal2.hide();
                        modal3.show();
                        btn.textContent = 'Bayar Sekarang';
                        btn.disabled = false;
                    }, 1000);
                } else {
                    alert('Gagal: ' + (data.pesan || 'Transaksi gagal diproses'));
                    btn.textContent = 'Bayar Sekarang';
                    btn.disabled = false;
                }
            })
            .catch(error => {
                // --- INI BAGIAN PENTING YANG KAMU HAPUS TADI ---
                // Jika PHP Error Fatal, kodingan akan lari ke sini
                console.error('Error:', error);
                alert("Terjadi Kesalahan Sistem! \n(Cek Network Tab di Inspect Element untuk detail errornya).");
                
                btn.textContent = 'Bayar Sekarang';
                btn.disabled = false;
            });
        });
    }
});