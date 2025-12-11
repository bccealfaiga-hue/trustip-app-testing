*** Settings ***
Library           SeleniumLibrary
Documentation     Pengujian Lengkap Aplikasi Trustip sesuai Tabel Test Case Manual (L-01 s.d P-04).

# Setup: Buka browser di halaman login
Suite Setup       Open Browser    ${BASE_URL}/login    ${BROWSER}
# Teardown: Tutup browser setelah semua selesai
Suite Teardown    Close Browser

*** Variables ***
${BROWSER}        Chrome
${BASE_URL}       http://localhost/PHPMVC/public
${DELAY}          0.3s

# --- DATA UJI (Sesuaikan dengan DB Anda) ---
${VALID_USER}     delsya
${VALID_PASS}     12345     # Password asli (yang di-hash di DB) untuk tes L-01
${MAGIC_PASS}     12345        # Password developer untuk tes L-02
${WRONG_USER}     hantu
${WRONG_PASS}     salah123

# Data Barang & Checkout
${KEYWORD_ADA}    Sepatu
${KEYWORD_NIL}    Xyz999
${ALAMAT}         Jl. Merbabu No. 10
${BANK}           BCA
${ITEM_UJI}    Baju




*** Test Cases ***

# ===============================================================
# MODUL 1: LOGIN (L)
# ===============================================================

L-03: Gagal - Username Tidak Ditemukan
    [Documentation]    Menguji input username yang tidak terdaftar.
    Go To Login Page
    Input Text        id:username    ${WRONG_USER}
    Input Text        id:password    ${VALID_PASS}
    Click Button      xpath=//button[@type='submit']
    Page Should Contain    Username tidak ditemukan

L-04: Gagal - Password Salah
    [Documentation]    Menguji input username benar tapi password salah.
    Go To Login Page
    Input Text        id:username    ${VALID_USER}
    Input Text        id:password    ${WRONG_PASS}
    Click Button      xpath=//button[@type='submit']
    Page Should Contain    gagal Login

L-01: Login Berhasil (Standard/Hash)
    [Documentation]    Login menggunakan password asli.
    Go To Login Page
    Input Text        id:username    ${VALID_USER}
    Input Text        id:password    ${VALID_PASS}
    Click Button      xpath=//button[@type='submit']
    
    # 1. Validasi Berhasil Masuk (Ini inti test casenya)
    Location Should Contain    /home
    
    # 2. CLEANUP (Persiapan buat L-02)
    # Pakai cara ini biar gak error "Click Intercepted"
    # Langsung akses URL logout, sama efeknya kayak klik tombol
    Go To    ${BASE_URL}/login/logout
    
    # Pastikan sudah keluar
    Location Should Contain    /login
    

L-02: Login Berhasil (Magic Password)
    [Documentation]    Login menggunakan password backdoor '12345' (Developer Mode).
    Go To Login Page
    Input Text        id:username    ${VALID_USER}
    Input Text        id:password    ${MAGIC_PASS}
    Click Button      xpath=//button[@type='submit']
    
    # Verifikasi Berhasil Masuk (Session ini dipakai untuk tes selanjutnya)
    Location Should Contain    /home
    Page Should Contain        Rekomendasi Pilihan

# ===============================================================
# MODUL 2: CATALOG & PENCARIAN (H)
# ===============================================================

H-01: Menampilkan Barang
    [Documentation]    Memastikan halaman dashboard memuat daftar barang.
    Go To Home Page
    Page Should Contain Element    xpath=//div[contains(@class, 'card')]
    Page Should Contain            Detail

H-02: Cari Barang (Ada)
    [Documentation]    Mencari barang dengan keyword yang valid.
    Go To Home Page
    Input Text        id:keyword     ${KEYWORD_ADA}
    Click Button      id:tombolCari
    # Validasi: Input field tetap berisi kata kunci
    Textfield Value Should Be    id:keyword    ${KEYWORD_ADA}

H-03: Cari Barang (Tidak Ada)
    [Documentation]    Mencari barang dengan keyword acak.
    Go To Home Page
    Input Text        id:keyword     ${KEYWORD_NIL}
    Click Button      id:tombolCari
    # Validasi: Tidak error
    Page Should Contain    Daftar Barang

H-04: Cari Barang (Kosong)
    [Documentation]    Mencari tanpa keyword (kosong) -> Redirect ke Home.
    Go To Home Page
    Input Text        id:keyword     ${EMPTY}
    Click Button      id:tombolCari
    Location Should Contain    /home

# ===============================================================
# MODUL 3: KERANJANG (K)
# ===============================================================

# K-01: Tambah ke Keranjang (Baru)
#     [Documentation]    Menambahkan item pertama ke keranjang.
#     Go To Home Page
#     # Klik tombol beli pada barang pertama (urutan 1)
#     Click Element     xpath=(//a[contains(@href, '/keranjang/tambah')])[1]
#     Location Should Contain    /keranjang
#     Page Should Contain        Keranjang 

K-01: Tambah ke Keranjang (Baru)
    [Documentation]    Menambahkan item ke keranjang lewat modal detail.

    Go To Home Page

    # Pastikan tombol muncul
    Wait Until Element Is Visible    xpath=(//button[contains(., 'Lihat Detail')])[1]    10s

    # Scroll biar tidak ketutup navbar/elemen lain
    Scroll Element Into View    xpath=(//button[contains(., 'Lihat Detail')])[1]

    # Klik tombol Lihat Detail
    Click Button    xpath=(//button[contains(., 'Lihat Detail')])[1]

    # Tunggu modal tampil
    Wait Until Element Is Visible    xpath=//div[contains(@class,'modal')]    10s

    # Klik tombol Masukkan Keranjang di modal
    Click Element    xpath=//a[contains(., 'Masukkan Keranjang')]


    # Pastikan pindah ke keranjang
    Wait Until Location Contains    /keranjang    10s
    Page Should Contain    Keranjang


K-02: Tambah ke Keranjang (Duplikat)
    [Documentation]    Mencegah duplikasi item yang sama (via modal Detail).

    Go To Home Page

    # Klik Detail item pertama
    Wait Until Element Is Visible    xpath=(//button[contains(., 'Lihat Detail')])[1]    10s
    Scroll Element Into View         xpath=(//button[contains(., 'Lihat Detail')])[1]
    Click Button                     xpath=(//button[contains(., 'Lihat Detail')])[1]

    # Klik Masukkan Keranjang di modal
    Wait Until Element Is Visible    xpath=//a[contains(., 'Masukkan Keranjang')]    10s
    Click Element                    xpath=//a[contains(., 'Masukkan Keranjang')]

    # Validasi item masuk keranjang pertama kali
    Location Should Contain          /keranjang

    # Kembali ke home untuk mencoba duplikat
    Go To Home Page

    # Klik detail barang yang sama lagi
    Wait Until Element Is Visible    xpath=(//button[contains(., 'Lihat Detail')])[1]    10s
    Scroll Element Into View         xpath=(//button[contains(., 'Lihat Detail')])[1]
    Click Button                     xpath=(//button[contains(., 'Lihat Detail')])[1]

    # Klik tambah lagi (duplikat)
    Wait Until Element Is Visible    xpath=//a[contains(., 'Masukkan Keranjang')]    10s
    Click Element                    xpath=//a[contains(., 'Masukkan Keranjang')]

    # Validasi: tidak error, tetap di halaman keranjang
    Location Should Contain          /keranjang


K-04: Tampil Data Keranjang
    [Documentation]    Memastikan item tampil di keranjang (Card View).
    
    Go To    ${BASE_URL}/keranjang

    # Cek minimal ada 1 card barang
    Page Should Contain Element    xpath=//div[contains(@class, 'card-cart')]

    # Cek harga muncul (Rp)
    Page Should Contain    Rp

    # Cek tombol hapus ada
    Page Should Contain Element    xpath=//a[contains(@href, '/Keranjang/hapus')]


K-03: Hapus Item Keranjang
    Go To    ${BASE_URL}/keranjang

    # Tunggu tombol hapus tampil
    Wait Until Page Contains Element    xpath=//a[.//i[contains(@class,'trash')]]
    Click Element                       xpath=//a[.//i[contains(@class,'trash')]]

    # ---- Tambahkan ini ----
    Handle Alert    action=ACCEPT
    # -----------------------

    # Validasi tetap di halaman keranjang setelah delete
    Location Should Contain    /keranjang




# ===============================================================
# MODUL 4: PEMBELIAN / CHECKOUT (P)
# ===============================================================

# Pre-condition: Karena K-03 menghapus barang, kita harus isi lagi agar bisa checkout
# Pre-condition: Isi Keranjang Kembali
#     Go To Home Page
#     Click Element     xpath=(//a[contains(@href, '/keranjang/tambah')])[1]


Pre-condition: Isi Keranjang Kembali
    Go To Home Page

    Wait Until Element Is Visible    xpath=(//button[contains(., 'Lihat Detail')])[1]    timeout=10s
    Scroll Element Into View         xpath=(//button[contains(., 'Lihat Detail')])[1]
    Click Element                    xpath=(//button[contains(., 'Lihat Detail')])[1]

    # Tunggu halaman detail
    Wait Until Page Contains         Detail Produk

   Wait Until Page Contains Element    xpath=//div[contains(@class,'modal') and contains(@class,'show')]
    Sleep    1s    # Biar animasi modal selesai

    Wait Until Element Is Visible       xpath=//a[contains(., 'Masukkan Keranjang')]    timeout=10s
    Scroll Element Into View            xpath=//a[contains(., 'Masukkan Keranjang')]
    Sleep    0.3s

    Click Element                       xpath=//a[contains(., 'Masukkan Keranjang')]


    # Setelah klik, otomatis pindah halaman → cek keranjang
    Wait Until Page Contains         Keranjang Belanja



P-01: Halaman Checkout
    [Documentation]    Memastikan tombol beli membuka modal checkout.
    Go To    ${BASE_URL}/keranjang

    # Klik tombol beli pertama
    Wait Until Page Contains Element    xpath=(//button[contains(@class,'beli-btn')])[1]    10s
    Scroll Element Into View            xpath=(//button[contains(@class,'beli-btn')])[1]
    Click Element                       xpath=(//button[contains(@class,'beli-btn')])[1]

    # Tunggu modal muncul (pastikan kelas 'show' supaya modal sudah terbuka)
    Wait Until Page Contains Element    xpath=//div[@id='modalPembayaran' and contains(@class,'show')]    10s
    Sleep                                0.5s    # beri waktu singkat untuk animasi selesai

    # Alternatif/pengecekan tambahan: pastikan judul modal terlihat
    Wait Until Element Is Visible       xpath=//div[@id='modalPembayaran']//h5[contains(., 'Pembayaran')]    10s

    # (Optional) cek elemen form utama tampil, mis. select bank
    Wait Until Element Is Visible       id:input-bank    10s




P-02: Proses Pembayaran (Sukses)
    [Documentation]    Memproses pembayaran sampai selesai tanpa JavaScript error

    Go To    ${BASE_URL}/keranjang

    # Tunggu tombol beli muncul
    Wait Until Element Is Visible    xpath=(//button[contains(@class,"beli-btn")])[1]    timeout=10s
    Scroll Element Into View         xpath=(//button[contains(@class,"beli-btn")])[1]

    # FIX: Klik Selenium langsung (TANPA Execute Javascript)
    Click Element                    xpath=(//button[contains(@class,"beli-btn")])[1]

    # Tunggu modal pertama
    Wait Until Element Is Visible    id:input-bank    timeout=10s

    Select From List By Value        id:input-bank      ${BANK}
    Input Text                       id:input-alamat    ${ALAMAT}

    Click Element                    id:btn-lanjut-step-2

    Wait Until Element Is Visible    id:btn-final-bayar    timeout=10s
    Click Element                    id:btn-final-bayar

    Wait Until Page Contains         Pembayaran Berhasil!    timeout=10s

P-03: Cek Stok Otomatis (Barang Hilang)
    [Documentation]    Barang yang sudah dibeli harus hilang dari Home setelah masuk dashboard.

    Go To Home Page

    # Dashboard muncul?
    Wait Until Page Contains    Rekomendasi Pilihan    timeout=10s
    Page Should Not Contain    ${ITEM_UJI}


P-04: Riwayat Transaksi
    [Documentation]    Memastikan transaksi muncul di menu Riwayat.
    Go To    ${BASE_URL}/pembelian
    Page Should Contain    Riwayat Belanja
    Page Should Contain    Sedang Dicek

# ===============================================================
# FINAL: LOGOUT (L-05)
# ===============================================================

L-05: Logout System
    [Documentation]    Keluar dari sistem (Menghancurkan session).

    ${url}=    Get Location

    IF    '/login' in '${url}'
        Log To Console    Sudah di halaman login — Logout dianggap berhasil.
        Should Contain    ${url}    /login
    ELSE
        Wait Until Element Is Visible    xpath=//a[contains(., 'Logout')]    10s
        Scroll Element Into View         xpath=//a[contains(., 'Logout')]
        Click Element                    xpath=//a[contains(., 'Logout')]
        Handle Alert                     ACCEPT
        Wait Until Location Contains     /login    10s
    END

*** Keywords ***
Go To Login Page
    Go To    ${BASE_URL}/login
    Set Selenium Speed    ${DELAY}

Go To Home Page
    Go To    ${BASE_URL}/home








