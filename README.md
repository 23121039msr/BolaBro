# Bola Bro AI ⚽🤖

**Bola Bro AI** adalah asisten virtual berbasis kecerdasan buatan (AI) yang dirancang khusus untuk penggemar sepak bola. Aplikasi ini dibangun sebagai Proyek Akhir Sistem Teknologi Informasi, menawarkan teman ngobrol yang asik, info statistik taktis, dan antarmuka premium bergaya futuristik.

![Bola Bro AI Banner](assets/img/banner.png) 
*(Catatan: Tambahkan screenshot aplikasi di folder assets/img jika ada)*

## ✨ Fitur Unggulan

1.  **Chatbot Kontekstual**:
    *   Menggunakan model AI canggih (`mistralai/devstral-2512`) via OpenRouter API.
    *   Mengingat konteks percakapan sebelumnya (Memory).
    *   Persona "Bro" yang santai, gaul, tapi tetap sopan dan informatif.
    *   Dukungan format **Markdown** (Tabel, Bold, List, Code Block).

2.  **Pusat Statistik (Quick Commands)**:
    *   Akses cepat untuk info klasemen, top skor, jadwal big match, dan analisis taktik modern tanpa perlu mengetik panjang.

3.  **Manajemen Tim Favorit**:
    *   Simpan daftar tim jagoan kamu secara lokal (LocalStorage).
    *   UI kartu tim yang elegan.

4.  **Personalisasi**:
    *   Atur nama panggilan kamu sendiri.
    *   Fitur "Factory Reset" untuk menghapus jejak data.

5.  **Desain Premium (Glassmorphism 2.0)**:
    *   Tampilan modern dengan efek *frosted glass*, gradasi neon, dan animasi halus.
    *   **Responsif**: Tampilan sidebar otomatis menyesuaikan untuk layar HP (Mobile-friendly).

## 🛠️ Teknologi yang Digunakan

*   **Frontend**: HTML5, CSS3 (Custom Properties & Animations), Vanilla JavaScript (ES6+).
*   **Backend**: PHP (untuk handling API proxy agar API Key aman).
*   **AI Engine**: OpenRouter API (Mistral AI Model).
*   **Libraries**:
    *   `Marked.js` (Markdown parsing).
    *   `Highlight.js` (Syntax highlighting).
    *   `FontAwesome` (Icons).
    *   `Google Fonts` (Font 'Outfit').

## 🚀 Cara Instalasi

1.  **Persiapan Server Lokal**:
    *   Install **XAMPP** atau **Laragon**.
    *   Pastikan servis **Apache** berjalan.

2.  **Clone / Download**:
    *   Download source code proyek ini.
    *   Ekstrak folder ke `C:\xampp\htdocs\bola_bro_ai`.

3.  **Konfigurasi API**:
    *   Buka file `config.php`.
    *   Masukkan API Key OpenRouter Anda pada baris:
        ```php
        define('OPENROUTER_API_KEY', 'sk-or-v1-...'); 
        ```
    *   *(Note: Versi ini sudah terkonfigurasi dengan kunci 'free' default).*

4.  **Jalankan**:
    *   Buka browser dan akses: `http://localhost/bola_bro_ai/`.

## 📖 Panduan Penggunaan

*   **Chat**: Ketik pertanyaan di kolom bawah, tekan Enter. Contoh: *"Jelaskan taktik False Nine di Manchester City."*
*   **Mobile Menu**: Di layar kecil, tekan ikon "Hamburger" di kiri atas untuk membuka menu.
*   **Clear Chat**: Tekan ikon "Sampah" di kanan atas untuk membersihkan layar chat.

## ⚠️ Catatan Penting
*   Aplikasi ini membutuhkan koneksi internet untuk terhubung ke otak AI (OpenRouter API).
*   Data favorit dan setting disimpan di browser user (Client-side storage), tidak menggunakan database MySQL untuk keringanan aplikasi.

---
**Made with ❤️ for Football Lovers.**
Property of **Bola Bro AI Team** - Final Project 2026.
