<?php
$activePage = 'profil';
$pageTitle = 'Profil, Jurusan & Ekstrakurikuler - SMK Bangun Nusa Bangsa';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Header Banner Halaman -->
<section class="hero-pattern text-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="inline-block text-xs font-bold uppercase tracking-widest text-sky-300 mb-2">Tentang Sekolah</span>
        <h1 class="font-heading font-extrabold text-3xl sm:text-4xl">Profil, Guru, Jurusan & Ekstrakurikuler</h1>
        <p class="text-slate-300 text-sm sm:text-base mt-2 max-w-2xl">
            Mengenal lebih dekat <?= e($identitas['nama_sekolah']) ?> di bawah naungan <?= e($identitas['nama_yayasan']) ?>.
        </p>
    </div>
</section>

<!-- 1. PROFIL & VISI MISI -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-7 bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-5">
            <div class="flex items-center gap-4">
                <img src="<?= e($logos['yayasan']['path']) ?>" alt="<?= e($logos['yayasan']['alt']) ?>" class="w-14 h-14 rounded-xl border border-slate-200 p-1 object-contain">
                <img src="<?= e($logos['sekolah']['path']) ?>" alt="<?= e($logos['sekolah']['alt']) ?>" class="w-14 h-14 rounded-xl border border-blue-200 p-1 object-contain">
                <div>
                    <h2 class="font-heading font-extrabold text-2xl text-bnb-navy"><?= e($identitas['nama_sekolah']) ?></h2>
                    <p class="text-xs font-semibold text-slate-500">Berdiri sejak <?= (int)$identitas['tahun_berdiri'] ?> • Akreditasi <?= e($identitas['akreditasi']) ?> • NPSN <?= e($identitas['npsn']) ?></p>
                </div>
            </div>
            <p class="text-slate-600 leading-relaxed"><?= e($identitas['deskripsi']) ?></p>
            <div class="bg-blue-50/70 border border-blue-100 rounded-xl p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-blue-700 mb-1">Sambutan Kepala Sekolah</p>
                <p class="text-sm text-slate-700 italic leading-relaxed">"<?= e($identitas['sambutan_kepsek']) ?>"</p>
                <p class="text-xs font-bold text-bnb-navy mt-3">&mdash; <?= e($identitas['kepala_sekolah']) ?></p>
            </div>
        </div>

        <div class="lg:col-span-5 bg-bnb-navy text-white rounded-2xl p-6 sm:p-8 shadow-lg space-y-5">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-amber-300">Visi Sekolah</span>
                <p class="text-base font-medium text-slate-100 mt-1.5 leading-relaxed">"<?= e($identitas['visi']) ?>"</p>
            </div>
            <div class="pt-4 border-t border-white/10">
                <span class="text-xs font-bold uppercase tracking-widest text-sky-300">Misi Sekolah</span>
                <ul class="mt-3 space-y-2.5 text-sm text-slate-300">
                    <?php foreach ($identitas['misi'] as $idx => $misi): ?>
                        <li class="flex items-start gap-2.5">
                            <span class="w-5 h-5 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5"><?= $idx + 1 ?></span>
                            <span><?= e($misi) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- 2. JUMLAH & PROFIL GURU -->
<section id="guru" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-bold uppercase tracking-widest text-blue-700">Tenaga Pendidik</span>
            <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-bnb-navy mt-1">Jumlah & Profil Guru SMK BNB</h2>
            <p class="text-slate-600 text-sm mt-1">
                Total <strong><?= (int)$schoolData['ringkasan_guru']['total_guru'] ?> Guru</strong> & <strong><?= (int)$schoolData['ringkasan_guru']['total_staf'] ?> Staf Tenaga Kependidikan</strong> • <?= e($schoolData['ringkasan_guru']['sertifikasi']) ?>
            </p>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-slate-600 shadow-sm">
            Kualifikasi: <strong class="text-bnb-navy"><?= e($schoolData['ringkasan_guru']['kualifikasi']) ?></strong>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <?php foreach (load_guru() as $guru): ?>
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm card-hover">
                <div class="flex items-center gap-3.5 mb-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-bnb-navy to-blue-600 text-white font-heading font-bold flex items-center justify-center shrink-0">
                        <?= e($guru['inisial']) ?>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-sm text-bnb-navy leading-snug"><?= e($guru['nama']) ?></h3>
                        <p class="text-xs font-semibold text-blue-700 mt-0.5"><?= e($guru['jabatan']) ?></p>
                    </div>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed"><?= e($guru['bidang']) ?></p>
                <span class="inline-block mt-3 text-[11px] font-semibold bg-slate-100 text-slate-600 px-2.5 py-0.5 rounded-md">
                    <?= e($guru['pendidikan']) ?>
                </span>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- 3. DETAIL KOMPETENSI TIAP JURUSAN (TKJ, AK, TKR) -->
<section id="jurusan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
    <div class="mb-8">
        <span class="text-xs font-bold uppercase tracking-widest text-blue-700">Program Keahlian</span>
        <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-bnb-navy mt-1">Detail Kompetensi Jurusan (TKJ, AK, TKR)</h2>
        <p class="text-slate-600 text-sm mt-1">Kurikulum berbasis standar industri dan sertifikasi LSP/BNSP.</p>
    </div>

    <div class="space-y-8">
        <?php foreach ($schoolData['jurusan'] as $jur): ?>
            <div id="jurusan-<?= e(strtolower($jur['kode'])) ?>" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Logo & Deskripsi Jurusan -->
                    <div class="lg:w-1/3 space-y-4">
                        <div class="flex items-center gap-4">
                            <img src="<?= e($jur['logo']) ?>" alt="Logo <?= e($jur['kode']) ?>" class="w-16 h-16 rounded-2xl bg-slate-50 border border-slate-200 p-1.5 object-contain">
                            <div>
                                <span class="text-xs font-extrabold uppercase tracking-wider text-blue-700">Kompetensi <?= e($jur['kode']) ?></span>
                                <h3 class="font-heading font-extrabold text-xl text-bnb-navy"><?= e($jur['nama']) ?></h3>
                            </div>
                        </div>
                        <p class="text-sm font-semibold text-slate-700"><?= e($jur['tagline']) ?></p>
                        <p class="text-sm text-slate-600 leading-relaxed"><?= e($jur['deskripsi']) ?></p>
                        <div class="pt-2">
                            <p class="text-xs font-bold text-slate-500 uppercase">Mitra Industri Utama</p>
                            <p class="text-sm font-semibold text-bnb-navy mt-0.5"><?= e($jur['mitra_industri']) ?></p>
                        </div>
                    </div>

                    <!-- Kompetensi, Fasilitas & Prospek Kerja -->
                    <div class="lg:w-2/3 grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100">
                            <h4 class="font-heading font-bold text-sm text-bnb-navy mb-3">Kompetensi Inti</h4>
                            <ul class="space-y-2 text-xs text-slate-600">
                                <?php foreach ($jur['kompetensi'] as $k): ?>
                                    <li class="flex items-start gap-2">
                                        <span class="text-blue-600 font-bold">&bull;</span>
                                        <span><?= e($k) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100">
                            <h4 class="font-heading font-bold text-sm text-bnb-navy mb-3">Fasilitas Praktik</h4>
                            <ul class="space-y-2 text-xs text-slate-600">
                                <?php foreach ($jur['fasilitas'] as $f): ?>
                                    <li class="flex items-start gap-2">
                                        <span class="text-emerald-600 font-bold">&bull;</span>
                                        <span><?= e($f) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100">
                            <h4 class="font-heading font-bold text-sm text-bnb-navy mb-3">Prospek Karier</h4>
                            <ul class="space-y-2 text-xs text-slate-600">
                                <?php foreach ($jur['prospek_kerja'] as $p): ?>
                                    <li class="flex items-start gap-2">
                                        <span class="text-amber-600 font-bold">&bull;</span>
                                        <span><?= e($p) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- 4. DAFTAR EKSTRAKURIKULER SEKOLAH -->
<section id="ekskul" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
    <div class="mb-8">
        <span class="text-xs font-bold uppercase tracking-widest text-blue-700">Pengembangan Bakat</span>
        <h2 class="font-heading font-extrabold text-2xl sm:text-3xl text-bnb-navy mt-1">Ekstrakurikuler SMK Bangun Nusa Bangsa</h2>
        <p class="text-slate-600 text-sm mt-1">Total <?= count($schoolData['ekstrakurikuler']) ?> kegiatan ekstrakurikuler aktif untuk mengasah minat, kepemimpinan, olahraga, dan teknologi.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php foreach (load_ekstrakurikuler() as $eks): ?>
            <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm card-hover">
                <div class="flex items-center justify-between gap-2 mb-2.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700">
                        <?= e($eks['kategori']) ?>
                    </span>
                    <span class="text-xs text-slate-500 font-medium"><?= e($eks['jadwal']) ?></span>
                </div>
                <h3 class="font-heading font-bold text-base text-bnb-navy"><?= e($eks['nama']) ?></h3>
                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed"><?= e($eks['deskripsi']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
