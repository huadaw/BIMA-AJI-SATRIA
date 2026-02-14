<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - ' : '' ?>Sistem Rental Mobil</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
        }
        
        .sidebar {
            background: var(--primary-color);
            color: white;
            min-height: 100vh;
            padding-top: 20px;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 5px;
            border-left: 3px solid transparent;
            padding-left: 15px;
            transition: all 0.3s ease;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
            border-left-color: var(--secondary-color);
        }
        
        .sidebar .brand {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 30px;
            padding: 0 15px;
        }
        
        .main-content {
            padding: 30px;
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .card-header {
            background-color: var(--primary-color);
            color: white;
            border: none;
        }
        
        .btn-primary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .stat-card .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .stat-card .stat-label {
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .alert {
            border: none;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .table thead {
            background-color: var(--primary-color);
            color: white;
        }
        
        .badge {
            padding: 5px 10px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 sidebar">
                <div class="brand">
                    <i class="fas fa-car"></i> Rental Mobil
                </div>
                
                <nav class="nav flex-column">
                    <a class="nav-link" href="/dashboard">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a class="nav-link" href="/mobil">
                        <i class="fas fa-car-side"></i> Data Mobil
                    </a>
                    <a class="nav-link" href="/pelanggan">
                        <i class="fas fa-users"></i> Data Pelanggan
                    </a>
                    <a class="nav-link" href="/transaksi">
                        <i class="fas fa-swap-left"></i> Transaksi Sewa
                    </a>
                    <a class="nav-link" href="/laporan">
                        <i class="fas fa-chart-bar"></i> Laporan
                    </a>
                </nav>
                
                <hr style="border-color: rgba(255, 255, 255, 0.2);">
                
                <div style="padding: 0 15px;">
                    <div style="font-size: 12px; margin-bottom: 10px;">
                        <i class="fas fa-user-circle"></i> 
                        <?= session()->get('username') ?>
                    </div>
                    <a href="/auth/logout" class="btn btn-outline-light btn-sm w-100">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 main-content">
                <!-- Alert Messages -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> 
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> 
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php 
                $errors = session()->getFlashdata('errors');
                if (!empty($errors) && is_array($errors)): 
                ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> 
                        <strong>Validasi Gagal:</strong>
                        <ul class="mb-0 mt-2">
                            <?php foreach ($errors as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Page Title -->
                <h2 class="mb-4">
                    <i class="fas fa-file-alt"></i> <?= isset($title) ? $title : 'Dashboard' ?>
                </h2>
                
                <!-- Page Content -->
                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    
    <!-- Moment JS untuk date formatting -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/locale/id.min.js"></script>
    
    <footer class="footer mt-auto py-3 bg-light text-center">
        <div class="container">
            <span class="text-muted">Created by <strong>Bima Aji Satria</strong> | Email: kingneversdie@gmail.com</span>
        </div>
    </footer>

    <script>
        // ... script continues ...
        const toggleButton = document.createElement('button');
        toggleButton.className = 'btn btn-outline-light btn-sm w-100 mt-2';
        toggleButton.id = 'darkModeToggle';
        toggleButton.innerHTML = '<i class="fas fa-moon"></i> Dark Mode';
        
        // Add button to sidebar
        const sidebarAuth = document.querySelector('.sidebar .btn-outline-light').parentElement;
        sidebarAuth.appendChild(toggleButton);

        const htmlElement = document.documentElement;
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
            toggleButton.innerHTML = '<i class="fas fa-sun"></i> Light Mode';
            localStorage.setItem('theme', 'dark');
            
            // Adjust specific elements for dark mode
            document.querySelectorAll('.card').forEach(card => card.classList.add('bg-dark', 'text-white'));
            document.querySelectorAll('.table').forEach(table => table.classList.add('table-dark'));
        }

        function disableDarkMode() {
            htmlElement.setAttribute('data-bs-theme', 'light');
            icon.classList.remove('fa-sun');
            icon.classList.add('fa-moon');
            toggleButton.innerHTML = '<i class="fas fa-moon"></i> Dark Mode';
            localStorage.setItem('theme', 'light');
            
            // Adjust specific elements for light mode
            document.querySelectorAll('.card').forEach(card => card.classList.remove('bg-dark', 'text-white'));
            document.querySelectorAll('.table').forEach(table => table.classList.remove('table-dark'));
        }

        // Initialize DataTables on page load
        $(document).ready(function() {
            $('.datatable').DataTable({
                "language": {
                    "emptyTable": "Tidak ada data yang tersedia pada tabel ini",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    "infoEmpty": "Menampilkan 0 sampai 0 dari 0 entri",
                    "infoFiltered": "(disaring dari _MAX_ entri keseluruhan)",
                    "lengthMenu": "Tampilkan _MENU_ entri",
                    "loadingRecords": "Sedang memuat...",
                    "processing": "Sedang memproses...",
                    "search": "Cari:",
                    "zeroRecords": "Tidak ditemukan data yang sesuai",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "<i class='fas fa-chevron-right'></i>",
                        "previous": "<i class='fas fa-chevron-left'></i>"
                    },
                }
            });
        });
    </script>
</body>
</html>
