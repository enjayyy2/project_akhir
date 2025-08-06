<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Terbaru - UI Weekly News</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }

        /* Navbar Styles */
        .navbar {
            background: linear-gradient(135deg, #6b5b73 0%, #8b7d86 50%, #a0927a 100%);
            padding: 15px 0;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            color: #fff;
            text-decoration: none;
            font-size: 1.4rem;
            font-weight: 600;
        }

        .logo-ui {
            height: 45px;
            width: auto;
            margin-right: 10px;
            vertical-align: middle;
        }

        .brand-text {
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .navbar-nav {
            display: flex;
            list-style: none;
            align-items: center;
        }

        .nav-item {
            margin-left: 30px;
        }

        .nav-link {
            color: #e9ecef;
            text-decoration: none;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 25px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover, .nav-link.active {
            color: #fff;
            background-color: rgba(255,255,255,0.1);
            transform: translateY(-2px);
        }

        .login-btn {
            background: linear-gradient(135deg, #d4a574, #e6c794);
            color: #333 !important;
            font-weight: 600;
            padding: 10px 20px !important;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 165, 116, 0.4);
        }

        /* Mobile Menu */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: #fff;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, #6b5b73, #8b7d86);
            color: #fff;
            padding: 80px 0 60px 0;
            text-align: center;
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .page-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 15px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
        }

        .page-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Search Section */
        .search-section {
            background: #fff;
            padding: 40px 0;
            border-bottom: 1px solid #e9ecef;
        }

        .search-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .search-form {
            display: flex;
            max-width: 600px;
            margin: 0 auto;
            position: relative;
        }

        .search-input {
            flex: 1;
            padding: 15px 20px;
            border: 2px solid #e9ecef;
            border-radius: 50px 0 0 50px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .search-input:focus {
            border-color: #d4a574;
        }

        .search-btn {
            background: linear-gradient(135deg, #d4a574, #e6c794);
            border: none;
            padding: 15px 25px;
            border-radius: 0 50px 50px 0;
            color: #333;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 165, 116, 0.4);
        }

        .search-filters {
            margin-top: 30px;
            text-align: center;
        }

        .filter-btn {
            background: transparent;
            border: 2px solid #d4a574;
            color: #d4a574;
            padding: 8px 20px;
            border-radius: 25px;
            margin: 0 5px 10px 5px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .filter-btn:hover, .filter-btn.active {
            background: #d4a574;
            color: #333;
            transform: translateY(-2px);
        }

        /* Main Content */
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 50px 20px;
        }

        .results-info {
            margin-bottom: 30px;
            color: #666;
            font-size: 1rem;
        }

        .results-count {
            font-weight: 600;
            color: #6b5b73;
        }

        /* News Grid */
        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .news-card {
            background: #fff;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            transition: all 0.4s ease;
            cursor: pointer;
        }

        .news-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        .news-image {
            width: 100%;
            height: 220px;
            background: linear-gradient(135deg, #6b5b73, #8b7d86);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 3rem;
        }

        .news-content {
            padding: 25px;
        }

        .news-meta {
            display: flex;
            align-items: center;
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .news-meta i {
            margin-right: 8px;
            color: #d4a574;
        }

        .news-meta span {
            margin-right: 20px;
        }

        .news-category {
            background: #d4a574;
            color: #333;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-left: auto;
        }

        .news-title {
            color: #333;
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .news-excerpt {
            color: #666;
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .read-more {
            color: #d4a574;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .read-more:hover {
            color: #6b5b73;
            transform: translateX(5px);
        }

        .read-more i {
            margin-left: 8px;
            transition: transform 0.3s ease;
        }

        .read-more:hover i {
            transform: translateX(3px);
        }

        /* No Results */
        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .no-results i {
            font-size: 4rem;
            color: #d4a574;
            margin-bottom: 20px;
        }

        .no-results h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: #6b5b73;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 50px;
            gap: 10px;
        }

        .pagination-btn {
            background: #fff;
            border: 2px solid #d4a574;
            color: #d4a574;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .pagination-btn:hover, .pagination-btn.active {
            background: #d4a574;
            color: #333;
            transform: translateY(-2px);
        }

        .pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, #6b5b73 0%, #8b7d86 50%, #a0927a 100%);
            color: #fff;
            padding: 40px 0;
            text-align: center;
            margin-top: 50px;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .footer p {
            font-size: 1rem;
            opacity: 0.9;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }

            .navbar-nav {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: linear-gradient(135deg, #6b5b73, #8b7d86);
                flex-direction: column;
                padding: 20px 0;
            }

            .navbar-nav.active {
                display: flex;
            }

            .nav-item {
                margin: 10px 0;
            }

            .page-title {
                font-size: 2.5rem;
            }

            .search-form {
                flex-direction: column;
                gap: 15px;
            }

            .search-input {
                border-radius: 25px;
            }

            .search-btn {
                border-radius: 25px;
            }

            .news-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .pagination {
                flex-wrap: wrap;
                gap: 5px;
            }
        }

        @media (max-width: 480px) {
            .navbar-container {
                padding: 0 15px;
            }

            .page-header {
                padding: 60px 0 40px 0;
            }

            .page-title {
                font-size: 2rem;
            }

            .main-container {
                padding: 30px 15px;
            }

            .search-container {
                padding: 0 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="#" class="navbar-brand" onclick="goToHome()">
                <img src="{{ asset('images/logo.png') }}" alt="Logo UI" class="logo-ui">
                <span class="brand-text">UI Weekly News</span>
            </a>
            
            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="navbar-nav" id="navbarNav">
                <li class="nav-item">
                    <a href="/home" class="nav-link" onclick="goToHome()">Home</a>
                </li>
                <li class="nav-item">
                    <a href="/beritaterbaru" class="nav-link active">Berita Terbaru</a>
                </li>
                <li class="nav-item">
                    <a href="/login" class="nav-link login-btn">Login</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="header-container">
            <h1 class="page-title">Berita Terbaru</h1>
            <p class="page-subtitle">Temukan berita terkini seputar Universitas Indonesia dan kehidupan akademik kampus</p>
        </div>
    </section>

    <!-- Search Section -->
    <section class="search-section">
        <div class="search-container">
            <form class="search-form" id="searchForm">
                <input type="text" class="search-input" id="searchInput" placeholder="Cari berita, topik, atau kata kunci...">
                <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i>
                </button>
            </form>
            
            <div class="search-filters">
                <button class="filter-btn active" data-category="semua">Semua Kategori</button>
                <button class="filter-btn" data-category="teknologi">Teknologi</button>
                <button class="filter-btn" data-category="akademik">Akademik</button>
                <button class="filter-btn" data-category="prestasi">Prestasi</button>
                <button class="filter-btn" data-category="lingkungan">Lingkungan</button>
                <button class="filter-btn" data-category="fasilitas">Fasilitas</button>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="main-container">
        <div class="results-info">
            <span class="results-count" id="resultsCount">12</span> berita ditemukan
            <span id="searchQuery" style="display: none;"> untuk "<strong></strong>"</span>
        </div>
        
        <div class="news-grid" id="newsGrid">
            <!-- Berita akan dimuat di sini melalui JavaScript -->
        </div>

        <div class="no-results" id="noResults" style="display: none;">
            <i class="fas fa-search"></i>
            <h3>Tidak ada berita yang ditemukan</h3>
            <p>Coba gunakan kata kunci yang berbeda atau pilih kategori lain</p>
        </div>

        <!-- Pagination -->
        <div class="pagination" id="pagination">
            <button class="pagination-btn" id="prevBtn" disabled><i class="fas fa-chevron-left"></i></button>
            <button class="pagination-btn active" data-page="1">1</button>
            <button class="pagination-btn" data-page="2">2</button>
            <button class="pagination-btn" data-page="3">3</button>
            <button class="pagination-btn" id="nextBtn"><i class="fas fa-chevron-right"></i></button>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <p>&copy; 2025 UI Weekly News. Semua hak cipta dilindungi. Dibuat dengan ❤️ untuk civitas akademika UI.</p>
        </div>
    </footer>

    <script>
        // Data berita lengkap
        const allNews = [
            {
                id: 1,
                title: "Perkembangan Teknologi AI di Kampus UI",
                excerpt: "Universitas Indonesia meluncurkan program penelitian AI terbaru yang akan mengintegrasikan teknologi artificial intelligence dalam berbagai aspek kehidupan kampus...",
                date: "22 Juli 2025",
                author: "Admin UI",
                icon: "fas fa-robot",
                category: "teknologi"
            },
            {
                id: 2,
                title: "Tips Sukses Menghadapi UTS Semester Ganjil",
                excerpt: "Menjelang ujian tengah semester, mahasiswa perlu mempersiapkan diri dengan strategi belajar yang efektif. Berikut beberapa tips yang dapat membantu...",
                date: "21 Juli 2025",
                author: "Admin UI",
                icon: "fas fa-graduation-cap",
                category: "akademik"
            },
            {
                id: 3,
                title: "Workshop Web Development untuk Mahasiswa",
                excerpt: "Fakultas Ilmu Komputer UI mengadakan workshop intensif web development dengan teknologi terkini seperti React, Node.js, dan database modern...",
                date: "20 Juli 2025",
                author: "Admin UI",
                icon: "fas fa-code",
                category: "teknologi"
            },
            {
                id: 4,
                title: "Mahasiswa UI Raih Juara Kompetisi Nasional",
                excerpt: "Tim robotika dari Fakultas Teknik berhasil meraih juara pertama dalam kompetisi robot nasional yang diselenggarakan di Jakarta Convention Center...",
                date: "19 Juli 2025",
                author: "Admin UI",
                icon: "fas fa-trophy",
                category: "prestasi"
            },
            {
                id: 5,
                title: "Program Green Campus UI 2025",
                excerpt: "Universitas Indonesia meluncurkan inisiatif kampus hijau dengan berbagai program ramah lingkungan termasuk penggunaan energi terbarukan...",
                date: "18 Juli 2025",
                author: "Admin UI",
                icon: "fas fa-leaf",
                category: "lingkungan"
            },
            {
                id: 6,
                title: "Perpustakaan UI Hadirkan Layanan Digital Baru",
                excerpt: "Perpustakaan Universitas Indonesia meluncurkan platform digital terbaru yang memudahkan mahasiswa mengakses ribuan e-book dan jurnal internasional...",
                date: "17 Juli 2025",
                author: "Admin UI",
                icon: "fas fa-book",
                category: "fasilitas"
            },
            {
                id: 7,
                title: "Seminar Nasional Kecerdasan Buatan 2025",
                excerpt: "Fasilkom UI menyelenggarakan seminar nasional tentang perkembangan AI dengan menghadirkan pakar teknologi terkemuka dari dalam dan luar negeri...",
                date: "16 Juli 2025",
                author: "Admin UI",
                icon: "fas fa-brain",
                category: "teknologi"
            },
            {
                id: 8,
                title: "Beasiswa Penelitian untuk Mahasiswa Berprestasi",
                excerpt: "UI membuka program beasiswa penelitian khusus untuk mahasiswa yang ingin mengembangkan proyek inovasi di berbagai bidang ilmu pengetahuan...",
                date: "15 Juli 2025",
                author: "Admin UI",
                icon: "fas fa-award",
                category: "akademik"
            },
            {
                id: 9,
                title: "Tim Debat UI Juara Asia Pacific Championship",
                excerpt: "Tim debat Universitas Indonesia berhasil meraih gelar juara dalam kompetisi debat tingkat Asia Pasifik setelah mengalahkan 50 universitas terbaik...",
                date: "14 Juli 2025",
                author: "Admin UI",
                icon: "fas fa-microphone",
                category: "prestasi"
            },
            {
                id: 10,
                title: "Kampus UI Raih Sertifikasi ISO 14001",
                excerpt: "Universitas Indonesia berhasil memperoleh sertifikasi ISO 14001 untuk sistem manajemen lingkungan, menjadi universitas pertama di Indonesia...",
                date: "13 Juli 2025",
                author: "Admin UI",
                icon: "fas fa-certificate",
                category: "lingkungan"
            },
            {
                id: 11,
                title: "Renovasi Gedung Perpustakaan Pusat UI",
                excerpt: "Perpustakaan Pusat UI mengalami renovasi besar-besaran untuk meningkatkan kenyamanan mahasiswa dengan menambah ruang belajar modern...",
                date: "12 Juli 2025",
                author: "Admin UI",
                icon: "fas fa-building",
                category: "fasilitas"
            },
            {
                id: 12,
                title: "Program Magang Internasional UI-MIT",
                excerpt: "UI membuka program magang eksklusif di Massachusetts Institute of Technology untuk mahasiswa terbaik di bidang sains dan teknologi...",
                date: "11 Juli 2025",
                author: "Admin UI",
                icon: "fas fa-globe",
                category: "akademik"
            }
        ];

        let filteredNews = [...allNews];
        let currentPage = 1;
        const newsPerPage = 6;
        let currentCategory = 'semua';
        let currentSearchTerm = '';

        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const navbarNav = document.getElementById('navbarNav');

        mobileMenuBtn.addEventListener('click', function() {
            navbarNav.classList.toggle('active');
        });

        // Search functionality
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            currentSearchTerm = searchTerm;
            filterNews();
        });

        // Category filters
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                currentCategory = this.dataset.category;
                filterNews();
            });
        });

        // Filter news function
        function filterNews() {
            filteredNews = allNews.filter(news => {
                const matchesCategory = currentCategory === 'semua' || news.category === currentCategory;
                const matchesSearch = currentSearchTerm === '' || 
                    news.title.toLowerCase().includes(currentSearchTerm) ||
                    news.excerpt.toLowerCase().includes(currentSearchTerm);
                return matchesCategory && matchesSearch;
            });

            currentPage = 1;
            updateDisplay();
        }

        // Display news
        function displayNews() {
            const startIndex = (currentPage - 1) * newsPerPage;
            const endIndex = startIndex + newsPerPage;
            const newsToShow = filteredNews.slice(startIndex, endIndex);

            const newsGrid = document.getElementById('newsGrid');
            
            if (newsToShow.length === 0) {
                newsGrid.innerHTML = '';
                document.getElementById('noResults').style.display = 'block';
                return;
            }

            document.getElementById('noResults').style.display = 'none';

            newsGrid.innerHTML = newsToShow.map(news => `
                <article class="news-card" onclick="readArticle(${news.id})">
                    <div class="news-image">
                        <i class="${news.icon}"></i>
                    </div>
                    <div class="news-content">
                        <div class="news-meta">
                            <span><i class="fas fa-calendar"></i>${news.date}</span>
                            <span><i class="fas fa-user"></i>${news.author}</span>
                            <div class="news-category">${getCategoryName(news.category)}</div>
                        </div>
                        <h3 class="news-title">${news.title}</h3>
                        <p class="news-excerpt">${news.excerpt}</p>
                        <a href="#" class="read-more">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            `).join('');
        }

        // Update pagination
        function updatePagination() {
            const totalPages = Math.ceil(filteredNews.length / newsPerPage);
            const pagination = document.getElementById('pagination');
            
            if (totalPages <= 1) {
                pagination.style.display = 'none';
                return;
            }

            pagination.style.display = 'flex';

            // Update prev/next buttons
            document.getElementById('prevBtn').disabled = currentPage === 1;
            document.getElementById('nextBtn').disabled = currentPage === totalPages;

            // Update page numbers
            const pageButtons = pagination.querySelectorAll('[data-page]');
            pageButtons.forEach(btn => {
                const page = parseInt(btn.dataset.page);
                btn.classList.toggle('active', page === currentPage);
                btn.style.display = page <= totalPages ? 'block' : 'none';
            });
        }

        // Update results info
        function updateResultsInfo() {
            const resultsCount = document.getElementById('resultsCount');
            const searchQuery = document.getElementById('searchQuery');
            
            resultsCount.textContent = filteredNews.length;
            
            if (currentSearchTerm) {
                searchQuery.style.display = 'inline';
                searchQuery.querySelector('strong').textContent = currentSearchTerm;
            } else {
                searchQuery.style.display = 'none';
            }
        }

        // Update display
        function updateDisplay() {
            displayNews();
            updatePagination();
            updateResultsInfo();
        }

        // Get category name
        function getCategoryName(category) {
            const categories = {
                'teknologi': 'Teknologi',
                'akademik': 'Akademik',
                'prestasi': 'Prestasi',
                'lingkungan': 'Lingkungan',
                'fasilitas': 'Fasilitas'
            };
            return categories[category] || 'Umum';
        }

        // Pagination event listeners
        document.getElementById('prevBtn').addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                updateDisplay();
            }
        });

        document.getElementById('nextBtn').addEventListener('click', () => {
            const totalPages = Math.ceil(filteredNews.length / newsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                updateDisplay();
            }
        });

        document.querySelectorAll('[data-page]').forEach(btn => {
            btn.addEventListener('click', () => {
                currentPage = parseInt(btn.dataset.page);
                updateDisplay();
            });
        });

        // Read article function
        function readArticle(id) {
            alert(`Membuka artikel dengan ID: ${id}\n\nDalam implementasi nyata, ini akan redirect ke halaman detail artikel.`);
        }

        // Real-time search
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            if (searchTerm.length >= 3 || searchTerm.length === 0) {
                currentSearchTerm = searchTerm;
                filterNews();
            }
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!mobileMenuBtn.contains(e.target) && !navbarNav.contains(e.target)) {
                navbarNav.classList.remove('active');
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                navbarNav.classList.remove('active');
            }
        });

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            updateDisplay();
        });
    </script>
</body>
</html>