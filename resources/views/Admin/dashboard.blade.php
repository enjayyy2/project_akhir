<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - UI Weekly News</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }

        .logo-ui {
            height: 50px;
            width: auto;
            margin-right: -15px;
            vertical-align: middle;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(135deg, #6b5b73 0%, #8b7d86 50%, #a0927a 100%);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header h3 {
            color: #f8f9fa;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-item {
            display: block;
            padding: 15px 25px;
            color: #e9ecef;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .menu-item:hover {
            background-color: rgba(255,255,255,0.1);
            border-left-color: #d4a574;
            color: #fff;
        }

        .menu-item.active {
            background-color: rgba(212, 165, 116, 0.2);
            border-left-color: #d4a574;
            color: #fff;
        }

        .menu-item i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        /* Main Content Styles */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* Navbar Styles */
        .navbar {
            background: linear-gradient(135deg, #8b7d86 0%, #a0927a 100%);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-left {
            display: flex;
            align-items: center;
        }

        .toggle-btn {
            background: none;
            border: none;
            color: #fff;
            font-size: 1.5rem;
            cursor: pointer;
            margin-right: 20px;
            display: none;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            color: #fff;
            text-decoration: none;
            font-size: 1.3rem;
            font-weight: 600;
        }

        .navbar-brand i {
            margin-right: 10px;
            font-size: 2rem;
            color: #d4a574;
        }

        /* Content Area */
        .content {
            padding: 30px;
        }

        .page-title {
            color: #6b5b73;
            font-size: 2rem;
            margin-bottom: 30px;
            font-weight: 600;
        }

        /* Dashboard Cards */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .card-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.5rem;
            color: #fff;
        }

        .card-icon.news { background: linear-gradient(135deg, #6b5b73, #8b7d86); }
        .card-icon.users { background: linear-gradient(135deg, #a0927a, #d4a574); }
        .card-icon.articles { background: linear-gradient(135deg, #8b7d86, #a0927a); }
        .card-icon.views { background: linear-gradient(135deg, #d4a574, #e6c794); }

        .card-title {
            color: #6b5b73;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .card-number {
            color: #333;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .card-subtitle {
            color: #666;
            font-size: 0.9rem;
        }

        /* Recent Activity Section */
        .recent-activity {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .activity-header {
            color: #6b5b73;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6b5b73, #8b7d86);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            margin-right: 15px;
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            color: #333;
            font-weight: 500;
            margin-bottom: 5px;
        }

        .activity-time {
            color: #666;
            font-size: 0.85rem;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .toggle-btn {
                display: block;
            }

            .content {
                padding: 20px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .navbar {
                padding: 15px 20px;
            }

            .navbar-brand {
                font-size: 1.1rem;
            }

            .page-title {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .card {
                padding: 20px;
            }

            .card-number {
                font-size: 1.5rem;
            }

            .navbar-brand span {
                display: none;
            }
        }

        /* Overlay for mobile */
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 999;
        }

        .overlay.active {
            display: block;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-newspaper"></i> Admin Panel</h3>
        </div>
        <nav class="sidebar-menu">
            <a href="{{ url('/dashboard') }}" class="menu-item">
                <i class="fas fa-home"></i>
                Dashboard
            </a>
            <a href="{{ url('/berita') }}" class="menu-item">
                <i class="fas fa-newspaper"></i>
                Berita
            </a>
            <a href="{{ url('/pengguna') }}" class="menu-item">
                <i class="fas fa-users"></i>
                Pengguna
            </a>
            <a href="{{ url('/komentar') }}" class="menu-item">
                <i class="fas fa-comments"></i>
                Komentar
            </a>
            <a href="#" class="menu-item">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </nav>
    </div>

    <!-- Overlay untuk mobile -->
    <div class="overlay" id="overlay"></div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Navbar -->
        <nav class="navbar">
            <div class="navbar-left">
                <button class="toggle-btn" id="toggleBtn">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        <a href="#" class="navbar-brand d-flex align-items-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo UI" class="logo-ui">
            <span class="brand-text">UI Weekly News</span>
        </a>
        </nav>

        <!-- Content -->
        <div class="content">
            <h1 class="page-title">Dashboard</h1>
            
            <!-- Dashboard Cards -->
            <div class="dashboard-grid">
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon news">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <div>
                            <div class="card-title">Total Berita</div>
                            <div class="card-number">247</div>
                            <div class="card-subtitle">+12 minggu ini</div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-icon users">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <div class="card-title">Total Pengguna</div>
                            <div class="card-number">1,432</div>
                            <div class="card-subtitle">+45 bulan ini</div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-icon articles">
                            <i class="fas fa-edit"></i>
                        </div>
                        <div>
                            <div class="card-title">Artikel Diterbitkan</div>
                            <div class="card-number">89</div>
                            <div class="card-subtitle">Bulan ini</div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="card-icon views">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div>
                            <div class="card-title">Total Views</div>
                            <div class="card-number">15.7K</div>
                            <div class="card-subtitle">+2.3K minggu ini</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="recent-activity">
                <h3 class="activity-header">Aktivitas Terbaru</h3>
                
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Berita baru "Perkembangan Teknologi AI" telah ditambahkan</div>
                        <div class="activity-time">2 jam yang lalu</div>
                    </div>
                </div>

                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Pengguna baru "Ahmad Fadli" telah mendaftar</div>
                        <div class="activity-time">5 jam yang lalu</div>
                    </div>
                </div>

                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Artikel "Tips Belajar Programming" telah diperbarui</div>
                        <div class="activity-time">1 hari yang lalu</div>
                    </div>
                </div>

                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-comment"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Komentar baru pada artikel "Tren Web Development 2024"</div>
                        <div class="activity-time">2 hari yang lalu</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu toggle
        const toggleBtn = document.getElementById('toggleBtn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        toggleBtn.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        });

        overlay.addEventListener('click', function() {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });

        // Menu item active state
        menuItems.forEach(item => {
            item.addEventListener('click', function() {
            menuItems.forEach(menu => menu.classList.remove('active'));
            this.classList.add('active');
            });
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                }
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            }
        });
    </script>
</body>
</html>