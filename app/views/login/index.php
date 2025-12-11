<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login - Trustip</title>
    <link href="<?= BASEURL; ?>/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f0f2f5; /* Warna background abu-abu lembut */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); /* Efek bayangan */
        }
        .login-header {
            background-color: #0d6efd; /* Warna Biru Utama */
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                
                <div class="row">
                    <div class="col-12">
                        <?php Flasher::flash(); ?>
                    </div>
                </div>

                <div class="card login-card">
                    <div class="login-header">
                        <h4 class="mb-0 fw-bold">Login Trustip</h4>
                        <small>Masuk untuk mengelola toko</small>
                    </div>
                    
                    <div class="card-body p-4">
                        <form action="<?= BASEURL; ?>/login/proses" method="POST">
                            
                            <div class="mb-3">
                                <label for="username" class="form-label fw-bold">Username</label>
                                <input type="text" class="form-control form-control-lg" id="username" name="username" placeholder="Masukkan username" required autofocus>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold">Password</label>
                                <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="Masukkan password" required>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold">
                                    Masuk Sekarang
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="<?= BASEURL; ?>/js/bootstrap.bundle.min.js"></script>
</body>
</html>

