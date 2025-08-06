<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengguna - UI Weekly News</title>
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

        /* Table Styles */
        .table-container {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .table-title {
            color: #6b5b73;
            font-size: 1.3rem;
            font-weight: 600;
        }

        .search-box {
            position: relative;
            min-width: 250px;
        }

        .search-box input {
            width: 100%;
            padding: 10px 40px 10px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .search-box input:focus {
            border-color: #8b7d86;
        }

        .search-box i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }

        .users-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .users-table th,
        .users-table td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .users-table th {
            background: linear-gradient(135deg, #6b5b73, #8b7d86);
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .users-table th:first-child {
            border-radius: 8px 0 0 8px;
        }

        .users-table th:last-child {
            border-radius: 0 8px 8px 0;
        }

        .users-table tbody tr {
            transition: background-color 0.3s ease;
        }

        .users-table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .users-table td {
            color: #333;
            font-size: 0.9rem;
        }

        .user-name {
            font-weight: 600;
            color: #6b5b73;
        }

        .user-phone {
            color: #8b7d86;
        }

        .user-address {
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-birthdate {
            color: #a0927a;
        }

        .user-job {
            background: linear-gradient(135deg, #8b7d86, #a0927a);
            color: #fff;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            display: inline-block;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 25px;
            gap: 10px;
        }

        .pagination-btn {
            padding: 8px 15px;
            border: 1px solid #ddd;
            background: #fff;
            color: #666;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .pagination-btn:hover {
            background: #8b7d86;
            color: #fff;
            border-color: #8b7d86;
        }

        .pagination-btn.active {
            background: linear-gradient(135deg, #6b5b73, #8b7d86);
            color: #fff;
            border-color: #6b5b73;
        }

        .pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .pagination-btn:disabled:hover {
            background: #fff;
            color: #666;
            border-color: #ddd;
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

            .navbar {
                padding: 15px 20px;
            }

            .navbar-brand {
                font-size: 1.1rem;
            }

            .page-title {
                font-size: 1.5rem;
            }

            .table-header {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                min-width: 100%;
            }

            .table-container {
                padding: 15px;
            }

            .users-table {
                font-size: 0.8rem;
            }

            .users-table th,
            .users-table td {
                padding: 10px 8px;
            }

            .user-address {
                max-width: 120px;
            }
        }

        @media (max-width: 480px) {
            .navbar-brand span {
                display: none;
            }

            .users-table {
                min-width: 600px;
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
            <a href="#" class="menu-item active">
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
            <h1 class="page-title">Pengguna</h1>
            
            <!-- Table Container -->
            <div class="table-container">
                <div class="table-header">
                    <h3 class="table-title">Daftar Pengguna</h3>
                    <div class="search-box">
                        <input type="text" placeholder="Cari pengguna..." id="searchInput">
                        <i class="fas fa-search"></i>
                    </div>
                </div>

                <table class="users-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>No Handphone</th>
                            <th>Alamat</th>
                            <th>Tanggal Lahir</th>
                            <th>Pekerjaan</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody">
                        <tr>
                            <td class="user-name">Ahmad Fadli Rahman</td>
                            <td class="user-phone">+62 812-3456-7890</td>
                            <td class="user-address">Jl. Margonda Raya No. 123, Depok</td>
                            <td class="user-birthdate">15 Maret 1995</td>
                            <td><span class="user-job">Software Developer</span></td>
                        </tr>
                        <tr>
                            <td class="user-name">Sari Wijayanti</td>
                            <td class="user-phone">+62 856-7890-1234</td>
                            <td class="user-address">Jl. UI No. 45, Depok, Jawa Barat</td>
                            <td class="user-birthdate">22 Juli 1992</td>
                            <td><span class="user-job">UI/UX Designer</span></td>
                        </tr>
                        <tr>
                            <td class="user-name">Budi Santoso</td>
                            <td class="user-phone">+62 821-5678-9012</td>
                            <td class="user-address">Jl. Kukusan Raya No. 67, Beji, Depok</td>
                            <td class="user-birthdate">8 November 1988</td>
                            <td><span class="user-job">Data Analyst</span></td>
                        </tr>
                        <tr>
                            <td class="user-name">Dewi Lestari</td>
                            <td class="user-phone">+62 877-2345-6789</td>
                            <td class="user-address">Jl. Raya Lenteng Agung No. 89, Jakarta Selatan</td>
                            <td class="user-birthdate">3 Februari 1990</td>
                            <td><span class="user-job">Content Writer</span></td>
                        </tr>
                        <tr>
                            <td class="user-name">Rizki Pratama</td>
                            <td class="user-phone">+62 813-9876-5432</td>
                            <td class="user-address">Jl. Cinere Raya No. 12, Depok</td>
                            <td class="user-birthdate">17 September 1993</td>
                            <td><span class="user-job">Web Developer</span></td>
                        </tr>
                        <tr>
                            <td class="user-name">Maya Sari</td>
                            <td class="user-phone">+62 895-3456-7890</td>
                            <td class="user-address">Jl. Pajajaran No. 78, Bogor, Jawa Barat</td>
                            <td class="user-birthdate">29 Juni 1991</td>
                            <td><span class="user-job">Marketing Manager</span></td>
                        </tr>
                        <tr>
                            <td class="user-name">Andi Setiawan</td>
                            <td class="user-phone">+62 818-7654-3210</td>
                            <td class="user-address">Jl. Kemang Raya No. 45, Jakarta Selatan</td>
                            <td class="user-birthdate">12 Desember 1989</td>
                            <td><span class="user-job">System Administrator</span></td>
                        </tr>
                        <tr>
                            <td class="user-name">Fitri Ramadhani</td>
                            <td class="user-phone">+62 852-1234-5678</td>
                            <td class="user-address">Jl. Taman Siswa No. 23, Yogyakarta</td>
                            <td class="user-birthdate">5 Mei 1994</td>
                            <td><span class="user-job">Graphic Designer</span></td>
                        </tr>
                        <tr>
                            <td class="user-name">Dimas Prasetyo</td>
                            <td class="user-phone">+62 878-9012-3456</td>
                            <td class="user-address">Jl. Sudirman No. 156, Bandung, Jawa Barat</td>
                            <td class="user-birthdate">21 Oktober 1987</td>
                            <td><span class="user-job">Project Manager</span></td>
                        </tr>
                        <tr>
                            <td class="user-name">Indira Putri</td>
                            <td class="user-phone">+62 819-6789-0123</td>
                            <td class="user-address">Jl. Diponegoro No. 34, Semarang, Jawa Tengah</td>
                            <td class="user-birthdate">14 Januari 1996</td>
                            <td><span class="user-job">Business Analyst</span></td>
                        </tr>
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="pagination">
                    <button class="pagination-btn" id="prevBtn">
                        <i class="fas fa-chevron-left"></i> Sebelumnya
                    </button>
                    <button class="pagination-btn active" data-page="1">1</button>
                    <button class="pagination-btn" data-page="2">2</button>
                    <button class="pagination-btn" data-page="3">3</button>
                    <button class="pagination-btn" id="nextBtn">
                        Selanjutnya <i class="fas fa-chevron-right"></i>
                    </button>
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

        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const tableBody = document.getElementById('usersTableBody');
        const rows = Array.from(tableBody.getElementsByTagName('tr'));

        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            
            rows.forEach(row => {
                const cells = row.getElementsByTagName('td');
                let found = false;
                
                for (let cell of cells) {
                    if (cell.textContent.toLowerCase().includes(searchTerm)) {
                        found = true;
                        break;
                    }
                }
                
                row.style.display = found ? '' : 'none';
            });
        });

        // Pagination functionality
        const paginationBtns = document.querySelectorAll('.pagination-btn[data-page]');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');

        paginationBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                paginationBtns.forEach(b => b.classList.remove('active'));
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