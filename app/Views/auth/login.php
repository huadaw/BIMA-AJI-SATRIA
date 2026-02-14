<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RENTAL MOBIL MAJU JAYA</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 20px;
        }
        
        .card {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border: none;
            border-radius: 10px;
        }
        
        .card-header {
            background-color: #2c3e50;
            color: white;
            border-radius: 10px 10px 0 0 !important;
            border-bottom: none;
        }
        
        .card-header h5 {
            margin: 0;
        }
        
        .form-control {
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-primary {
            background-color: #3498db;
            border-color: #3498db;
            font-weight: bold;
            border-radius: 5px;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
        
        .demo-credentials {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #3498db;
        }
        
        .demo-credentials strong {
            color: #2c3e50;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="card">
            <div class="card-header">
                <h5>
                    <i class="fas fa-sign-in-alt"></i> Login Sistem Rental Mobil
                </h5>
            </div>
            <div class="card-body">
                <!-- Alert Messages -->
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> 
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($errors) && is_array($errors)): ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong>Validasi Gagal:</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach ($errors as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="/auth/proses_login">
                    <?= csrf_field() ?>
                    
                    <div class="text-center mb-4">
                        <h3 style="color: #2c3e50;">
                            <i class="fas fa-car" style="color: #667eea;"></i> Rental Mobil Maju Jaya
                        </h3>
                        <p class="text-muted">Sistem Manajemen Rental Mobil</p>
                    </div>
                    
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control form-control-lg" id="username" name="username" 
                               value="<?= old('username') ?>" required autofocus placeholder="Masukkan username">
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control form-control-lg" id="password" name="password" 
                               required placeholder="Masukkan password">
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg w-100 mb-4">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </form>
                
                
                <div class="mt-3 text-center">
                     <button id="darkModeToggle" class="btn btn-sm btn-link text-secondary text-decoration-none">
                        <i class="fas fa-moon"></i> Mode Gelap
                    </button>
                </div>
                
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const htmlElement = document.documentElement;
        const toggleButton = document.getElementById('darkModeToggle');
        const icon = toggleButton.querySelector('i');

        // Check Local Storage
        const currentTheme = localStorage.getItem('theme') || 'light';
        if (currentTheme === 'dark') {
            enableDarkMode();
        }

        toggleButton.addEventListener('click', () => {
            if (htmlElement.getAttribute('data-bs-theme') === 'dark') {
                disableDarkMode();
            } else {
                enableDarkMode();
            }
        });

        function enableDarkMode() {
            htmlElement.setAttribute('data-bs-theme', 'dark');
            icon.classList.remove('fa-moon');
            icon.classList.add('fa-sun');
            toggleButton.innerHTML = '<i class="fas fa-sun"></i> Mode Terang';
            localStorage.setItem('theme', 'dark');
        }

        function disableDarkMode() {
            htmlElement.setAttribute('data-bs-theme', 'light');
            icon.classList.remove('fa-sun');
            icon.classList.add('fa-moon');
            toggleButton.innerHTML = '<i class="fas fa-moon"></i> Mode Gelap';
            localStorage.setItem('theme', 'light');
        }
    </script>
</body>
</html>
