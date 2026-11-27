<?php
$activePage = 'beranda';
$pageTitle = 'Beranda - SMK Bangun Nusa Bangsa (SMK BNB)';
require_once __DIR__ . '/includes/header.php';

$latestArticles = load_articles(null, null, 3);
$topGraduates   = load_lulusan('', '', '', 3);
$galeri         = load_galeri();
?>

<!-- 1. HERO SECTION MODERN -->
<section class="hero-pattern text-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <!-- Teks Hero -->
            <div class="lg:col-span-6 space-y-6">
                <div class="inline-flex items-center gap-2 bg-white/10 border border-white/15 backdrop-blur px-3.5 py-1.5 rounded-full text-xs font-semibold text-sky-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span><?= e($schoolData['ppdb']['status']) ?> • TA <?= e($schoolData['ppdb']['tahun_ajaran']) ?></span>
                </div>

                <h1 class="font-heading font-extrabold text-3xl sm:text-4xl lg:text-5xl leading-tight tracking-tight">
                    Cetak Masa Depan Vokasi Unggul Bersama
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-300 to-amber-300">SMK Bangun Nusa Bangsa</span>
                </h1>

                <p class="text-slate-300 text-base sm:text-lg leading-relaxed">
                    <?= e($identitas['deskripsi']) ?>
                </p>

                <!-- Tombol CTA PPDB & Eksplorasi -->
                <div class="flex flex-wrap items-center gap-3.5 pt-1">
                    <a href="<?= e(get_whatsapp_url('Halo Admin SMK BNB, saya ingin mendaftar PPDB dan konsultasi jurusan.')) ?>"
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-heading font-bold px-6 py-3.5 rounded-xl shadow-lg shadow-amber-500/20 transition">
                        <span>Daftar PPDB Sekarang</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                    <a href="profil.php#jurusan"
                       class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold px-6 py-3.5 rounded-xl transition">
                        <span>Kenali 3 Jurusan</span>
                    </a>
                </div>

                <!-- Deretan 5 Logo Resmi: SMK BNB, Yayasan, TKJ, AK, TKR -->
                <div class="pt-4 border-t border-white/10">
                    <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold mb-3">Identitas Resmi & Kompetensi Keahlian</p>
                    <div class="flex flex-wrap items-center gap-3">
                        <?php foreach ($logos as $logoKey => $logoInfo): ?>
                            <div class="flex items-center gap-2 bg-white/10 border border-white/15 rounded-xl px-2.5 py-1.5 backdrop-blur-sm" title="<?= e($logoInfo['alt']) ?>">
                                <img src="<?= e($logoInfo['path']) ?>" alt="<?= e($logoInfo['alt']) ?>" class="w-8 h-8 rounded-lg bg-white p-0.5 object-contain">
                                <span class="text-xs font-semibold text-slate-100"><?= e($logoInfo['nama']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Foto Utama Kegiatan SMK BNB (Ganti assets/images/hero-smk-bnb.png dengan foto asli sekolah) -->
            <div class="lg:col-span-6">
                <div class="relative rounded-3xl overflow-hidden border border-white/15 shadow-2xl bg-slate-900">
                    <img src="assets/images/hero-smk-bnb.png"
                         alt="Kegiatan Praktik Siswa SMK Bangun Nusa Bangsa"
                         class="w-full h-[320px] sm:h-[420px] object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-transparent to-transparent"></div>
                    <div class="absolute bottom-0 inset-x-0 p-5 sm:p-6 flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                        <div>
                            <span class="inline-block px-2.5 py-1 rounded-lg bg-blue-600/90 text-white text-xs font-bold mb-1.5">Akreditasi <?= e($identitas['akreditasi']) ?></span>
                            <p class="font-heading font-bold text-white text-lg">Pembelajaran Berbasis Industri (Teaching Factory)</p>
                            <p class="text-xs text-slate-300">Siap Kerja • Siap Kuliah • Siap Wirausaha</p>
                        </div>
                        <a href="kontak.php" class="inline-flex items-center gap-1.5 text-xs font-semibold bg-white text-bnb-navy px-3.5 py-2 rounded-lg hover:bg-sky-50 transition shrink-0">
                            Kunjungi Kampus
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. DATA STATISTIK REAL-TIME / DINAMIS (Sumber: config/data_sekolah.php) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <?php foreach ($schoolData['statistik'] as $stat): ?>
            <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/80 shadow-lg shadow-slate-900/5 card-hover">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-700 bg-blue-50 px-2.5 py-1 rounded-lg">
                        Data Terkini
                    </span>
                    <div class="w-9 h-9 rounded-xl bg-bnb-navy/5 text-bnb-navy flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                </div>
                <div class="font-heading font-extrabold text-3xl sm:text-4xl text-bnb-navy stat-counter"
                     data-target="<?= (int)$stat['angka'] ?>"
                     data-suffix="<?= e($stat['suffix']) ?>">
                    0
                </div>
                <h3 class="font-heading font-bold text-slate-800 text-base mt-1"><?= e($stat['label']) ?></h3>
                <p class="text-xs text-slate-500 mt-0.5"><?= e($stat['ket']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- 3. SOROTAN 3 KOMPETENSI KEAHLIAN (TKJ, AK, TKR) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-blue-700">Program Unggulan</span>
            <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-bnb-navy mt-1">Kompetensi Keahlian SMK BNB</h2>
            <p class="text-slate-600 text-sm sm:text-base mt-1 max-w-2xl">
                Pilih jurusan sesuai minat dan bakatmu, didukung fasilitas lab praktik modern dan penyaluran kerja BKK.
            </p>
        </div>
        <a href="profil.php#jurusan" class="inline-flex items-center gap-1.5 text-sm font-bold text-blue-700 hover:text-blue-900 transition">
            Lihat Kurikulum & Prospek Kerja
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php
        $badgeStyles = [
            'blue'    => 'bg-blue-50 text-blue-700 border-blue-200',
            'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'amber'   => 'bg-amber-50 text-amber-700 border-amber-200',
        ];
        foreach ($schoolData['jurusan'] as $jur):
            $style = $badgeStyles[$jur['warna']] ?? $badgeStyles['blue'];
        ?>
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm card-hover flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <img src="<?= e($jur['logo']) ?>" alt="Logo <?= e($jur['kode']) ?>" class="w-14 h-14 rounded-2xl object-contain bg-slate-50 border border-slate-200 p-1.5">
                        <span class="px-3 py-1 rounded-full text-xs font-extrabold border <?= $style ?>"><?= e($jur['kode']) ?></span>
                    </div>
                    <h3 class="font-heading font-bold text-xl text-bnb-navy"><?= e($jur['nama']) ?></h3>
                    <p class="text-xs font-semibold text-blue-700 mt-1"><?= e($jur['tagline']) ?></p>
                    <p class="text-sm text-slate-600 mt-3 leading-relaxed"><?= e($jur['deskripsi']) ?></p>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs text-slate-500">Mitra: <strong class="text-slate-700"><?= e(explode(',', $jur['mitra_industri'])[0]) ?></strong></span>
                    <a href="profil.php#jurusan-<?= e(strtolower($jur['kode'])) ?>" class="text-xs font-bold text-blue-700 hover:underline">Detail &rarr;</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- 4. CUPLIKAN ARTIKEL & BERITA TERBARU -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-blue-700">Kabar Kampus</span>
            <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-bnb-navy mt-1">Artikel & Berita Terbaru</h2>
            <p class="text-slate-600 text-sm sm:text-base mt-1">Informasi prestasi siswa, agenda PPDB, dan kerja sama industri terkini.</p>
        </div>
        <a href="artikel.php" class="inline-flex items-center gap-1.5 text-sm font-bold text-blue-700 hover:text-blue-900 transition">
            Semua Artikel
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($latestArticles as $art): ?>
            <article class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm card-hover flex flex-col">
                <a href="detail_artikel.php?slug=<?= e(urlencode($art['slug'])) ?>" class="block relative h-48 overflow-hidden bg-slate-100">
                    <img src="<?= e($art['gambar']) ?>" alt="<?= e($art['judul']) ?>" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    <span class="absolute top-3 left-3 bg-bnb-navy/85 backdrop-blur text-white text-[11px] font-bold px-2.5 py-1 rounded-lg">
                        <?= e($art['kategori']) ?>
                    </span>
                </a>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <p class="text-xs text-slate-400 font-medium mb-2"><?= e(format_tanggal_id($art['tanggal'])) ?> • <?= e($art['penulis']) ?></p>
                        <h3 class="font-heading font-bold text-lg text-bnb-navy leading-snug hover:text-blue-700 transition">
                            <a href="detail_artikel.php?slug=<?= e(urlencode($art['slug'])) ?>"><?= e($art['judul']) ?></a>
                        </h3>
                        <p class="text-sm text-slate-600 mt-2 line-clamp-3"><?= e($art['ringkasan']) ?></p>
                    </div>
                    <a href="detail_artikel.php?slug=<?= e(urlencode($art['slug'])) ?>" class="inline-flex items-center gap-1 text-xs font-bold text-blue-700 mt-4 hover:underline">
                        Baca Selengkapnya &rarr;
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<!-- 5. SOROTAN LULUSAN TERBAIK / ALUMNI BERPRESTASI -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20">
    <div class="bg-gradient-to-br from-bnb-navy via-bnb-blue to-slate-900 rounded-3xl p-7 sm:p-10 text-white shadow-xl">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-amber-300">Jejak Prestasi Alumni</span>
                <h2 class="font-heading font-extrabold text-2xl sm:text-3xl mt-1">Sorotan Lulusan Terbaik SMK BNB</h2>
                <p class="text-slate-300 text-sm sm:text-base mt-1">Bukti nyata lulusan kami yang terserap di industri ternama dan perguruan tinggi negeri.</p>
            </div>
            <a href="lulusan.php" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-sm px-4 py-2.5 rounded-xl transition shrink-0">
                Cari Semua Alumni &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <?php foreach ($topGraduates as $grad): ?>
                <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-5 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3.5 mb-4">
                            <img src="<?= e($grad['foto']) ?>" alt="<?= e($grad['nama']) ?>" class="w-14 h-14 rounded-2xl object-cover bg-white border-2 border-amber-400">
                            <div>
                                <h3 class="font-heading font-bold text-base text-white"><?= e($grad['nama']) ?></h3>
                                <p class="text-xs text-sky-300 font-semibold"><?= e($grad['jurusan']) ?> • Lulus <?= e($grad['tahun_lulus']) ?></p>
                                <span class="inline-block mt-1 text-[11px] bg-amber-400/20 text-amber-200 px-2 py-0.5 rounded font-semibold">
                                    Nilai Akhir: <?= e($grad['nilai_akhir']) ?>
                                </span>
                            </div>
                        </div>
                        <p class="text-xs font-bold text-amber-300 mb-1"><?= e($grad['predikat']) ?></p>
                        <p class="text-sm text-slate-200 leading-relaxed"><?= e($grad['karier']) ?></p>
                    </div>
                    <p class="text-xs italic text-slate-300 mt-4 pt-3 border-t border-white/10">"<?= e($grad['testimoni']) ?>"</p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 6. SOCIAL MEDIA & UPDATE TERBARU (IG, TIKTOK, FB) + GALERI LIGHTBOX -->
<section id="sosmed-galeri" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20">
    <div class="text-center max-w-2xl mx-auto mb-10">
        <span class="text-xs font-bold uppercase tracking-widest text-blue-700">Social Media & Update Terbaru</span>
        <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-bnb-navy mt-1">Ikuti Aktivitas Resmi SMK BNB</h2>
        <p class="text-slate-600 text-sm sm:text-base mt-1">
            Terhubung langsung dengan kanal Instagram, TikTok, dan Facebook SMK Bangun Nusa Bangsa (konfigurasi di <code class="text-xs bg-slate-200 px-1.5 py-0.5 rounded">config/sosmed_links.php</code>).
        </p>
    </div>

    <!-- Feed / Widget Kartu Media Sosial Resmi -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <!-- Instagram Feed Card -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between">
            <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-pink-500/10 via-rose-500/10 to-amber-500/10 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-amber-500 via-pink-600 to-purple-600 text-white flex items-center justify-center font-bold text-sm">IG</div>
                    <div>
                        <h3 class="font-heading font-bold text-slate-900 text-sm">Instagram Resmi</h3>
                        <p class="text-xs text-slate-500">@<?= e($sosmedLinks['instagram']['username']) ?></p>
                    </div>
                </div>
                <span class="text-xs font-bold text-pink-600 bg-pink-50 px-2.5 py-1 rounded-full"><?= e($sosmedLinks['instagram']['followers']) ?></span>
            </div>
            <div class="p-5 space-y-3">
                <div class="grid grid-cols-3 gap-2">
                    <?php foreach (array_slice($galeri, 0, 3) as $gThumb): ?>
                        <img src="<?= e($gThumb['file']) ?>" alt="<?= e($gThumb['judul']) ?>" class="w-full h-20 object-cover rounded-lg border border-slate-100">
                    <?php endforeach; ?>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed"><?= e($sosmedLinks['instagram']['deskripsi']) ?></p>
            </div>
            <div class="px-5 pb-5">
                <a href="<?= e($sosmedLinks['instagram']['url']) ?>" target="_blank" rel="noopener noreferrer"
                   class="flex items-center justify-center gap-2 w-full bg-gradient-to-r from-pink-600 to-purple-600 hover:opacity-95 text-white text-xs font-bold py-2.5 rounded-xl transition">
                    Buka Feed Instagram @<?= e($sosmedLinks['instagram']['username']) ?>
                </a>
            </div>
        </div>

        <!-- TikTok Feed Card -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between">
            <div class="p-5 border-b border-slate-100 bg-slate-900 text-white flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-cyan-400 to-pink-500 text-slate-950 flex items-center justify-center font-extrabold text-sm">TT</div>
                    <div>
                        <h3 class="font-heading font-bold text-white text-sm">TikTok SMK BNB</h3>
                        <p class="text-xs text-slate-300">@<?= e($sosmedLinks['tiktok']['username']) ?></p>
                    </div>
                </div>
                <span class="text-xs font-bold text-cyan-300 bg-white/10 px-2.5 py-1 rounded-full"><?= e($sosmedLinks['tiktok']['followers']) ?></span>
            </div>
            <div class="p-5 space-y-3">
                <div class="rounded-xl bg-slate-950 text-white p-4 relative overflow-hidden">
                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider bg-cyan-500/20 text-cyan-300 px-2 py-0.5 rounded mb-2">Video Sorotan</span>
                    <p class="font-heading font-bold text-sm">POV Sehari Jadi Anak TKJ, AK & TKR di SMK Bangun Nusa Bangsa!</p>
                    <p class="text-[11px] text-slate-400 mt-1">Embed resmi siap pakai dengan mengisi <code class="text-cyan-300">embed_video_id</code> di config.</p>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed"><?= e($sosmedLinks['tiktok']['deskripsi']) ?></p>
            </div>
            <div class="px-5 pb-5">
                <a href="<?= e($sosmedLinks['tiktok']['url']) ?>" target="_blank" rel="noopener noreferrer"
                   class="flex items-center justify-center gap-2 w-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold py-2.5 rounded-xl transition">
                    Tonton Video TikTok @<?= e($sosmedLinks['tiktok']['username']) ?>
                </a>
            </div>
        </div>

        <!-- Facebook Page Card -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col justify-between">
            <div class="p-5 border-b border-slate-100 bg-blue-50 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-extrabold text-sm">FB</div>
                    <div>
                        <h3 class="font-heading font-bold text-slate-900 text-sm">Facebook Page</h3>
                        <p class="text-xs text-slate-500"><?= e($sosmedLinks['facebook']['username']) ?></p>
                    </div>
                </div>
                <span class="text-xs font-bold text-blue-700 bg-blue-100 px-2.5 py-1 rounded-full"><?= e($sosmedLinks['facebook']['followers']) ?></span>
            </div>
            <div class="p-5 space-y-3">
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-3.5 space-y-1.5">
                    <p class="text-xs font-bold text-bnb-navy">Update Pengumuman Sekolah</p>
                    <p class="text-xs text-slate-600">Info jadwal pembagian rapor, daftar ulang PPDB Gelombang 1, dan jadwal rekrutmen BKK bersama mitra industri.</p>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed"><?= e($sosmedLinks['facebook']['deskripsi']) ?></p>
            </div>
            <div class="px-5 pb-5">
                <a href="<?= e($sosmedLinks['facebook']['url']) ?>" target="_blank" rel="noopener noreferrer"
                   class="flex items-center justify-center gap-2 w-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2.5 rounded-xl transition">
                    Kunjungi Halaman Facebook
                </a>
            </div>
        </div>
    </div>

    <!-- Galeri Foto Kegiatan Sekolah (Klik untuk Lightbox) -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="font-heading font-bold text-xl text-bnb-navy">Galeri Kegiatan Sekolah (Instagram Archive)</h3>
            <p class="text-xs text-slate-500 mt-0.5">Klik foto untuk memperbesar preview • Ganti foto di folder <code class="bg-slate-200 px-1 rounded">assets/images/galeri/</code></p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php foreach ($galeri as $foto): ?>
            <button type="button"
                    class="gallery-item group text-left relative rounded-2xl overflow-hidden border border-slate-200 bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-600"
                    data-src="<?= e($foto['file']) ?>"
                    data-title="<?= e($foto['judul']) ?>"
                    data-caption="<?= e($foto['caption']) ?>"
                    data-category="<?= e($foto['kategori']) ?>"
                    data-date="<?= e($foto['tanggal']) ?>">
                <div class="relative h-56 overflow-hidden bg-slate-100">
                    <img src="<?= e($foto['file']) ?>" alt="<?= e($foto['judul']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-slate-950/0 group-hover:bg-slate-950/35 transition flex items-center justify-center">
                        <span class="opacity-0 group-hover:opacity-100 transition bg-white/95 text-bnb-navy text-xs font-bold px-3.5 py-1.5 rounded-full shadow">
                            Perbesar Foto
                        </span>
                    </div>
                    <span class="absolute top-3 left-3 bg-white/90 backdrop-blur text-bnb-navy text-[11px] font-bold px-2.5 py-0.5 rounded-lg">
                        <?= e($foto['kategori']) ?>
                    </span>
                </div>
                <div class="p-4">
                    <h4 class="font-heading font-bold text-sm text-bnb-navy line-clamp-1"><?= e($foto['judul']) ?></h4>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2"><?= e($foto['caption']) ?></p>
                </div>
            </button>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
