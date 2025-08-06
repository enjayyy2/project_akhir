<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UI Weekly News</title>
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

        /* Enhanced Hero Section */
        .hero {
            background: 
                linear-gradient(135deg, rgba(107, 91, 115, 0.85), rgba(160, 146, 122, 0.85)),
                url('/images/background2-pica.png'); /* pakai / di depan */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #fff;
            padding: 120px 0 140px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(107, 91, 115, 0.3), rgba(160, 146, 122, 0.3));
            z-index: 1;
        }

        .hero-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 25px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.4);
            letter-spacing: -1px;
            animation: fadeInUp 1s ease-out;
        }

        .hero-subtitle {
            font-size: 1.4rem;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto 40px auto;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.3);
            line-height: 1.6;
            animation: fadeInUp 1s ease-out 0.3s both;
        }

        .hero-cta {
            margin-top: 40px;
            animation: fadeInUp 1s ease-out 0.6s both;
        }

        .hero-btn {
            background: linear-gradient(135deg, #d4a574, #e6c794);
            color: #333;
            padding: 15px 35px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all 0.4s ease;
            box-shadow: 0 8px 25px rgba(212, 165, 116, 0.3);
        }

        .hero-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(212, 165, 116, 0.4);
            color: #333;
        }

        .hero-btn i {
            margin-left: 10px;
            transition: transform 0.3s ease;
        }

        .hero-btn:hover i {
            transform: translateX(3px);
        }

        .hero-floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            z-index: 1;
        }

        .floating-icon {
            position: absolute;
            color: rgba(255, 255, 255, 0.1);
            animation: float 6s ease-in-out infinite;
        }

        .floating-icon:nth-child(1) {
            top: 20%;
            left: 10%;
            font-size: 3rem;
            animation-delay: 0s;
        }

        .floating-icon:nth-child(2) {
            top: 60%;
            right: 15%;
            font-size: 2.5rem;
            animation-delay: 2s;
        }

        .floating-icon:nth-child(3) {
            bottom: 30%;
            left: 20%;
            font-size: 2rem;
            animation-delay: 4s;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        /* Main Content */
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 50px 20px;
        }

        .section-title {
            color: #6b5b73;
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 40px;
            text-align: center;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(135deg, #d4a574, #e6c794);
            border-radius: 2px;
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

        /* Article Detail */
        .article-detail {
            display: none;
            background: #fff;
            border-radius: 15px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        .article-header {
            margin-bottom: 30px;
        }

        .article-title {
            color: #6b5b73;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.3;
        }

        .article-meta {
            display: flex;
            align-items: center;
            color: #666;
            font-size: 1rem;
            margin-bottom: 20px;
        }

        .article-meta i {
            margin-right: 10px;
            color: #d4a574;
        }

        .article-meta span {
            margin-right: 30px;
        }

        .article-image {
            width: 100%;
            height: 400px;
            background: linear-gradient(135deg, #6b5b73, #8b7d86);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 4rem;
            margin-bottom: 30px;
        }

        .article-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #444;
        }

        .article-content p {
            margin-bottom: 20px;
        }

        .back-btn {
            background: linear-gradient(135deg, #6b5b73, #8b7d86);
            color: #fff;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-bottom: 20px;
            display: inline-flex;
            align-items: center;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(107, 91, 115, 0.4);
        }

        .back-btn i {
            margin-right: 8px;
        }

        /* Comments Section */
        .comments-section {
            background: #fff;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            display: none;
        }

        .comments-title {
            color: #6b5b73;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
        }

        .comments-title i {
            margin-right: 12px;
            color: #d4a574;
        }

        .comment-form {
            margin-bottom: 40px;
            padding: 25px;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            color: #6b5b73;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-input, .form-textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-input:focus, .form-textarea:focus {
            outline: none;
            border-color: #d4a574;
        }

        .form-textarea {
            height: 120px;
            resize: vertical;
        }

        .submit-btn {
            background: linear-gradient(135deg, #d4a574, #e6c794);
            color: #333;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 165, 116, 0.4);
        }

        .comments-list {
            margin-top: 30px;
        }

        .comment-item {
            padding: 20px;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .comment-item:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .comment-author {
            color: #6b5b73;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .comment-time {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        .comment-text {
            color: #444;
            line-height: 1.6;
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, #6b5b73 0%, #8b7d86 50%, #a0927a 100%);
            color: #fff;
            padding: 40px 0;
            text-align: center;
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

            .hero {
                padding: 80px 0 100px 0;
            }

            .hero-title {
                font-size: 3rem;
            }

            .hero-subtitle {
                font-size: 1.2rem;
            }

            .news-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .article-detail {
                padding: 25px;
            }

            .article-title {
                font-size: 2rem;
            }

            .comments-section {
                padding: 25px;
            }

            .comment-form {
                padding: 20px;
            }
        }

        @media (max-width: 480px) {
            .navbar-container {
                padding: 0 15px;
            }

            .navbar-brand {
                font-size: 1.2rem;
            }

            .logo-ui {
                height: 35px;
            }

            .hero {
                padding: 60px 0 80px 0;
                background-attachment: scroll;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .main-container {
                padding: 30px 15px;
            }

            .floating-icon {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="#" class="navbar-brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo UI" class="logo-ui">
                <span class="brand-text">UI Weekly News</span>
            </a>
            
            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="navbar-nav" id="navbarNav">
                <li class="nav-item">
                    <a href="/home" class="nav-link active" onclick="showHome()">Home</a>
                </li>
                <li class="nav-item">
                    <a href="/beritaterbaru" class="nav-link">Berita Terbaru</a>
                </li>
                <li class="nav-item">
                    <a href="/login" class="nav-link login-btn">Login</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Enhanced Hero Section -->
    <section class="hero" id="heroSection">
        <div class="hero-floating-elements">
            <div class="floating-icon"><i class="fas fa-newspaper"></i></div>
            <div class="floating-icon"><i class="fas fa-graduation-cap"></i></div>
            <div class="floating-icon"><i class="fas fa-university"></i></div>
        </div>
        <div class="hero-container">
            <h1 class="hero-title">UI Weekly News</h1>
            <p class="hero-subtitle">Sumber berita terpercaya untuk mahasiswa dan civitas akademika Universitas Indonesia. Dapatkan informasi terkini seputar kehidupan kampus, penelitian, dan prestasi UI.</p>
            <div class="hero-cta">
                <a href="#" class="hero-btn" onclick="document.querySelector('.main-container').scrollIntoView({behavior: 'smooth'})">
                    Jelajahi Berita
                    <i class="fas fa-arrow-down"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="main-container">
        <!-- Home Content -->
        <div id="homeContent">
            <h2 class="section-title">Berita Terbaru</h2>
            
            <div class="news-grid">
                <article class="news-card" onclick="showArticle(1)">
                    <div class="news-image">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="news-content">
                        <div class="news-meta">
                            <span><i class="fas fa-calendar"></i>22 Juli 2025</span>
                            <span><i class="fas fa-user"></i>Admin UI</span>
                        </div>
                        <h3 class="news-title">Perkembangan Teknologi AI di Kampus UI</h3>
                        <p class="news-excerpt">Universitas Indonesia meluncurkan program penelitian AI terbaru yang akan mengintegrasikan teknologi artificial intelligence dalam berbagai aspek kehidupan kampus...</p>
                        <a href="#" class="read-more">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>

                <article class="news-card" onclick="showArticle(2)">
                    <div class="news-image">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="news-content">
                        <div class="news-meta">
                            <span><i class="fas fa-calendar"></i>21 Juli 2025</span>
                            <span><i class="fas fa-user"></i>Admin UI</span>
                        </div>
                        <h3 class="news-title">Tips Sukses Menghadapi UTS Semester Ganjil</h3>
                        <p class="news-excerpt">Menjelang ujian tengah semester, mahasiswa perlu mempersiapkan diri dengan strategi belajar yang efektif. Berikut beberapa tips yang dapat membantu...</p>
                        <a href="#" class="read-more">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>

                <article class="news-card" onclick="showArticle(3)">
                    <div class="news-image">
                        <i class="fas fa-code"></i>
                    </div>
                    <div class="news-content">
                        <div class="news-meta">
                            <span><i class="fas fa-calendar"></i>20 Juli 2025</span>
                            <span><i class="fas fa-user"></i>Admin UI</span>
                        </div>
                        <h3 class="news-title">Workshop Web Development untuk Mahasiswa</h3>
                        <p class="news-excerpt">Fakultas Ilmu Komputer UI mengadakan workshop intensif web development dengan teknologi terkini seperti React, Node.js, dan database modern...</p>
                        <a href="#" class="read-more">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>

                <article class="news-card" onclick="showArticle(4)">
                    <div class="news-image">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <div class="news-content">
                        <div class="news-meta">
                            <span><i class="fas fa-calendar"></i>19 Juli 2025</span>
                            <span><i class="fas fa-user"></i>Admin UI</span>
                        </div>
                        <h3 class="news-title">Mahasiswa UI Raih Juara Kompetisi Nasional</h3>
                        <p class="news-excerpt">Tim robotika dari Fakultas Teknik berhasil meraih juara pertama dalam kompetisi robot nasional yang diselenggarakan di Jakarta Convention Center...</p>
                        <a href="#" class="read-more">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>

                <article class="news-card" onclick="showArticle(5)">
                    <div class="news-image">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <div class="news-content">
                        <div class="news-meta">
                            <span><i class="fas fa-calendar"></i>18 Juli 2025</span>
                            <span><i class="fas fa-user"></i>Admin UI</span>
                        </div>
                        <h3 class="news-title">Program Green Campus UI 2025</h3>
                        <p class="news-excerpt">Universitas Indonesia meluncurkan inisiatif kampus hijau dengan berbagai program ramah lingkungan termasuk penggunaan energi terbarukan...</p>
                        <a href="#" class="read-more">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>

                <article class="news-card" onclick="showArticle(6)">
                    <div class="news-image">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="news-content">
                        <div class="news-meta">
                            <span><i class="fas fa-calendar"></i>17 Juli 2025</span>
                            <span><i class="fas fa-user"></i>Admin UI</span>
                        </div>
                        <h3 class="news-title">Perpustakaan UI Hadirkan Layanan Digital Baru</h3>
                        <p class="news-excerpt">Perpustakaan Universitas Indonesia meluncurkan platform digital terbaru yang memudahkan mahasiswa mengakses ribuan e-book dan jurnal internasional...</p>
                        <a href="#" class="read-more">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            </div>
        </div>

        <!-- Article Detail -->
        <div class="article-detail" id="articleDetail">
            <button class="back-btn" onclick="showHome()">
                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
            </button>
            
            <article class="article-header">
                <h1 class="article-title" id="articleTitle">Judul Artikel</h1>
                <div class="article-meta">
                    <span><i class="fas fa-calendar"></i><span id="articleDate">22 Juli 2025</span></span>
                    <span><i class="fas fa-user"></i><span id="articleAuthor">Admin UI</span></span>
                    <span><i class="fas fa-eye"></i><span id="articleViews">1,250</span> views</span>
                </div>
            </article>
            
            <div class="article-image" id="articleImage">
                <i class="fas fa-robot"></i>
            </div>
            
            <div class="article-content" id="articleContent">
                <p>Konten artikel akan dimuat di sini...</p>
            </div>
        </div>

        <!-- Comments Section -->
        <div class="comments-section" id="commentsSection">
            <h3 class="comments-title">
                <i class="fas fa-comments"></i>
                Komentar (<span id="commentCount">3</span>)
            </h3>
            
            <div class="comment-form">
                <h4 style="color: #6b5b73; margin-bottom: 20px;">Tinggalkan Komentar</h4>
                <form id="commentForm">
                    <div class="form-group">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-input" id="commentName" placeholder="Masukkan nama Anda" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-input" id="commentEmail" placeholder="Masukkan email Anda" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Komentar</label>
                        <textarea class="form-textarea" id="commentText" placeholder="Tulis komentar Anda di sini..." required></textarea>
                    </div>
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> Kirim Komentar
                    </button>
                </form>
            </div>
            
            <div class="comments-list" id="commentsList">
                <div class="comment-item">
                    <div class="comment-author">Ahmad Fadli</div>
                    <div class="comment-time">2 jam yang lalu</div>
                    <div class="comment-text">Artikel yang sangat informatif! Senang melihat UI terus berinovasi dalam bidang teknologi. Semoga program AI ini bisa memberikan manfaat yang besar untuk kemajuan pendidikan.</div>
                </div>
                
                <div class="comment-item">
                    <div class="comment-author">Sari Indah</div>
                    <div class="comment-time">5 jam yang lalu</div>
                    <div class="comment-text">Sebagai mahasiswa Fasilkom, saya sangat excited dengan perkembangan ini. Kapan ya kita bisa ikut terlibat langsung dalam penelitian AI ini?</div>
                </div>
                
                <div class="comment-item">
                    <div class="comment-author">Rizki Pratama</div>
                    <div class="comment-time">1 hari yang lalu</div>
                    <div class="comment-text">Wah keren banget! UI memang selalu di garis depan dalam hal teknologi. Mudah-mudahan nanti ada workshop atau seminar tentang AI untuk mahasiswa.</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <p>&copy; 2025 UI Weekly News. Semua hak cipta dilindungi. Dibuat dengan ❤️ untuk civitas akademika UI.</p>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const navbarNav = document.getElementById('navbarNav');

        mobileMenuBtn.addEventListener('click', function() {
            navbarNav.classList.toggle('active');
        });

        // Article data
        const articles = {
            1: {
                title: "Perkembangan Teknologi AI di Kampus UI",
                date: "22 Juli 2025",
                author: "Admin UI",
                views: "1,250",
                icon: "fas fa-robot",
                content: `
                    <p>Universitas Indonesia meluncurkan program penelitian AI terbaru yang akan mengintegrasikan teknologi artificial intelligence dalam berbagai aspek kehidupan kampus. Program ini merupakan hasil kerja sama antara Fakultas Ilmu Komputer dengan berbagai fakultas lainnya.</p>
                    
                    <p>Menurut Dr. Indra Budi, Dekan Fakultas Ilmu Komputer UI, program ini bertujuan untuk menciptakan ekosistem AI yang dapat mendukung proses pembelajaran, penelitian, dan administrasi kampus. "Kami ingin UI menjadi universitas pionir dalam penerapan teknologi AI di Indonesia," ujarnya.</p>
                    
                    <p>Beberapa aplikasi AI yang sedang dikembangkan antara lain:</p>
                    <p>• Sistem rekomendasi mata kuliah berbasis AI untuk mahasiswa<br>
                    • Chatbot cerdas untuk layanan informasi kampus<br>
                    • Sistem deteksi plagiarisme otomatis untuk karya tulis ilmiah<br>
                    • Platform pembelajaran adaptif yang menyesuaikan dengan gaya belajar mahasiswa</p>
                    
                    <p>Program ini juga akan melibatkan mahasiswa secara aktif melalui berbagai proyek penelitian dan magang. Diharapkan lulusan UI akan memiliki kompetensi yang kuat dalam bidang AI dan siap menghadapi tantangan era digital.</p>
                    
                    <p>Investasi untuk program ini mencapai 15 miliar rupiah dan akan dilaksanakan dalam jangka waktu 3 tahun ke depan. UI juga berencana menjalin kerja sama dengan perusahaan teknologi terkemuka untuk memberikan pengalaman praktis kepada mahasiswa.</p>
                `
            },
            2: {
                title: "Tips Sukses Menghadapi UTS Semester Ganjil",
                date: "21 Juli 2025",
                author: "Admin UI",
                views: "980",
                icon: "fas fa-graduation-cap",
                content: `
                    <p>Menjelang ujian tengah semester, mahasiswa perlu mempersiapkan diri dengan strategi belajar yang efektif. Tim akademik UI telah menyusun panduan lengkap untuk membantu mahasiswa meraih hasil optimal dalam UTS.</p>
                    
                    <p>Prof. Dr. Sari Wahyuni, Wakil Rektor Bidang Akademik, menekankan pentingnya persiapan yang matang. "UTS bukan hanya tentang menghafal, tetapi pemahaman mendalam terhadap konsep yang telah dipelajari," ujarnya.</p>
                    
                    <p>Berikut adalah strategi yang direkomendasikan:</p>
                    <p><strong>1. Manajemen Waktu yang Efektif</strong><br>
                    • Buat jadwal belajar yang realistis 2-3 minggu sebelum UTS<br>
                    • Alokasikan waktu lebih untuk mata kuliah yang dianggap sulit<br>
                    • Sisakan waktu untuk review dan latihan soal</p>
                    
                    <p><strong>2. Teknik Belajar Aktif</strong><br>
                    • Gunakan metode Feynman: jelaskan konsep dengan bahasa sederhana<br>
                    • Buat mind map untuk memahami hubungan antar konsep<br>
                    • Diskusi kelompok untuk sharing pengetahuan</p>
                    
                    <p><strong>3. Kesehatan Mental dan Fisik</strong><br>
                    • Jaga pola tidur yang teratur (7-8 jam per hari)<br>
                    • Konsumsi makanan bergizi dan cukup air putih<br>
                    • Lakukan olahraga ringan atau meditasi untuk mengurangi stres</p>
                    
                    <p>Pusat Konseling UI juga menyediakan layanan konsultasi gratis bagi mahasiswa yang mengalami kecemasan berlebihan menjelang ujian. Jangan ragu untuk memanfaatkan fasilitas ini demi kesuksesan akademik Anda.</p>
                `
            },
            3: {
                title: "Workshop Web Development untuk Mahasiswa",
                date: "20 Juli 2025",
                author: "Admin UI",
                views: "756",
                icon: "fas fa-code",
                content: `
                    <p>Fakultas Ilmu Komputer UI mengadakan workshop intensif web development dengan teknologi terkini seperti React, Node.js, dan database modern. Workshop ini merupakan bagian dari program peningkatan kompetensi mahasiswa di bidang teknologi informasi.</p>
                    
                    <p>Dr. Bambang Riyanto, koordinator workshop, menjelaskan bahwa kegiatan ini dirancang untuk memberikan pengalaman hands-on kepada mahasiswa. "Kami ingin mahasiswa tidak hanya memahami teori, tetapi juga mampu mengimplementasikan teknologi web terkini," katanya.</p>
                    
                    <p><strong>Materi Workshop Meliputi:</strong></p>
                    <p>• <strong>Frontend Development:</strong> React.js, HTML5, CSS3, dan JavaScript ES6+<br>
                    • <strong>Backend Development:</strong> Node.js, Express.js, dan RESTful API<br>
                    • <strong>Database:</strong> MongoDB dan PostgreSQL<br>
                    • <strong>DevOps:</strong> Git, Docker, dan deployment ke cloud</p>
                    
                    <p><strong>Detail Kegiatan:</strong><br>
                    📅 Tanggal: 25-29 Juli 2025<br>
                    ⏰ Waktu: 09.00 - 16.00 WIB<br>
                    📍 Lokasi: Lab Komputer Fasilkom UI<br>
                    👥 Kuota: 50 peserta<br>
                    💰 Biaya: Gratis untuk mahasiswa UI</p>
                    
                    <p>Workshop ini akan dibimbing oleh dosen berpengalaman dan praktisi industri dari perusahaan teknologi terkemuka. Peserta akan mendapatkan sertifikat keikutsertaan dan portfolio project yang dapat digunakan untuk melamar kerja.</p>
                    
                    <p>Pendaftaran dapat dilakukan melalui portal akademik mahasiswa atau langsung ke sekretariat Fasilkom. Batas akhir pendaftaran adalah 23 Juli 2025. Jangan lewatkan kesempatan emas ini untuk meningkatkan skill programming Anda!</p>
                `
            },
            4: {
                title: "Mahasiswa UI Raih Juara Kompetisi Nasional",
                date: "19 Juli 2025",
                author: "Admin UI",
                views: "1,120",
                icon: "fas fa-trophy",
                content: `
                    <p>Tim robotika dari Fakultas Teknik UI berhasil meraih juara pertama dalam kompetisi robot nasional yang diselenggarakan di Jakarta Convention Center. Prestasi membanggakan ini merupakan hasil kerja keras mahasiswa dalam mengembangkan robot autonomous yang inovatif.</p>
                    
                    <p>Tim yang terdiri dari lima mahasiswa Teknik Elektro dan Teknik Mesin ini berhasil mengalahkan 75 tim dari berbagai universitas di Indonesia. Robot karya mereka mampu menyelesaikan tantangan navigasi kompleks dengan akurasi tinggi.</p>
                    
                    <p><strong>Anggota Tim Pemenang:</strong><br>
                    • Reza Prakoso (Teknik Elektro 2022) - Team Leader<br>
                    • Indira Sari (Teknik Elektro 2022) - Hardware Engineer<br>
                    • Fadhil Rahman (Teknik Mesin 2021) - Mechanical Designer<br>
                    • Anisa Putri (Teknik Elektro 2023) - Software Developer<br>
                    • Arief Budiman (Teknik Mesin 2022) - System Integrator</p>
                    
                    <p>Menurut Reza Prakoso, team leader, kunci kesuksesan mereka adalah kolaborasi yang solid dan inovasi dalam algoritma AI. "Kami mengembangkan algoritma machine learning khusus untuk navigasi robot yang mampu beradaptasi dengan berbagai medan," jelasnya.</p>
                    
                    <p><strong>Spesifikasi Robot Pemenang:</strong><br>
                    • Sistem navigasi berbasis LiDAR dan computer vision<br>
                    • AI algorithm untuk obstacle avoidance<br>
                    • Desain mekanik yang ringan namun kokoh<br>
                    • Battery life hingga 4 jam operasional</p>
                    
                    <p>Prof. Dr. Ir. Hendro Wicaksono, Dekan Fakultas Teknik, menyatakan kebanggaannya atas prestasi ini. "Ini membuktikan bahwa mahasiswa UI memiliki kemampuan teknis dan inovasi yang luar biasa. Kami akan terus mendukung pengembangan talenta di bidang robotika."</p>
                    
                    <p>Sebagai juara, tim ini mendapatkan hadiah uang tunai 100 juta rupiah dan kesempatan untuk mewakili Indonesia dalam kompetisi robotika internasional di Singapura bulan Oktober 2025.</p>
                `
            },
            5: {
                title: "Program Green Campus UI 2025",
                date: "18 Juli 2025",
                author: "Admin UI",
                views: "892",
                icon: "fas fa-leaf",
                content: `
                    <p>Universitas Indonesia meluncurkan inisiatif kampus hijau dengan berbagai program ramah lingkungan termasuk penggunaan energi terbarukan, pengelolaan sampah yang berkelanjutan, dan konservasi air. Program ini menargetkan UI menjadi carbon neutral pada tahun 2030.</p>
                    
                    <p>Dr. Ir. Setyo Sarwanto Moersidik, koordinator program, menjelaskan bahwa Green Campus UI 2025 merupakan komitmen jangka panjang untuk keberlanjutan lingkungan. "Kami tidak hanya ingin menjadi universitas terbaik secara akademik, tetapi juga menjadi role model dalam pelestarian lingkungan," ujarnya.</p>
                    
                    <p><strong>Program Utama Green Campus UI 2025:</strong></p>
                    
                    <p><strong>1. Energi Terbarukan</strong><br>
                    • Instalasi panel surya di 50 gedung kampus<br>
                    • Target 60% kebutuhan listrik dari energi terbarukan<br>
                    • Sistem LED untuk seluruh penerangan kampus</p>
                    
                    <p><strong>2. Pengelolaan Sampah</strong><br>
                    • Program zero waste dengan target 90% sampah didaur ulang<br>
                    • Bank sampah digital untuk mahasiswa dan staff<br>
                    • Kompos organik dari limbah kantin</p>
                    
                    <p><strong>3. Konservasi Air</strong><br>
                    • Sistem rainwater harvesting<br>
                    • Pengolahan air limbah untuk penyiraman taman<br>
                    • Kampanye hemat air di seluruh kampus</p>
                    
                    <p><strong>4. Transportasi Ramah Lingkungan</strong><br>
                    • Penyediaan 200 unit sepeda kampus<br>
                    • Shuttle bus elektrik untuk transportasi internal<br>
                    • Car-free day setiap hari Jumat</p>
                    
                    <p>Program ini juga melibatkan mahasiswa melalui berbagai kegiatan seperti Earth Day, Green Innovation Competition, dan volunteer program untuk pelestarian lingkungan. Diharapkan seluruh civitas akademika dapat berpartisipasi aktif dalam mewujudkan kampus yang berkelanjutan.</p>
                    
                    <p>Investasi untuk program ini mencapai 50 miliar rupiah dan akan memberikan dampak positif tidak hanya bagi kampus UI, tetapi juga menjadi inspirasi bagi institusi pendidikan lainnya di Indonesia.</p>
                `
            },
            6: {
                title: "Perpustakaan UI Hadirkan Layanan Digital Baru",
                date: "17 Juli 2025",
                author: "Admin UI",
                views: "645",
                icon: "fas fa-book",
                content: `
                    <p>Perpustakaan Universitas Indonesia meluncurkan platform digital terbaru yang memudahkan mahasiswa mengakses ribuan e-book dan jurnal internasional. Platform "UI Digital Library 2.0" ini merupakan hasil modernisasi sistem perpustakaan yang telah berlangsung selama 2 tahun.</p>
                    
                    <p>Dra. Luki Wijayanti, M.Lib, Kepala Perpustakaan UI, menjelaskan bahwa platform baru ini dirancang untuk memberikan pengalaman pengguna yang lebih baik. "Kami ingin mahasiswa dapat mengakses sumber belajar berkualitas kapan saja dan di mana saja," katanya.</p>
                    
                    <p><strong>Fitur Unggulan Platform Baru:</strong></p>
                    
                    <p><strong>1. Akses Digital Komprehensif</strong><br>
                    • Lebih dari 500.000 e-book dari penerbit internasional<br>
                    • 15.000 jurnal ilmiah terakreditasi<br>
                    • Database penelitian terlengkap di Asia Tenggara<br>
                    • Koleksi tesis dan disertasi digital UI</p>
                    
                    <p><strong>2. AI-Powered Search Engine</strong><br>
                    • Pencarian berbasis kecerdasan buatan<br>
                    • Rekomendasi literatur yang relevan<br>
                    • Filter pencarian yang lebih akurat<br>
                    • Voice search untuk kemudahan pengguna</p>
                    
                    <p><strong>3. Collaborative Features</strong><br>
                    • Study room virtual untuk diskusi kelompok<br>
                    • Annotation sharing antar mahasiswa<br>
                    • Citation manager terintegrasi<br>
                    • Bookmark dan reading list personal</p>
                    
                    <p><strong>4. Mobile Optimization</strong><br>
                    • Aplikasi mobile untuk iOS dan Android<br>
                    • Offline reading capability<br>
                    • Synchronization antar device<br>
                    • Push notification untuk update koleksi</p>
                    
                    <p>Platform ini juga dilengkapi dengan sistem analitik yang dapat membantu mahasiswa memantau progress belajar mereka. Fitur "Learning Analytics" memberikan insight tentang pola baca dan rekomendasi untuk meningkatkan pemahaman.</p>
                    
                    <p>Untuk mengakses platform baru ini, mahasiswa dapat menggunakan SSO (Single Sign-On) dengan akun akademik mereka. Tim IT perpustakaan juga telah menyiapkan tutorial dan workshop untuk memaksimalkan penggunaan fitur-fitur yang tersedia.</p>
                    
                    <p>Perpustakaan UI juga berencana mengintegrasikan platform ini dengan Learning Management System (LMS) untuk memberikan pengalaman belajar yang lebih seamless bagi mahasiswa dan dosen.</p>
                `
            }
        };

        // Show article detail
        function showArticle(id) {
            const article = articles[id];
            if (!article) return;

            // Hide home content and hero
            document.getElementById('homeContent').style.display = 'none';
            document.getElementById('heroSection').style.display = 'none';
            
            // Show article detail and comments
            document.getElementById('articleDetail').style.display = 'block';
            document.getElementById('commentsSection').style.display = 'block';
            
            // Update article content
            document.getElementById('articleTitle').textContent = article.title;
            document.getElementById('articleDate').textContent = article.date;
            document.getElementById('articleAuthor').textContent = article.author;
            document.getElementById('articleViews').textContent = article.views;
            document.getElementById('articleContent').innerHTML = article.content;
            
            // Update article image icon
            document.getElementById('articleImage').innerHTML = `<i class="${article.icon}"></i>`;
            
            // Scroll to top
            window.scrollTo(0, 0);
            
            // Update nav active state
            document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
        }

        // Show home content
        function showHome() {
            document.getElementById('homeContent').style.display = 'block';
            document.getElementById('heroSection').style.display = 'block';
            document.getElementById('articleDetail').style.display = 'none';
            document.getElementById('commentsSection').style.display = 'none';
            
            // Update nav active state
            document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
            document.querySelector('.nav-link[onclick="showHome()"]').classList.add('active');
            
            window.scrollTo(0, 0);
        }

        // Comment form submission
        document.getElementById('commentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('commentName').value;
            const email = document.getElementById('commentEmail').value;
            const text = document.getElementById('commentText').value;
            
            if (name && email && text) {
                // Create new comment element
                const newComment = document.createElement('div');
                newComment.className = 'comment-item';
                newComment.innerHTML = `
                    <div class="comment-author">${name}</div>
                    <div class="comment-time">Baru saja</div>
                    <div class="comment-text">${text}</div>
                `;
                
                // Add to comments list
                const commentsList = document.getElementById('commentsList');
                commentsList.insertBefore(newComment, commentsList.firstChild);
                
                // Update comment count
                const currentCount = parseInt(document.getElementById('commentCount').textContent);
                document.getElementById('commentCount').textContent = currentCount + 1;
                
                // Reset form
                this.reset();
                
                // Show success message
                alert('Komentar berhasil ditambahkan!');
            }
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!document.getElementById('mobileMenuBtn').contains(e.target) && 
                !document.getElementById('navbarNav').contains(e.target)) {
                document.getElementById('navbarNav').classList.remove('active');
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                document.getElementById('navbarNav').classList.remove('active');
            }
        });
    </script>
</body>
</html>