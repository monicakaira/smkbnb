-- ============================================================================
-- Database: db_smkbnb
-- Website Sekolah SMK Bangun Nusa Bangsa (SMK BNB)
-- Siap diimpor melalui phpMyAdmin (XAMPP) atau MySQL CLI
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `db_smkbnb`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_smkbnb`;

-- 1. Tabel Pengaturan & Identitas Sekolah (key-value JSON/text)
CREATE TABLE IF NOT EXISTS `pengaturan` (
  `kunci` VARCHAR(100) NOT NULL PRIMARY KEY,
  `nilai` LONGTEXT NOT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel Statistik Sekolah (Beranda)
CREATE TABLE IF NOT EXISTS `statistik` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `label` VARCHAR(100) NOT NULL,
  `angka` INT NOT NULL DEFAULT 0,
  `suffix` VARCHAR(20) NOT NULL DEFAULT '',
  `ket` VARCHAR(150) NOT NULL DEFAULT '',
  `urutan` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel Kompetensi Keahlian / Jurusan
CREATE TABLE IF NOT EXISTS `jurusan` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `kode` VARCHAR(20) NOT NULL UNIQUE,
  `nama` VARCHAR(150) NOT NULL,
  `warna` VARCHAR(30) NOT NULL DEFAULT 'blue',
  `logo` VARCHAR(255) NOT NULL,
  `tagline` VARCHAR(255) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `mitra_industri` VARCHAR(255) NOT NULL,
  `kompetensi` JSON NOT NULL,
  `fasilitas` JSON NOT NULL,
  `prospek_kerja` JSON NOT NULL,
  `urutan` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabel Tenaga Pendidik / Guru
CREATE TABLE IF NOT EXISTS `guru` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `inisial` VARCHAR(10) NOT NULL,
  `nama` VARCHAR(150) NOT NULL,
  `jabatan` VARCHAR(120) NOT NULL,
  `bidang` VARCHAR(200) NOT NULL,
  `pendidikan` VARCHAR(120) NOT NULL,
  `urutan` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabel Ekstrakurikuler
CREATE TABLE IF NOT EXISTS `ekstrakurikuler` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(120) NOT NULL,
  `kategori` VARCHAR(80) NOT NULL,
  `jadwal` VARCHAR(120) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `urutan` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabel Artikel & Berita Sekolah
CREATE TABLE IF NOT EXISTS `artikel` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(200) NOT NULL UNIQUE,
  `judul` VARCHAR(255) NOT NULL,
  `kategori` VARCHAR(80) NOT NULL,
  `tanggal` DATE NOT NULL,
  `penulis` VARCHAR(120) NOT NULL,
  `gambar` VARCHAR(255) NOT NULL,
  `ringkasan` TEXT NOT NULL,
  `konten` LONGTEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_artikel_kategori` (`kategori`),
  INDEX `idx_artikel_tanggal` (`tanggal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Tabel Lulusan Terbaik / Alumni Berprestasi
CREATE TABLE IF NOT EXISTS `lulusan` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(150) NOT NULL,
  `jurusan` VARCHAR(20) NOT NULL,
  `tahun_lulus` SMALLINT UNSIGNED NOT NULL,
  `nilai_akhir` VARCHAR(20) NOT NULL,
  `predikat` VARCHAR(200) NOT NULL,
  `karier` VARCHAR(255) NOT NULL,
  `testimoni` TEXT NOT NULL,
  `foto` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_lulusan_jurusan` (`jurusan`),
  INDEX `idx_lulusan_tahun` (`tahun_lulus`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Tabel Galeri Kegiatan Sekolah
CREATE TABLE IF NOT EXISTS `galeri` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `file` VARCHAR(255) NOT NULL,
  `judul` VARCHAR(180) NOT NULL,
  `caption` TEXT NOT NULL,
  `kategori` VARCHAR(80) NOT NULL,
  `tanggal` DATE NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Tabel Pesan Kontak / Konsultasi PPDB
CREATE TABLE IF NOT EXISTS `pesan_kontak` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(150) NOT NULL,
  `jurusan` VARCHAR(120) NOT NULL DEFAULT '',
  `pesan` TEXT NOT NULL,
  `status` ENUM('baru', 'dibaca', 'ditindaklanjuti') NOT NULL DEFAULT 'baru',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Tabel Pengguna Admin
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(60) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `nama_lengkap` VARCHAR(120) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SEED DATA AWAL
-- ============================================================================

INSERT IGNORE INTO `statistik` (`id`, `label`, `angka`, `suffix`, `ket`, `urutan`) VALUES
(1, 'Siswa Aktif', 840, '+', 'Kelas X, XI & XII (TKJ, AK, TKR)', 1),
(2, 'Serapan Industri & Kuliah', 94, '%', 'Lulusan bekerja, kuliah & wirausaha', 2),
(3, 'Mitra Dunia Usaha & Industri', 48, '+', 'Perusahaan nasional & bengkel resmi', 3),
(4, 'Prestasi LKS & Kejuaraan', 35, '+', 'Tingkat kota, provinsi & nasional', 4);

INSERT IGNORE INTO `jurusan` (`id`, `kode`, `nama`, `warna`, `logo`, `tagline`, `deskripsi`, `mitra_industri`, `kompetensi`, `fasilitas`, `prospek_kerja`, `urutan`) VALUES
(1, 'TKJ', 'Teknik Komputer & Jaringan', 'blue', 'assets/images/logo/logo-tkj.png', 'Infrastruktur Jaringan, Fiber Optik, Cloud & Keamanan Siber', 'Membekali siswa dengan keahlian instalasi jaringan LAN/WAN, konfigurasi MikroTik & Cisco, penyambungan fiber optik (FTTH), administrasi server Linux, serta dasar keamanan siber.', 'Telkom Akses, Biznet, Icon+, MikroTik Academy', '["Instalasi & Troubleshooting Jaringan LAN/WAN","Konfigurasi Router MikroTik & Switch Cisco","Splicing & Pengujian Fiber Optik (FTTH)","Administrasi Server Linux & Cloud Computing"]', '["Lab Fiber Optik & Splicer Modern","Lab Server & Rak Router MikroTik/Cisco","Perangkat Uji OTDR & Workstation Dual-Monitor"]', '["Network Engineer & SysAdmin","Teknisi Fiber Optik & ISP","IT Support & Cyber Security Junior","Wirausaha Jasa IT & Jaringan"]', 1),
(2, 'AK', 'Akuntansi & Keuangan Lembaga', 'emerald', 'assets/images/logo/logo-ak.png', 'Pembukuan Digital, Perpajakan, Audit & Software MYOB/Accurate', 'Mencetak tenaga keuangan profesional yang mahir menyusun laporan keuangan standar SAK, mengelola administrasi perpajakan (e-Faktur/e-Billing), serta mengoperasikan aplikasi akuntansi industri.', 'Bank BRI, Kantor Akuntan Publik, BPR Mitra, Koperasi Nasional', '["Siklus Akuntansi Perusahaan Jasa, Dagang & Manufaktur","Komputerisasi Akuntansi (MYOB & Accurate)","Perhitungan & Pelaporan Pajak (PPh & PPN)","Administrasi Perbankan & Kas Kecil"]', '["Lab Komputer Akuntansi MYOB & Accurate","Mini Bank Praktikum Pelayanan Keuangan","Simulasi Perpajakan & Kasir Digital POS"]', '["Staf Akuntansi & Keuangan Perusahaan","Tax Officer / Staf Perpajakan","Teller & Customer Service Perbankan","Kuliah Akuntansi & Manajemen Keuangan"]', 2),
(3, 'TKR', 'Teknik Kendaraan Ringan', 'amber', 'assets/images/logo/logo-tkr.png', 'Teknologi Mesin EFI, Kelistrikan Otomotif, Sasis & Spooring', 'Mempersiapkan teknisi otomotif kompeten dalam perawatan berkala, diagnosa mesin injeksi EFI menggunakan scanner OBD-II, sistem kelistrikan bodi, AC mobil, serta spooring-balancing.', 'Astra Daihatsu, Auto2000 Toyota, Suzuki Indomobil, Honda Prospect', '["Perawatan & Overhaul Mesin Bensin/Diesel EFI","Diagnosa Kendaraan dengan OBD-II Scanner","Sistem Kelistrikan Otomotif & AC Mobil","Pemeliharaan Sasis, Rem ABS & Spooring-Balancing"]', '["Bengkel Praktik Standar Dealer Resmi (Teaching Factory)","Car Lift Hidrolik & Mesin Scanner EFI","Unit Mobil Praktik Injeksi & Trainer Kelistrikan"]', '["Mekanik & Service Advisor Bengkel Resmi","Teknisi Quality Control Industri Otomotif","Spesialis Kelistrikan & AC Kendaraan","Wirausaha Bengkel Modern Mandiri"]', 3);

INSERT IGNORE INTO `guru` (`id`, `inisial`, `nama`, `jabatan`, `bidang`, `pendidikan`, `urutan`) VALUES
(1, 'HS', 'Drs. Hendra Santoso, M.Pd.', 'Kepala Sekolah', 'Manajemen Pendidikan Vokasi & Kepemimpinan', 'S2 Manajemen Pendidikan', 1),
(2, 'AR', 'Ahmad Rizki Pratama, S.Kom., M.T.', 'Kaprogli TKJ', 'Jaringan Komputer, MikroTik & Fiber Optik', 'S2 Teknik Informatika', 2),
(3, 'SW', 'Siti Wahyuni, S.E., M.Ak.', 'Kaprogli Akuntansi', 'Akuntansi Keuangan, Pajak & Software MYOB', 'S2 Akuntansi', 3),
(4, 'BW', 'Budi Wijaya, S.T.', 'Kaprogli TKR', 'Teknologi Mesin EFI, Kelistrikan & Diagnosa OBD', 'S1 Teknik Mesin', 4),
(5, 'DN', 'Dian Novita Sari, S.Pd.', 'Waka Kurikulum', 'Bahasa Indonesia & Literasi Vokasi', 'S1 Pendidikan Bahasa', 5),
(6, 'RF', 'Rizky Fajar Nugroho, S.Kom.', 'Guru Produktif TKJ', 'Administrasi Server Linux, Cloud & Keamanan Jaringan', 'S1 Ilmu Komputer', 6),
(7, 'LN', 'Lestari Ningrum, S.Pd.', 'Guru Produktif AK', 'Perbankan Dasar, Spreadsheet & Accurate', 'S1 Pendidikan Akuntansi', 7),
(8, 'TG', 'Teguh Gunawan, S.Pd.T.', 'Kepala Bengkel TKR', 'Sistem Sasis, Pemindah Tenaga & AC Mobil', 'S1 Pendidikan Teknik Otomotif', 8);

INSERT IGNORE INTO `ekstrakurikuler` (`id`, `nama`, `kategori`, `jadwal`, `deskripsi`, `urutan`) VALUES
(1, 'IT Club & Cyber Security', 'Teknologi', 'Sabtu, 09.00 - 11.30 WIB', 'Pelatihan jaringan MikroTik, Linux server, web development, dan persiapan lomba LKS IT Network Systems.', 1),
(2, 'Accounting & Tax Olympiad Club', 'Akademik', 'Rabu, 15.30 - 17.00 WIB', 'Pembinaan kompetisi akuntansi tingkat regional/nasional, simulasi MYOB/Accurate, dan literasi pasar modal.', 2),
(3, 'Auto-Tech & Eco-Car Team', 'Otomotif', 'Sabtu, 08.30 - 11.30 WIB', 'Eksperimen perawatan mesin injeksi, modifikasi kendaraan hemat energi, dan persiapan LKS Automobile Technology.', 3),
(4, 'Pramuka Penegak BNB', 'Kepemimpinan', 'Jumat, 14.30 - 16.30 WIB', 'Pembentukan karakter disiplin, kemandirian, survival skill, dan bakti sosial masyarakat.', 4),
(5, 'Paskibra & Bela Negara', 'Kedisiplinan', 'Selasa & Kamis, 15.30 - 17.00 WIB', 'Latihan baris-berbaris, pengibaran bendera upacara, dan pembinaan fisik-mental siswa.', 5),
(6, 'Futsal & Basket SMK BNB', 'Olahraga', 'Kamis, 15.30 - 17.30 WIB', 'Pengembangan sportivitas, kebugaran jasmani, dan tim tanding antar pelajar se-Jabodetabek.', 6);

INSERT IGNORE INTO `artikel` (`id`, `slug`, `judul`, `kategori`, `tanggal`, `penulis`, `gambar`, `ringkasan`, `konten`) VALUES
(1, 'siswa-tkj-juara-1-lks-it-network-tingkat-provinsi', 'Siswa TKJ SMK BNB Raih Juara 1 LKS IT Network System Administration Tingkat Provinsi', 'Prestasi', '2026-11-18', 'Humas SMK BNB', 'assets/images/galeri/galeri-prestasi.png', 'Tim kompetensi TKJ SMK Bangun Nusa Bangsa kembali menorehkan prestasi gemilang pada ajang Lomba Kompetensi Siswa (LKS) bidang jaringan dan server.', '<p>Prestasi membanggakan kembali diraih oleh siswa kelas XII Teknik Komputer dan Jaringan (TKJ) SMK Bangun Nusa Bangsa dalam ajang Lomba Kompetensi Siswa (LKS) tingkat provinsi.</p><p>Dalam kompetisi yang berlangsung selama tiga hari tersebut, peserta diuji untuk merancang topologi jaringan enterprise, melakukan konfigurasi routing dinamis, mengelola server Linux berbasis container, serta mengamankan infrastruktur jaringan dari simulasi serangan siber.</p><ul><li>Konfigurasi server DNS, Web, Mail, dan VPN secara terintegrasi</li><li>Implementasi firewall dan segmentasi VLAN</li><li>Dokumentasi teknis dan presentasi di hadapan dewan juri industri</li></ul><p>Kepala SMK BNB menyampaikan apresiasi setinggi-tingginya kepada siswa dan guru pembimbing atas dedikasi latihan intensif di Lab Teaching Factory TKJ.</p>'),
(2, 'pendaftaran-ppdb-smk-bnb-tahun-ajaran-baru-resmi-dibuka', 'Pendaftaran PPDB SMK Bangun Nusa Bangsa Tahun Ajaran 2026/2027 Resmi Dibuka', 'PPDB', '2026-11-10', 'Panitia PPDB', 'assets/images/galeri/galeri-upacara.png', 'Gelombang pertama Penerimaan Peserta Didik Baru (PPDB) dibuka dengan program beasiswa prestasi akademik, non-akademik, dan keringanan biaya masuk.', '<p>SMK Bangun Nusa Bangsa resmi membuka Penerimaan Peserta Didik Baru (PPDB) Gelombang 1 untuk tiga program keahlian unggulan: Teknik Komputer & Jaringan (TKJ), Akuntansi (AK), dan Teknik Kendaraan Ringan (TKR).</p><p>Calon peserta didik dapat melakukan konsultasi jurusan dan pendaftaran awal secara daring maupun datang langsung ke sekretariat PPDB di kampus SMK BNB.</p><ul><li>Beasiswa potongan biaya pendaftaran bagi pendaftar gelombang awal</li><li>Gratis seragam praktik jurusan bagi peraih peringkat 10 besar SMP/MTs</li><li>Penyaluran kerja melalui Bursa Kerja Khusus (BKK) setelah lulus</li></ul>'),
(3, 'mou-praktik-kerja-industri-tkr-bersama-dealer-resmi', 'Penandatanganan MoU Kelas Industri TKR Bersama Jaringan Bengkel Resmi Otomotif', 'Kemitraan', '2026-10-25', 'Hubin & BKK', 'assets/images/galeri/galeri-industri.png', 'Kerja sama kurikulum sinkronisasi industri dan penempatan Praktik Kerja Lapangan (PKL) siswa TKR langsung di bengkel resmi mitra.', '<p>Untuk memastikan keselarasan kompetensi siswa dengan kebutuhan dunia usaha dan dunia industri (DUDI), SMK BNB menandatangani nota kesepahaman (MoU) dengan mitra jaringan bengkel resmi otomotif.</p><p>Program ini mencakup penyelarasan kurikulum teknologi kendaraan injeksi terkini, kuliah tamu mekanik senior, uji kompetensi eksternal, hingga prioritas rekrutmen lulusan.</p>'),
(4, 'uji-sertifikasi-komputer-akuntansi-myob-dan-accurate', 'Siswa Akuntansi Ikuti Uji Sertifikasi Kompetensi Software MYOB & Accurate Bersama LSP', 'Kegiatan', '2026-10-12', 'Progli Akuntansi', 'assets/images/galeri/galeri-ak-myob.png', 'Sebanyak 95 siswa kelas XII Akuntansi mengikuti uji sertifikasi kompetensi BNSP bidang komputerisasi akuntansi perusahaan dagang dan jasa.', '<p>Program Keahlian Akuntansi SMK Bangun Nusa Bangsa menyelenggarakan Uji Sertifikasi Kompetensi berbasis Lembaga Sertifikasi Profesi (LSP) berlisensi BNSP.</p><p>Para siswa diuji secara praktik dalam menyusun siklus akuntansi lengkap menggunakan software MYOB Accounting dan Accurate, mulai dari pencatatan transaksi harian hingga penyusunan laporan laba rugi dan neraca.</p>'),
(5, 'workshop-splicing-fiber-optik-ftth-jurusan-tkj', 'Workshop Instalasi & Splicing Fiber Optik FTTH Bersama Praktisi Telekomunikasi', 'Teknologi', '2026-09-28', 'Progli TKJ', 'assets/images/galeri/galeri-tkj-fiber.png', 'Siswa TKJ mempraktikkan langsung penyambungan kabel serat optik menggunakan fusion splicer dan pengukuran redaman dengan OTDR.', '<p>Dalam rangka memperkuat keterampilan praktis menghadapi kebutuhan infrastruktur internet kecepatan tinggi, Jurusan TKJ mengadakan workshop intensif Fiber To The Home (FTTH).</p><p>Siswa berlatih mengupas core fiber optik, melakukan fusion splicing dengan presisi tinggi, serta membaca hasil pengukuran redaman menggunakan Optical Power Meter (OPM) dan OTDR.</p>'),
(6, 'servis-gratis-dan-uji-emisi-teaching-factory-tkr', 'Program Teaching Factory TKR Gelar Bakti Servis Ringan & Pengecekan EFI Gratis', 'Kegiatan', '2026-09-14', 'Bengkel TKR', 'assets/images/galeri/galeri-tkr-bengkel.png', 'Unit produksi bengkel TKR SMK BNB membuka layanan perawatan berkala kendaraan masyarakat sekitar kampus sebagai wujud pembelajaran berbasis layanan nyata.', '<p>Bengkel Teaching Factory Teknik Kendaraan Ringan (TKR) SMK Bangun Nusa Bangsa menggelar kegiatan servis berkala dan pengecekan sistem injeksi EFI bagi kendaraan guru, orang tua siswa, dan warga sekitar.</p><p>Kegiatan ini melatih ketelitian teknis, standar keselamatan kerja (K3), serta kemampuan komunikasi layanan pelanggan selayaknya mekanik di dealer resmi.</p>');

INSERT IGNORE INTO `lulusan` (`id`, `nama`, `jurusan`, `tahun_lulus`, `nilai_akhir`, `predikat`, `karier`, `testimoni`, `foto`) VALUES
(1, 'Rizky & Galih Pratama', 'TKJ', 2025, '94.8', 'Juara 1 LKS IT Network Provinsi & Lulusan Terbaik TKJ', 'Network Operations Engineer di PT Telkom Akses Indonesia', 'Praktik konfigurasi MikroTik dan fiber optik di SMK BNB benar-benar sama dengan perangkat kerja di industri.', 'assets/images/lulusan/alumni-1.png'),
(2, 'Nadia & Tiara Putri', 'AK', 2025, '95.2', 'Lulusan Terbaik Akuntansi & Sertifikat Kompetensi BNSP', 'Staf Akuntansi & Perpajakan di Kantor Akuntan Publik Mitra', 'Pembelajaran MYOB, Accurate, dan simulasi e-Faktur di lab akuntansi membuat saya langsung siap kerja setelah lulus.', 'assets/images/lulusan/alumni-2.png'),
(3, 'Bagas & Arif Saputra', 'TKR', 2025, '93.6', 'Best Mechanic Teaching Factory TKR 2025', 'Teknisi Servis Berkala di Dealer Resmi Astra Daihatsu', 'Pengalaman bongkar pasang mesin EFI dan penggunaan scanner OBD di bengkel sekolah sangat membantu saat tes masuk Astra.', 'assets/images/lulusan/alumni-3.png'),
(4, 'Fajar Ramadhan', 'TKJ', 2024, '92.9', 'Finalis Cyber Security Pelajar Nasional', 'Mahasiswa Teknik Informatika (Beasiswa) & Junior SysAdmin', 'Selain siap kerja di perusahaan IT, bekal logika pemrograman dan jaringan di SMK BNB memudahkan saya masuk perguruan tinggi.', 'assets/images/lulusan/alumni-4.png'),
(5, 'Salsa Bila Azzahra', 'AK', 2024, '94.1', 'Juara 2 Olimpiade Akuntansi SMK Tingkat Kota', 'Teller & Operasional Keuangan di Bank BRI Regional', 'Guru akuntansi membimbing kami bukan hanya paham teori jurnal, tapi juga etika kerja dan ketelitian profesional.', 'assets/images/lulusan/alumni-5.png'),
(6, 'Dimas Prasetyo', 'TKR', 2024, '91.8', 'Lulusan Teladan Kedisiplinan & Kompetensi Otomotif', 'Service Advisor & Teknisi Kelistrikan di Auto2000', 'BKK SMK BNB aktif menyalurkan kami ke perusahaan mitra sebelum ijazah resmi keluar. Saya bangga jadi alumni SMK BNB.', 'assets/images/lulusan/alumni-6.png');

INSERT IGNORE INTO `galeri` (`id`, `file`, `judul`, `caption`, `kategori`, `tanggal`) VALUES
(1, 'assets/images/galeri/galeri-tkj-fiber.png', 'Praktikum Fiber Optik & Jaringan TKJ', 'Siswa TKJ melakukan penyambungan kabel fiber optik menggunakan fusion splicer di laboratorium jaringan.', 'TKJ', '2026-11-15'),
(2, 'assets/images/galeri/galeri-ak-myob.png', 'Uji Kompetensi Komputerisasi Akuntansi', 'Pelaksanaan sertifikasi akuntansi digital menggunakan software MYOB dan Accurate di Lab Komputer Akuntansi.', 'Akuntansi', '2026-11-08'),
(3, 'assets/images/galeri/galeri-tkr-bengkel.png', 'Teaching Factory Bengkel Otomotif TKR', 'Praktik perawatan berkala mesin injeksi EFI dan diagnosa sistem kelistrikan mobil di bengkel TKR.', 'TKR', '2026-10-29'),
(4, 'assets/images/galeri/galeri-upacara.png', 'Upacara Bendera & Pembinaan Karakter', 'Pembiasaan kedisiplinan siswa-siswi SMK Bangun Nusa Bangsa setiap Senin pagi bersama Paskibra.', 'Kesiswaan', '2026-10-20'),
(5, 'assets/images/galeri/galeri-industri.png', 'Kunjungan & Penyaluran PKL Industri', 'Monitoring kegiatan Praktik Kerja Lapangan (PKL) siswa bersama pembimbing dari mitra industri nasional.', 'Industri', '2026-10-10'),
(6, 'assets/images/galeri/galeri-prestasi.png', 'Penyerahan Piala Juara LKS Provinsi', 'Momen kebanggaan kontingen SMK BNB setelah meraih juara pada Lomba Kompetensi Siswa tingkat provinsi.', 'Prestasi', '2026-11-19');

-- Default admin login: username = admin, password = admin123 (harap ganti setelah login)
INSERT IGNORE INTO `admin_users` (`id`, `username`, `password_hash`, `nama_lengkap`) VALUES
(1, 'admin', '$2y$12$l1c73F2kJ3/wCddDAFlEzuOTYEauRE1AvAyNBhILkhWHyEPhBQK/q', 'Administrator SMK BNB');
