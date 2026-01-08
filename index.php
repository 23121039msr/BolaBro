<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bola Bro AI - Asisten Sepak Bola Cerdas</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Marked.js (Markdown Parser) -->
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <!-- Highlight.js (Code Highlighting) -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/styles/atom-one-dark.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/highlight.min.js"></script>
</head>

<body>

    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="logo">
                <i class="fa-regular fa-futbol"></i>
                <span>Bola Bro</span>
            </div>

            <nav class="nav-menu">
                <div class="nav-item active" data-target="chat-view">
                    <i class="fa-solid fa-comment-dots"></i>
                    <span>Chat Assistant</span>
                </div>
                <div class="nav-item" data-target="stats-view">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Statistik</span>
                </div>
                <div class="nav-item" data-target="favorites-view">
                    <i class="fa-solid fa-shirt"></i>
                    <span>Tim Favorit</span>
                </div>
                <div class="nav-item" data-target="settings-view">
                    <i class="fa-solid fa-gear"></i>
                    <span>Settings</span>
                </div>
            </nav>
        </aside>

        <!-- Main Content Area Wrapper -->
        <div class="content-wrapper">

            <!-- VIEW: CHAT (Default) -->
            <main class="view-section active" id="chat-view">
                <header class="chat-header">
                    <div class="header-left">
                        <button class="mobile-menu-btn" id="mobileMenuBtn">
                            <i class="fa-solid fa-bars"></i>
                        </button>
                        <div class="chat-title">
                            <h2>Asisten Taktik & Info</h2>
                            <span>Online • Powered by AI</span>
                        </div>
                    </div>
                    <div class="chat-actions">
                        <button class="icon-btn" id="clearChatBtn" title="Hapus Chat">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                </header>

                <div class="messages-container" id="messagesBox">
                    <!-- Welcome Message -->
                    <div class="message ai">
                        Halo Bro! 👋 Gw <strong>Bola Bro</strong>, asisten sepak bola pribadi lo. <br><br>
                        Tanya gw apa aja soal taktik, pemain, sejarah klub, atau prediksi skor.
                        <br>
                        Gas, mau bahas apa hari ini?
                    </div>

                    <!-- Typing Indicator -->
                    <div class="typing-indicator" id="typingIndicator">
                        <div class="dot"></div>
                        <div class="dot"></div>
                        <div class="dot"></div>
                    </div>
                </div>

                <footer class="input-area">
                    <div class="input-container">
                        <input type="text" id="userInput" class="chat-input" placeholder="Tanya soal bola di sini..."
                            autocomplete="off">
                        <button id="sendBtn" class="send-btn">
                            <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </div>
                </footer>
            </main>

            <!-- VIEW: STATISTICS -->
            <section class="view-section" id="stats-view">
                <header class="chat-header">
                    <div class="header-left">
                        <div class="chat-title">
                            <h2>Pusat Statistik</h2>
                            <span>Quick Commands</span>
                        </div>
                    </div>
                </header>
                <div class="view-content p-30">
                    <div class="stats-grid">
                        <button class="stat-card"
                            data-prompt="Buatkan tabel klasemen sementara Liga Inggris (EPL) terbaru beserta poinnya.">
                            <i class="fa-solid fa-trophy"></i>
                            <h3>Klasemen EPL</h3>
                        </button>
                        <button class="stat-card"
                            data-prompt="Siapa top skor Liga Champions UEFA saat ini? Buatkan tabelnya.">
                            <i class="fa-solid fa-futbol"></i>
                            <h3>Top Skor UCL</h3>
                        </button>
                        <button class="stat-card"
                            data-prompt="Berikan jadwal pertandingan big match sepak bola untuk minggu ini dari liga-liga top eropa.">
                            <i class="fa-regular fa-calendar-days"></i>
                            <h3>Jadwal Big Match</h3>
                        </button>
                        <button class="stat-card"
                            data-prompt="Jelaskan taktik yang sedang tren di sepak bola modern saat ini (contoh: Inverted Fullback).">
                            <i class="fa-solid fa-chalkboard-user"></i>
                            <h3>Tren Taktik</h3>
                        </button>
                    </div>
                </div>
            </section>

            <!-- VIEW: FAVORITES -->
            <section class="view-section" id="favorites-view">
                <header class="chat-header">
                    <div class="header-left">
                        <div class="chat-title">
                            <h2>Tim Favorit</h2>
                            <span>Pantau Tim Jagoan Lo</span>
                        </div>
                    </div>
                    <div class="chat-actions">
                        <button class="icon-btn" id="addFavBtn" title="Tambah Tim">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                </header>
                <div class="view-content p-30">
                    <div class="favorites-grid" id="favoritesList">
                        <!-- Fav Items injected via JS -->
                    </div>
                    <div id="emptyFavState" class="empty-state" style="display:none;">
                        <i class="fa-solid fa-shirt"></i>
                        <p>Belum ada tim favorit bro. Tambahin dong!</p>
                    </div>
                </div>
            </section>

            <!-- VIEW: SETTINGS -->
            <section class="view-section" id="settings-view">
                <header class="chat-header">
                    <div class="header-left">
                        <div class="chat-title">
                            <h2>Pengaturan</h2>
                            <span>Sesuaikan Asisten Lo</span>
                        </div>
                    </div>
                </header>
                <div class="view-content p-30">
                    <div class="settings-form">
                        <div class="form-group">
                            <label>Nama Panggilan Lo</label>
                            <input type="text" id="settingNickname" class="settings-input"
                                placeholder="Misal: Bro Budi">
                        </div>
                        <div class="form-group">
                            <label>Reset Data</label>
                            <button id="factoryResetBtn" class="btn-danger">
                                <i class="fa-solid fa-triangle-exclamation"></i> Hapus Semua Data & Chat
                            </button>
                        </div>
                    </div>
                    <div class="about-section mt-40">
                        <h3>Tentang Bola Bro v1.0</h3>
                        <p>Dibuat untuk Tugas Akhir Sistem Teknologi Informasi.</p>
                    </div>
                </div>
            </section>

        </div>
    </div>

    <!-- Script -->
    <script src="assets/js/script.js"></script>
</body>

</html>