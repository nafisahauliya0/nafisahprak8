c<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register | Clean Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #00bcd4;
            --primary-dark: #0097a7;
            --primary-light: #b2ebf2;
            --accent: #ffc107;
            --text-dark: #2d3748;
            --text-muted: #718096;
            --bg-color: #f7fafc;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #e0f7fa 0%, #ffffff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0;
            position: relative;
            overflow-x: hidden;
            margin: 0;
        }

        /* Abstract Background Shapes */
        .shape {
            position: absolute;
            border-radius: 50%;
            z-index: 0;
            filter: blur(60px);
            opacity: 0.6;
            animation: float 10s infinite ease-in-out alternate;
        }
        .shape-1 {
            width: 400px;
            height: 400px;
            background: rgba(0, 188, 212, 0.3);
            top: -100px;
            left: -100px;
        }
        .shape-2 {
            width: 300px;
            height: 300px;
            background: rgba(77, 208, 225, 0.4);
            bottom: -50px;
            right: -50px;
            animation-delay: -5s;
        }

        @keyframes float {
            0% { transform: translateY(0) scale(1); }
            100% { transform: translateY(-30px) scale(1.05); }
        }

        .auth-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1000px;
            margin: 0 1rem;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            display: flex;
            overflow: hidden;
            min-height: 600px;
        }

        .auth-image {
            flex: 1;
            background: linear-gradient(135deg, rgba(0, 188, 212, 0.85), rgba(0, 151, 167, 0.9)), url('https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?q=80&w=800&auto=format&fit=crop') center/cover;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            padding: 3rem;
            text-align: center;
        }

        .auth-image h2 {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .auth-image p {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        .auth-form-wrapper {
            flex: 1;
            padding: 3.5rem 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
        }

        .nav-pills {
            background: var(--bg-color);
            border-radius: 12px;
            padding: 0.5rem;
            margin-bottom: 2.5rem;
        }

        .nav-pills .nav-link {
            border-radius: 8px;
            color: var(--text-muted);
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
        }

        .nav-pills .nav-link.active {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 10px rgba(0, 188, 212, 0.3);
        }

        .form-floating > .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 1rem 0.75rem;
            height: calc(3.5rem + 2px);
            transition: all 0.3s ease;
        }

        .form-floating > .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(0, 188, 212, 0.15);
        }

        .form-floating > label {
            padding: 1rem 0.75rem;
            color: var(--text-muted);
        }

        .input-group-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            z-index: 10;
        }

        .btn-auth {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 1rem;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 188, 212, 0.2);
            width: 100%;
            margin-top: 1rem;
        }

        .btn-auth:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 188, 212, 0.3);
            color: white;
        }

        .demo-info {
            background: var(--primary-light);
            border-radius: 12px;
            padding: 1.2rem;
            margin-top: 2rem;
            font-size: 0.9rem;
            color: var(--primary-dark);
            border: 1px dashed var(--primary);
        }

        .demo-info code {
            background: white;
            padding: 0.3rem 0.6rem;
            border-radius: 6px;
            color: var(--primary-dark);
            font-weight: 600;
            display: inline-block;
            margin-top: 0.2rem;
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .auth-container {
                flex-direction: column;
                min-height: auto;
            }
            .auth-image {
                padding: 3rem 2rem;
            }
            .auth-form-wrapper {
                padding: 2.5rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="shape shape-1"></div>
    <div class="shape shape-2"></div>

    <div class="auth-container">
        <!-- Kolom Kiri: Visual/Brand -->
        <div class="auth-image">
            <i class="fa-solid fa-leaf fa-4x mb-4"></i>
            <h2>Clean Hub</h2>
            <p>Sistem Informasi dan Pengelolaan Kebersihan Desa. Bersama mewujudkan lingkungan yang asri dan nyaman untuk kita semua.</p>
        </div>
        
        <!-- Kolom Kanan: Form Login & Register -->
        <div class="auth-form-wrapper">
            <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-check-circle me-2"></i><?php echo $this->session->flashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-exclamation-circle me-2"></i><?php echo $this->session->flashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Tab Navigation -->
            <ul class="nav nav-pills nav-fill" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#loginTab" type="button" role="tab">Login</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="pill" data-bs-target="#registerTab" type="button" role="tab">Daftar</button>
                </li>
            </ul>

            <div class="tab-content">
                <!-- LOGIN FORM -->
                <div class="tab-pane fade show active" id="loginTab" role="tabpanel">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold" style="color: var(--text-dark);">Selamat Datang Kembali!</h4>
                        <p class="text-muted">Silakan masuk ke akun Anda</p>
                    </div>

                    <?php echo form_open('auth/login'); ?>
                        <div class="form-floating mb-3 position-relative">
                            <input type="email" class="form-control" id="loginEmail" name="email" placeholder="name@example.com" required>
                            <label for="loginEmail">Alamat Email</label>
                            <i class="fa-solid fa-envelope input-group-icon"></i>
                        </div>
                        <div class="form-floating mb-4 position-relative">
                            <input type="password" class="form-control" id="loginPassword" name="password" placeholder="Password" required>
                            <label for="loginPassword">Password</label>
                            <i class="fa-solid fa-lock input-group-icon"></i>
                        </div>
                        <button type="submit" class="btn btn-auth">
                            <i class="fa-solid fa-right-to-bracket me-2"></i>Masuk Sekarang
                        </button>
                    <?php echo form_close(); ?>
                    
                    <div class="demo-info text-center">
                        <span class="d-block mb-3"><i class="fa-solid fa-circle-info me-1"></i><strong>Demo Akun:</strong></span>
                        <div class="row text-start">
                            <div class="col-6 border-end border-info">
                                <small class="d-block text-muted mb-1">Warga:</small>
                                <code>warga@cleanhub.id</code><br>
                                <code>123456</code>
                            </div>
                            <div class="col-6 ps-3">
                                <small class="d-block text-muted mb-1">Petugas:</small>
                                <code>petugas@cleanhub.id</code><br>
                                <code>123456</code>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- REGISTER FORM -->
                <div class="tab-pane fade" id="registerTab" role="tabpanel">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold" style="color: var(--text-dark);">Buat Akun Baru</h4>
                        <p class="text-muted">Bergabunglah bersama Clean Hub</p>
                    </div>

                    <?php echo form_open('auth/register'); ?>
                        <div class="form-floating mb-3 position-relative">
                            <input type="text" class="form-control" id="regNama" name="nama" placeholder="Nama Lengkap" required>
                            <label for="regNama">Nama Lengkap</label>
                            <i class="fa-solid fa-user input-group-icon"></i>
                        </div>
                        <div class="form-floating mb-3 position-relative">
                            <input type="email" class="form-control" id="regEmail" name="email" placeholder="name@example.com" required>
                            <label for="regEmail">Alamat Email</label>
                            <i class="fa-solid fa-envelope input-group-icon"></i>
                        </div>
                        <div class="form-floating mb-4 position-relative">
                            <input type="password" class="form-control" id="regPassword" name="password" placeholder="Password" required minlength="6">
                            <label for="regPassword">Password (Min. 6 Karakter)</label>
                            <i class="fa-solid fa-lock input-group-icon"></i>
                        </div>
                        <button type="submit" class="btn btn-auth">
                            <i class="fa-solid fa-user-plus me-2"></i>Daftar Sekarang
                        </button>
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
