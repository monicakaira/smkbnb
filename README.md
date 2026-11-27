# Website SMK Bangun Nusa Bangsa (SMK BNB)

Profil sekolah modern, interaktif, dan responsif – siap dijalankan di XAMPP `htdocs`.

---

## 🚀 Cara Menjalankan di XAMPP

1. Pastikan folder ini ada di `C:\xampp\htdocs\smkmonic\`
2. Aktifkan **Apache** di XAMPP Control Panel
3. Buka browser → `http://localhost/smkmonic/`

---

## 🔑 Konfigurasi Wajib Sebelum Go-Live

### A. Gemini API Key (untuk Chat AI SMK BNB)

> Dapatkan gratis di: https://aistudio.google.com/apikey

**Cara mengisi (pilih salah satu):**

**Metode 1 – Langsung di config (mudah, lokal dev):**
```php
// File: config/data_sekolah.php → bagian 'gemini_api'
'api_key' => 'AIzaSy_GEMINI_API_KEY_ANDA_DISINI',
```

**Metode 2 – Environment Variable (lebih aman untuk production):**
```
# Di file .env atau httpd.conf XAMPP / .htaccess:
SetEnv GEMINI_API_KEY "AIzaSy_GEMINI_API_KEY_ANDA_DISINI"
```
File `config/data_sekolah.php` sudah membaca `getenv('GEMINI_API_KEY')` secara otomatis.

---

### B. Daftar File yang WAJIB Diganti / Diisi

| File | Bagian yang Diisi/Diganti | Keterangan |
|------|--------------------------|------------|
| `config/data_sekolah.php` | `gemini_api → api_key` | **WAJIB** – API Key Gemini |
| `config/sosmed_links.php` | `username`, `url`, `nomor` WA | Link & akun sosmed resmi sekolah |
| `config/data_sekolah.php` | `identitas → alamat`, `maps_embed_url` | Alamat & embed Google Maps asli |
| `assets/images/logo/logo-smk-bnb.png` | Ganti file PNG | Logo resmi SMK BNB |
| `assets/images/logo/logo-yayasan.png` | Ganti file PNG | Logo resmi Yayasan |
| `assets/images/logo/logo-tkj.png` | Ganti file PNG | Logo jurusan TKJ |
| `assets/images/logo/logo-ak.png` | Ganti file PNG | Logo jurusan AK |
| `assets/images/logo/logo-tkr.png` | Ganti file PNG | Logo jurusan TKR |
| `assets/images/hero-smk-bnb.png` | Ganti file PNG/JPG | Foto utama hero section beranda |
| `assets/images/galeri/*.png` | Ganti dengan foto dari IG sekolah | 6 foto galeri utama |
| `assets/images/lulusan/*.png` | Ganti dengan foto alumni | Foto profil lulusan terbaik |

---

## 📁 Struktur Folder Lengkap

```
smkmonic/
├── index.php                   ← Beranda (Hero, Counter, Jurusan, Artikel, Sosmed, Galeri)
├── profil.php                  ← Profil, Visi/Misi, Guru, Jurusan Detail, Ekstrakurikuler
├── artikel.php                 ← Daftar Artikel & Berita (dengan Filter & Pencarian)
├── detail_artikel.php          ← Halaman Detail Artikel Tunggal
├── lulusan.php                 ← Lulusan Terbaik + Filter Jurusan & Tahun (PHP+JS)
├── kontak.php                  ← Google Maps, WA Cepat, Form Pesan, Link Sosmed
│
├── api/
│   └── chat_ai.php             ← Endpoint Gemini API (System Prompt + Google Search Grounding)
│
├── config/
│   ├── data_sekolah.php        ← DATA TERPUSAT (Statistik, Jurusan, Guru, Lulusan, Galeri)
│   └── sosmed_links.php        ← KONFIGURASI SOSMED (IG, TikTok, FB, WA, Email)
│
├── data/
│   └── artikel.json            ← Database Artikel (6 artikel awal, mudah ditambah)
│
├── includes/
│   ├── header.php              ← Header sticky, navbar, top bar sosmed
│   ├── footer.php              ← Footer, Lightbox Galeri, Floating Chat AI Widget
│   └── helpers.php             ← Fungsi PHP bersama (loader, formatter, dsb.)
│
└── assets/
    ├── css/
    │   └── style.css           ← Custom CSS (animasi, lightbox, chat widget)
    ├── js/
    │   └── main.js             ← JavaScript (navbar, counter, lightbox, filter, chat AI)
    └── images/
        ├── hero-smk-bnb.png    ← 🔄 GANTI: Foto hero section utama beranda
        ├── logo/
        │   ├── logo-smk-bnb.png   ← 🔄 GANTI: Logo resmi SMK BNB
        │   ├── logo-yayasan.png   ← 🔄 GANTI: Logo resmi Yayasan
        │   ├── logo-tkj.png       ← 🔄 GANTI: Logo Jurusan TKJ
        │   ├── logo-ak.png        ← 🔄 GANTI: Logo Jurusan AK
        │   └── logo-tkr.png       ← 🔄 GANTI: Logo Jurusan TKR
        ├── galeri/
        │   ├── galeri-tkj-fiber.png  ← 🔄 GANTI dengan foto kegiatan TKJ dari IG
        │   ├── galeri-ak-myob.png    ← 🔄 GANTI dengan foto kegiatan AK dari IG
        │   ├── galeri-tkr-bengkel.png ← 🔄 GANTI dengan foto kegiatan TKR dari IG
        │   ├── galeri-upacara.png     ← 🔄 GANTI dengan foto upacara/kesiswaan
        │   ├── galeri-industri.png    ← 🔄 GANTI dengan foto PKL/industri
        │   └── galeri-prestasi.png    ← 🔄 GANTI dengan foto prestasi/LKS
        └── lulusan/
            ├── alumni-1.png  ← 🔄 GANTI: Foto Rizky & Galih (TKJ)
            ├── alumni-2.png  ← 🔄 GANTI: Foto Nadia & Tiara (AK)
            ├── alumni-3.png  ← 🔄 GANTI: Foto Bagas & Arif (TKR)
            ├── alumni-4.png  ← 🔄 GANTI: Foto Fajar (TKJ)
            ├── alumni-5.png  ← 🔄 GANTI: Foto Salsa (AK)
            └── alumni-6.png  ← 🔄 GANTI: Foto Dimas (TKR)
```

---

## 📰 Cara Menambahkan Artikel/Berita Baru

Edit file `data/artikel.json` dan tambahkan objek baru di awal array:

```json
{
  "id": 7,
  "slug": "url-ramah-seo-artikel-baru",
  "judul": "Judul Artikel Lengkap",
  "kategori": "Prestasi",
  "tanggal": "2026-12-01",
  "penulis": "Nama Penulis",
  "gambar": "assets/images/galeri/nama-foto.png",
  "ringkasan": "Ringkasan singkat 1-2 kalimat untuk tampilan list.",
  "konten": "<p>Konten HTML lengkap artikel di sini...</p>"
}
```

Kategori yang tersedia: `Prestasi`, `PPDB`, `Kemitraan`, `Kegiatan`, `Teknologi`

---

## 🤖 Cara Kerja Chat AI SMK BNB

```
Widget Chat (HTML/JS)
       ↕ AJAX POST (JSON)
api/chat_ai.php
       ↕ cURL HTTPS
Google Gemini API (gemini-2.5-flash)
   - System Prompt (data SMK BNB otomatis dari config/)
   - Google Search Grounding (berita & info real-time)
       ↓
Respons JSON → Ditampilkan di widget chat
```

**Keamanan yang sudah diterapkan:**
- Input di-trim dan divalidasi sebelum dikirim ke API
- Output di-escape dengan `htmlspecialchars()` di PHP dan `escapeHtml()` di JS
- Safety settings Gemini aktif (blokir konten berbahaya)
- API Key tidak pernah terekspos ke sisi klien/browser

---

## 🛠️ Teknologi yang Digunakan

| Komponen | Detail |
|----------|--------|
| Backend | PHP 8.x Native (tanpa framework) |
| Frontend | Tailwind CSS CDN, Vanilla JavaScript |
| Font | Google Fonts – Outfit + Plus Jakarta Sans |
| Database Artikel | File JSON (`data/artikel.json`) – tanpa MySQL |
| AI | Google Gemini 2.5 Flash + Google Search Grounding |
| Maps | Google Maps Embed (URL dikonfigurasi di `config/data_sekolah.php`) |
| Galeri | Lightbox custom JS (tanpa library eksternal) |

---

> **Dikembangkan khusus untuk SMK Bangun Nusa Bangsa (SMK BNB)**  
> TKJ • Akuntansi • TKR • Vokasi Unggul Berkarakter Industri
