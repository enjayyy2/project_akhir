<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komentar - UI Weekly News</title>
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

        /* Comments Section */
        .comments-container {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        .comments-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .comments-title {
            color: #6b5b73;
            font-size: 1.3rem;
            font-weight: 600;
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 8px 16px;
            border: 1px solid #8b7d86;
            background: transparent;
            color: #8b7d86;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: linear-gradient(135deg, #6b5b73, #8b7d86);
            color: #fff;
        }

        /* Comment Card Styles */
        .comment-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            border-left: 4px solid #e0e0e0;
            transition: all 0.3s ease;
            position: relative;
        }

        .comment-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
            border-left-color: #8b7d86;
        }

        .comment-header {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .comment-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6b5b73, #8b7d86);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
            font-size: 1.1rem;
            margin-right: 15px;
        }

        .comment-user-info {
            flex: 1;
        }

        .comment-user-name {
            color: #6b5b73;
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 2px;
        }

        .comment-date {
            color: #8b7d86;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
        }

        .comment-date i {
            margin-right: 5px;
        }

        .comment-actions {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border: none;
            background: #f8f9fa;
            color: #666;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .action-btn:hover {
            background: #8b7d86;
            color: #fff;
        }

        .comment-content {
            color: #333;
            line-height: 1.6;
            font-size: 0.95rem;
            margin-bottom: 12px;
        }

        .comment-article {
            background: #f8f9fa;
            padding: 10px 15px;
            border-radius: 8px;
            border-left: 3px solid #d4a574;
            margin-top: 12px;
        }

        .comment-article-title {
            color: #6b5b73;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .comment-article-link {
            color: #8b7d86;
            font-size: 0.8rem;
            text-decoration: none;
        }

        .comment-article-link:hover {
            color: #6b5b73;
        }

        /* Status badges */
        .comment-status {
            position: absolute;
            top: 15px;
            right: 20px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-approved {
            background: #d4edda;
            color: #155724;
        }

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        /* Load more button */
        .load-more {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }

        .load-more-btn {
            padding: 12px 30px;
            background: linear-gradient(135deg, #6b5b73, #8b7d86);
            color: #fff;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .load-more-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(107, 91, 115, 0.3);
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: #6b5b73;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #666;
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

            .comments-container {
                padding: 15px;
            }

            .comment-card {
                padding: 15px;
            }

            .comments-header {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-buttons {
                justify-content: center;
            }

            .comment-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .comment-actions {
                align-self: flex-end;
                margin-top: -40px;
            }

            .comment-status {
                position: static;
                align-self: flex-start;
                margin-bottom: 10px;
            }
        }

        @media (max-width: 480px) {
            .navbar-brand span {
                display: none;
            }

            .comment-avatar {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }

            .filter-btn {
                padding: 6px 12px;
                font-size: 0.8rem;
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
            <h1 class="page-title">Komentar</h1>
            
            <!-- Comments Container -->
            <div class="comments-container">
                <div class="comments-header">
                    <h3 class="comments-title">Semua Komentar (24)</h3>
                    <div class="filter-buttons">
                        <button class="filter-btn active" data-filter="all">Semua</button>
                        <button class="filter-btn" data-filter="approved">Disetujui</button>
                        <button class="filter-btn" data-filter="pending">Menunggu</button>
                        <button class="filter-btn" data-filter="rejected">Ditolak</button>
                    </div>
                </div>
            </div>

            <!-- Comment Cards -->
            <div class="comment-card" data-status="approved">
                <span class="comment-status status-approved">Disetujui</span>
                <div class="comment-header">
                    <div class="comment-avatar">AF</div>
                    <div class="comment-user-info">
                        <div class="comment-user-name">Ahmad Fadli Rahman</div>
                        <div class="comment-date">
                            <i class="fas fa-clock"></i>
                            2 jam yang lalu
                        </div>
                    </div>
                    <div class="comment-actions">
                        <button class="action-btn" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="comment-content">
                    Artikel yang sangat informatif! Saya sangat terkesan dengan penjelasan tentang perkembangan AI yang begitu detail. Semoga ke depannya ada lebih banyak artikel seperti ini yang membahas teknologi terkini.
                </div>
                <div class="comment-article">
                    <div class="comment-article-title">Pada artikel:</div>
                    <a href="#" class="comment-article-link">Perkembangan Teknologi AI di Indonesia 2024</a>
                </div>
            </div>

            <div class="comment-card" data-status="pending">
                <span class="comment-status status-pending">Menunggu</span>
                <div class="comment-header">
                    <div class="comment-avatar">SW</div>
                    <div class="comment-user-info">
                        <div class="comment-user-name">Sari Wijayanti</div>
                        <div class="comment-date">
                            <i class="fas fa-clock"></i>
                            4 jam yang lalu
                        </div>
                    </div>
                    <div class="comment-actions">
                        <button class="action-btn" title="Setujui">
                            <i class="fas fa-check"></i>
                        </button>
                        <button class="action-btn" title="Tolak">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="comment-content">
                    Terima kasih atas tips-tips belajar programming yang sangat praktis. Sebagai mahasiswa UI, saya merasa terbantu sekali dengan panduan ini. Boleh tidak dibuat seri lanjutannya?
                </div>
                <div class="comment-article">
                    <div class="comment-article-title">Pada artikel:</div>
                    <a href="#" class="comment-article-link">Tips Belajar Programming untuk Pemula</a>
                </div>
            </div>

            <div class="comment-card" data-status="approved">
                <span class="comment-status status-approved">Disetujui</span>
                <div class="comment-header">
                    <div class="comment-avatar">BS</div>
                    <div class="comment-user-info">
                        <div class="comment-user-name">Budi Santoso</div>
                        <div class="comment-date">
                            <i class="fas fa-clock"></i>
                            6 jam yang lalu
                        </div>
                    </div>
                    <div class="comment-actions">
                        <button class="action-btn" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="comment-content">
                    Sangat setuju dengan poin-poin yang disampaikan dalam artikel ini. Di era digital seperti sekarang, memang penting untuk terus mengikuti perkembangan teknologi.
                </div>
                <div class="comment-article">
                    <div class="comment-article-title">Pada artikel:</div>
                    <a href="#" class="comment-article-link">Tren Web Development 2024</a>
                </div>
            </div>

            <div class="comment-card" data-status="rejected">
                <span class="comment-status status-rejected">Ditolak</span>
                <div class="comment-header">
                    <div class="comment-avatar">DL</div>
                    <div class="comment-user-info">
                        <div class="comment-user-name">Dewi Lestari</div>
                        <div class="comment-date">
                            <i class="fas fa-clock"></i>
                            8 jam yang lalu
                        </div>
                    </div>
                    <div class="comment-actions">
                        <button class="action-btn" title="Restore">
                            <i class="fas fa-undo"></i>
                        </button>
                        <button class="action-btn" title="Hapus Permanen">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </div>
                <div class="comment-content">
                    Komentar ini mengandung konten yang tidak sesuai dengan pedoman komunitas dan telah ditolak oleh moderator.
                </div>
                <div class="comment-article">
                    <div class="comment-article-title">Pada artikel:</div>
                    <a href="#" class="comment-article-link">Beasiswa Kuliah di UI</a>
                </div>
            </div>

            <div class="comment-card" data-status="approved">
                <span class="comment-status status-approved">Disetujui</span>
                <div class="comment-header">
                    <div class="comment-avatar">RP</div>
                    <div class="comment-user-info">
                        <div class="comment-user-name">Rizki Pratama</div>
                        <div class="comment-date">
                            <i class="fas fa-clock"></i>
                            1 hari yang lalu
                        </div>
                    </div>
                    <div class="comment-actions">
                        <button class="action-btn" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="comment-content">
                    Artikel yang sangat membantu untuk mahasiswa seperti saya. Informasinya lengkap dan mudah dipahami. Sukses terus untuk UI Weekly News!
                </div>
                <div class="comment-article">
                    <div class="comment-article-title">Pada artikel:</div>
                    <a href="#" class="comment-article-link">Panduan Akademik Semester Genap 2024</a>
                </div>
            </div>

            <div class="comment-card" data-status="pending">
                <span class="comment-status status-pending">Menunggu</span>
                <div class="comment-header">
                    <div class="comment-avatar">MS</div>
                    <div class="comment-user-info">
                        <div class="comment-user-name">Maya Sari</div>
                        <div class="comment-date">
                            <i class="fas fa-clock"></i>
                            1 hari yang lalu
                        </div>
                    </div>
                    <div class="comment-actions">
                        <button class="action-btn" title="Setujui">
                            <i class="fas fa-check"></i>
                        </button>
                        <button class="action-btn" title="Tolak">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="comment-content">
                    Menarik sekali pembahasan tentang startup di Indonesia. Saya juga tertarik untuk memulai startup di bidang edtech. Ada tips khusus tidak?
                </div>
                <div class="comment-article">
                    <div class="comment-article-title">Pada artikel:</div>
                    <a href="#" class="comment-article-link">Ekosistem Startup Indonesia: Peluang dan Tantangan</a>
                </div>
            </div>

            <!-- Load More Button -->
            <div class="load-more">
                <button class="load-more-btn">
                    <i class="fas fa-chevron-down" style="margin-right: 8px;"></i>
                    Muat Lebih Banyak
                </button>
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

        // Filter functionality
        const filterBtns = document.querySelectorAll('.filter-btn');
        const commentCards = document.querySelectorAll('.comment-card');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // Remove active class from all buttons
                filterBtns.forEach(b => b.classList.remove('active'));
                // Add active class to clicked button
                this.classList.add('active');

                const filterValue = this.getAttribute('data-filter');

                // Show/hide comments based on filter
                commentCards.forEach(card => {
                    const cardStatus = card.getAttribute('data-status');
                    
                    if (filterValue === 'all' || filterValue === cardStatus) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });

        // Action buttons functionality
        document.addEventListener('click', function(e) {
            if (e.target.closest('.action-btn')) {
                const btn = e.target.closest('.action-btn');
                const action = btn.title;
                const commentCard = btn.closest('.comment-card');
                
                // Here you can add actual functionality for each action
                console.log(`Action: ${action} on comment`);
                
                // Example: Change status based on action
                if (action === 'Setujui') {
                    const statusBadge = commentCard.querySelector('.comment-status');
                    statusBadge.textContent = 'Disetujui';
                    statusBadge.className = 'comment-status status-approved';
                    commentCard.setAttribute('data-status', 'approved');
                }
            }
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