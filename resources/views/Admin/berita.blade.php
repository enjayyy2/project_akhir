<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Berita - UI Weekly News</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .logo-ui {
            height: 50px;
            width: auto;
            margin-right: -15px;
            vertical-align: middle;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #333;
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

        /* Form Styles */
        .news-form {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .form-title {
            color: #6b5b73;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
        }

        .form-title i {
            margin-right: 10px;
            color: #a0927a;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #6b5b73;
            font-weight: 500;
        }

        input[type="text"],
        input[type="date"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            background-color: #fafafa;
        }

        input[type="text"]:focus,
        input[type="date"]:focus,
        input[type="file"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #a0927a;
            box-shadow: 0 0 0 3px rgba(160, 146, 122, 0.1);
            background-color: #fff;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
            font-family: inherit;
        }

        .file-input-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .file-input-display {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border: 2px dashed #a0927a;
            border-radius: 8px;
            background-color: #fafafa;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-input-display:hover {
            background-color: rgba(160, 146, 122, 0.05);
            border-color: #8b7d86;
        }

        .file-input-display i {
            margin-right: 10px;
            color: #a0927a;
            font-size: 1.2rem;
        }

        input[type="file"] {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6b5b73, #8b7d86);
            color: #fff;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #5a4a5f, #7a6d76);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(107, 91, 115, 0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: #fff;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #218838, #1ca085);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }

        .btn-warning {
            background: linear-gradient(135deg, #ffc107, #fd7e14);
            color: #fff;
        }

        .btn-warning:hover {
            background: linear-gradient(135deg, #e0a800, #e8630a);
            transform: translateY(-2px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc3545, #e74c3c);
            color: #fff;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #c82333, #dc2f42);
            transform: translateY(-2px);
        }

        /* News Cards */
        .news-section {
            margin-top: 40px;
        }

        .section-title {
            color: #6b5b73;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
            color: #a0927a;
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }

        .news-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .news-image {
            height: 200px;
            background-color: #f0f0f0;
            background-image: linear-gradient(45deg, #e0e0e0 25%, transparent 25%), 
                              linear-gradient(-45deg, #e0e0e0 25%, transparent 25%), 
                              linear-gradient(45deg, transparent 75%, #e0e0e0 75%), 
                              linear-gradient(-45deg, transparent 75%, #e0e0e0 75%);
            background-size: 20px 20px;
            background-position: 0 0, 0 10px, 10px -10px, -10px 0px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 1.2rem;
            position: relative;
            overflow: hidden;
        }

        .news-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .news-content {
            padding: 20px;
        }

        .news-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            font-size: 0.85rem;
            color: #666;
        }

        .news-author {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .news-date {
            color: #a0927a;
        }

        .news-headline {
            color: #333;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 10px;
            line-height: 1.3;
        }

        .news-redaction {
            color: #6b5b73;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .news-excerpt {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 15px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .news-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .btn-sm {
            padding: 8px 15px;
            font-size: 0.85rem;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1001;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s ease;
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: #fff;
            padding: 0;
            border-radius: 12px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideIn 0.3s ease;
        }

        .modal-header {
            padding: 20px 30px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            color: #6b5b73;
            font-size: 1.3rem;
            font-weight: 600;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #999;
            cursor: pointer;
        }

        .modal-body {
            padding: 30px;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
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

            .form-row {
                grid-template-columns: 1fr;
            }

            .news-grid {
                grid-template-columns: 1fr;
            }

            .navbar {
                padding: 15px 20px;
            }

            .modal-content {
                width: 95%;
                margin: 10px;
            }

            .modal-header, .modal-body {
                padding: 20px;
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

        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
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
            <h1 class="page-title">Manajemen Berita</h1>
            
            <!-- Success/Error Messages -->
            <div id="alertContainer"></div>

            <!-- Form Tambah/Edit Berita -->
            <div class="news-form">
                <h2 class="form-title">
                    <i class="fas fa-plus-circle"></i>
                    <span id="formTitle">Tambah Berita Baru</span>
                </h2>
                
                <form id="newsForm">
                    <input type="hidden" id="newsId" value="">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="author">Nama Penulis</label>
                            <input type="text" id="author" name="author" required>
                        </div>
                        <div class="form-group">
                            <label for="redaction">Tema</label>
                            <select id="redaction" name="redaction" required>
                                <option value="">Pilih Tema</option>
                                <option value="Politik">Politik</option>
                                <option value="Ekonomi">Ekonomi</option>
                                <option value="Teknologi">Teknologi</option>
                                <option value="Pendidikan">Pendidikan</option>
                                <option value="Olahraga">Olahraga</option>
                                <option value="Hiburan">Hiburan</option>
                                <option value="Kesehatan">Kesehatan</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="headline">Headline Berita</label>
                        <input type="text" id="headline" name="headline" required>
                    </div>

                    <div class="form-group">
                        <label for="date">Tanggal</label>
                        <input type="date" id="date" name="date" required>
                    </div>

                    <div class="form-group">
                        <label for="content">Isi Berita</label>
                        <textarea id="content" name="content" rows="8" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="image">Gambar Berita</label>
                        <div class="file-input-wrapper">
                            <div class="file-input-display" onclick="document.getElementById('image').click()">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span id="fileLabel">Pilih atau drag & drop gambar</span>
                            </div>
                            <input type="file" id="image" name="image" accept="image/*">
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i>
                            <span id="submitBtnText">Post Berita</span>
                        </button>
                        <button type="button" class="btn btn-warning" id="cancelBtn" style="display: none; margin-left: 10px;">
                            <i class="fas fa-times"></i>
                            Batal
                        </button>
                    </div>
                </form>
            </div>

            <!-- Daftar Berita -->
            <div class="news-section">
                <h2 class="section-title">
                    <i class="fas fa-list"></i>
                    Daftar Berita
                </h2>
                
                <div class="news-grid" id="newsGrid">
                    <!-- News cards will be populated by JavaScript -->
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk melihat detail berita -->
    <div class="modal" id="detailModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Detail Berita</h3>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- Detail content will be populated by JavaScript -->
            </div>
        </div>
    </div>

    <script>
        // Sample data untuk demo
        let newsData = [
            {
                id: 1,
                author: "Ahmad Fadli",
                redaction: "Teknologi",
                headline: "Perkembangan AI di Indonesia Semakin Pesat",
                date: "2024-01-15",
                content: "Perkembangan kecerdasan buatan (AI) di Indonesia menunjukkan tren yang sangat positif dalam beberapa tahun terakhir. Berbagai startup teknologi lokal mulai mengadopsi teknologi AI untuk berbagai keperluan bisnis. Hal ini didukung oleh meningkatnya minat generasi muda Indonesia terhadap teknologi terdepan...",
                image: null
            },
            {
                id: 2,
                author: "Sari Dewi",
                redaction: "Pendidikan", 
                headline: "Universitas Indonesia Luncurkan Program Beasiswa Baru",
                date: "2024-01-14",
                content: "Universitas Indonesia mengumumkan peluncuran program beasiswa terbaru yang ditujukan untuk mahasiswa berprestasi dari keluarga kurang mampu. Program ini diharapkan dapat meningkatkan akses pendidikan tinggi berkualitas bagi seluruh lapisan masyarakat Indonesia...",
                image: null
            }
        ];

        let nextId = 3;
        let editingId = null;

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            renderNews();
            setupEventListeners();
            setCurrentDate();
        });

        function setCurrentDate() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('date').value = today;
        }

        function setupEventListeners() {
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

            // Form submission
            document.getElementById('newsForm').addEventListener('submit', handleSubmit);
            
            // Cancel button
            document.getElementById('cancelBtn').addEventListener('click', cancelEdit);

            // File input
            document.getElementById('image').addEventListener('change', handleFileSelect);

            // Menu items
            const menuItems = document.querySelectorAll('.menu-item');
            menuItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    menuItems.forEach(menu => menu.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        }

        function handleFileSelect(event) {
            const file = event.target.files[0];
            const label = document.getElementById('fileLabel');
            
            if (file) {
                label.textContent = file.name;
            } else {
                label.textContent = 'Pilih atau drag & drop gambar';
            }
        }

        function handleSubmit(event) {
            event.preventDefault();
            
            const formData = new FormData(event.target);
            const newsItem = {
                id: editingId || nextId++,
                author: formData.get('author'),
                redaction: formData.get('redaction'),
                headline: formData.get('headline'),
                date: formData.get('date'),
                content: formData.get('content'),
                image: formData.get('image')
            };

            if (editingId) {
                // Update existing news
                const index = newsData.findIndex(item => item.id === editingId);
                if (index !== -1) {
                    newsData[index] = { ...newsData[index], ...newsItem };
                    showAlert('Berita berhasil diperbarui!', 'success');
                }
            } else {
                // Add new news
                newsData.unshift(newsItem);
                showAlert('Berita berhasil ditambahkan!', 'success');
            }

            resetForm();
            renderNews();
        }

        function resetForm() {
            document.getElementById('newsForm').reset();
            document.getElementById('newsId').value = '';
            document.getElementById('fileLabel').textContent = 'Pilih atau drag & drop gambar';
            document.getElementById('formTitle').textContent = 'Tambah Berita Baru';
            document.getElementById('submitBtnText').textContent = 'Post Berita';
            document.getElementById('cancelBtn').style.display = 'none';
            editingId = null;
            setCurrentDate();
        }

        function editNews(id) {
            const news = newsData.find(item => item.id === id);
            if (!news) return;

            editingId = id;
            
            document.getElementById('author').value = news.author;
            document.getElementById('redaction').value = news.redaction;
            document.getElementById('headline').value = news.headline;
            document.getElementById('date').value = news.date;
            document.getElementById('content').value = news.content;
            
            document.getElementById('formTitle').textContent = 'Edit Berita';
            document.getElementById('submitBtnText').textContent = 'Update Berita';
            document.getElementById('cancelBtn').style.display = 'inline-flex';

            // Scroll to form
            document.querySelector('.news-form').scrollIntoView({ behavior: 'smooth' });
        }

        function cancelEdit() {
            resetForm();
        }

        function deleteNews(id) {
            if (confirm('Apakah Anda yakin ingin menghapus berita ini?')) {
                newsData = newsData.filter(item => item.id !== id);
                showAlert('Berita berhasil dihapus!', 'success');
                renderNews();
            }
        }

        function viewNews(id) {
            const news = newsData.find(item => item.id === id);
            if (!news) return;

            const modalBody = document.getElementById('modalBody');
            modalBody.innerHTML = `
                <div style="margin-bottom: 15px;">
                    <strong>Penulis:</strong> ${news.author} | 
                    <strong>Redaksi:</strong> ${news.redaction} | 
                    <strong>Tanggal:</strong> ${formatDate(news.date)}
                </div>
                <h3 style="margin-bottom: 15px; color: #6b5b73;">${news.headline}</h3>
                ${news.image ? '<div style="margin-bottom: 15px;"><img src="#" alt="News Image" style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px; background-color: #f0f0f0;"></div>' : ''}
                <div style="line-height: 1.6; white-space: pre-wrap;">${news.content}</div>
            `;

            document.getElementById('detailModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('detailModal').classList.remove('active');
        }

        function renderNews() {
            const container = document.getElementById('newsGrid');
            
            if (newsData.length === 0) {
                container.innerHTML = '<p style="text-align: center; color: #666; grid-column: 1 / -1; padding: 40px;">Belum ada berita yang diposting.</p>';
                return;
            }

            container.innerHTML = newsData.map(news => `
                <div class="news-card">
                    <div class="news-image">
                        ${news.image ? '<img src="#" alt="News Image">' : '<i class="fas fa-image"></i>'}
                    </div>
                    <div class="news-content">
                        <div class="news-meta">
                            <div class="news-author">
                                <i class="fas fa-user"></i>
                                ${news.author}
                            </div>
                            <div class="news-date">
                                <i class="fas fa-calendar"></i>
                                ${formatDate(news.date)}
                            </div>
                        </div>
                        <h3 class="news-headline">${news.headline}</h3>
                        <div class="news-redaction">
                            <i class="fas fa-tag"></i>
                            ${news.redaction}
                        </div>
                        <div class="news-excerpt">${truncateText(news.content, 150)}</div>
                        <div class="news-actions">
                            <button class="btn btn-success btn-sm" onclick="viewNews(${news.id})">
                                <i class="fas fa-eye"></i>
                                Lihat
                            </button>
                            <button class="btn btn-warning btn-sm" onclick="editNews(${news.id})">
                                <i class="fas fa-edit"></i>
                                Edit
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="deleteNews(${news.id})">
                                <i class="fas fa-trash"></i>
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function formatDate(dateString) {
            const options = { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            return new Date(dateString).toLocaleDateString('id-ID', options);
        }

        function truncateText(text, maxLength) {
            if (text.length <= maxLength) return text;
            return text.substr(0, maxLength) + '...';
        }

        function showAlert(message, type) {
            const alertContainer = document.getElementById('alertContainer');
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type}`;
            alertDiv.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i>
                ${message}
            `;
            
            alertContainer.appendChild(alertDiv);
            
            // Remove alert after 3 seconds
            setTimeout(() => {
                alertDiv.remove();
            }, 3000);
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('detailModal');
            if (event.target === modal) {
                closeModal();
            }
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggleBtn');
            const overlay = document.getElementById('overlay');
            
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                }
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            
            if (window.innerWidth > 768) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            }
        });

        // Drag and drop functionality for file input
        const fileInputDisplay = document.querySelector('.file-input-display');
        
        fileInputDisplay.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.backgroundColor = 'rgba(160, 146, 122, 0.1)';
            this.style.borderColor = '#8b7d86';
        });

        fileInputDisplay.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.style.backgroundColor = '#fafafa';
            this.style.borderColor = '#a0927a';
        });

        fileInputDisplay.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.backgroundColor = '#fafafa';
            this.style.borderColor = '#a0927a';
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                const fileInput = document.getElementById('image');
                fileInput.files = files;
                handleFileSelect({ target: fileInput });
            }
        });

        // Auto-resize textarea
        document.getElementById('content').addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.max(120, this.scrollHeight) + 'px';
        });

        // Form validation
        function validateForm() {
            const requiredFields = ['author', 'redaction', 'headline', 'date', 'content'];
            let isValid = true;
            
            requiredFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                const value = field.value.trim();
                
                if (!value) {
                    field.style.borderColor = '#dc3545';
                    isValid = false;
                } else {
                    field.style.borderColor = '#e0e0e0';
                }
            });
            
            return isValid;
        }

        // Update form submission to include validation
        document.getElementById('newsForm').addEventListener('submit', function(event) {
            event.preventDefault();
            
            if (!validateForm()) {
                showAlert('Mohon lengkapi semua field yang wajib diisi!', 'danger');
                return;
            }
            
            handleSubmit(event);
        });

        // Real-time validation
        const requiredFields = ['author', 'redaction', 'headline', 'date', 'content'];
        requiredFields.forEach(fieldId => {
            document.getElementById(fieldId).addEventListener('blur', function() {
                if (this.value.trim()) {
                    this.style.borderColor = '#28a745';
                } else {
                    this.style.borderColor = '#dc3545';
                }
            });
            
            document.getElementById(fieldId).addEventListener('focus', function() {
                this.style.borderColor = '#a0927a';
            });
        });
    </script>
</body>
</html>