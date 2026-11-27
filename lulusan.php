<?php
$activePage = 'lulusan';
$pageTitle = 'Lulusan Terbaik & Alumni Berprestasi - SMK Bangun Nusa Bangsa';
require_once __DIR__ . '/includes/header.php';

$filterJurusan = strtoupper(trim($_GET['jurusan'] ?? ''));
$filterTahun   = trim($_GET['tahun'] ?? '');
$filterQuery   = trim($_GET['q'] ?? '');

// Ambil data lulusan dari DB (atau fallback ke config)
$filteredGraduates = load_lulusan($filterJurusan, $filterTahun, $filterQuery);

// Kumpulkan daftar tahun lulus unik untuk dropdown filter
$allForYears = load_lulusan();
$tahunList = [];
foreach ($allForYears as $g) {
    $thn = (string)$g['tahun_lulus'];
    if (!in_array($thn, $tahunList, true)) $tahunList[] = $thn;
}
rsort($tahunList);
?>

<section class="hero-pattern text-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="inline-block text-xs font-bold uppercase tracking-widest text-amber-300 mb-2">Alumni Berprestasi</span>
        <h1 class="font-heading font-extrabold text-3xl sm:text-4xl">Lulusan Terbaik SMK Bangun Nusa Bangsa</h1>
        <p class="text-slate-300 text-sm sm:text-base mt-2 max-w-2xl">
            Telusuri profil lulusan terbaik dari jurusan TKJ, Akuntansi, dan TKR beserta rekam jejak karier industri dan kuliah mereka.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">
    <!-- Filter & Pencarian Interaktif (PHP GET + Live JS) -->
    <form method="GET" action="lulusan.php" class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm mb-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
            <div class="lg:col-span-5">
                <label for="alumni-search" class="block text-xs font-bold text-slate-600 mb-1.5">Cari Nama / Perusahaan / Prestasi</label>
                <input id="alumni-search" type="search" name="q" value="<?= e($filterQuery) ?>"
                       placeholder="Contoh: Rizky, Telkom, Astra, UI..."
                       class="w-full bg-slate-50 border border-slate-200 focus:border-blue-600 rounded-xl px-4 py-2.5 text-sm outline-none">
            </div>
            <div class="lg:col-span-3">
                <label for="alumni-jurusan" class="block text-xs font-bold text-slate-600 mb-1.5">Filter Jurusan</label>
                <select id="alumni-jurusan" name="jurusan" class="w-full bg-slate-50 border border-slate-200 focus:border-blue-600 rounded-xl px-3.5 py-2.5 text-sm outline-none">
                    <option value="">Semua Jurusan</option>
                    <option value="TKJ" <?= $filterJurusan === 'TKJ' ? 'selected' : '' ?>>TKJ (Komputer & Jaringan)</option>
                    <option value="AK" <?= $filterJurusan === 'AK' ? 'selected' : '' ?>>AK (Akuntansi)</option>
                    <option value="TKR" <?= $filterJurusan === 'TKR' ? 'selected' : '' ?>>TKR (Kendaraan Ringan)</option>
                </select>
            </div>
            <div class="lg:col-span-2">
                <label for="alumni-tahun" class="block text-xs font-bold text-slate-600 mb-1.5">Tahun Lulus</label>
                <select id="alumni-tahun" name="tahun" class="w-full bg-slate-50 border border-slate-200 focus:border-blue-600 rounded-xl px-3.5 py-2.5 text-sm outline-none">
                    <option value="">Semua Tahun</option>
                    <?php foreach ($tahunList as $thn): ?>
                        <option value="<?= e($thn) ?>" <?= $filterTahun === $thn ? 'selected' : '' ?>><?= e($thn) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="lg:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold py-2.5 px-4 rounded-xl transition">Filter</button>
                <a href="lulusan.php" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold py-2.5 px-3 rounded-xl transition">Reset</a>
            </div>
        </div>
        <p class="text-xs text-slate-500 mt-3">
            Menampilkan <strong id="alumni-count" class="text-bnb-navy"><?= count($filteredGraduates) ?></strong> lulusan berprestasi.
        </p>
    </form>

    <!-- Grid Lulusan Terbaik -->
    <div id="alumni-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($filteredGraduates as $grad): ?>
            <?php
            $searchText = $grad['nama'] . ' ' . $grad['jurusan'] . ' ' . $grad['tahun_lulus'] . ' ' . $grad['predikat'] . ' ' . $grad['karier'];
            ?>
            <div class="alumni-card bg-white rounded-2xl p-6 border border-slate-200 shadow-sm card-hover flex flex-col justify-between"
                 data-search="<?= e($searchText) ?>"
                 data-jurusan="<?= e($grad['jurusan']) ?>"
                 data-tahun="<?= e($grad['tahun_lulus']) ?>">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div class="flex items-center gap-3.5">
                            <img src="<?= e($grad['foto']) ?>" alt="<?= e($grad['nama']) ?>" class="w-16 h-16 rounded-2xl object-cover border-2 border-blue-600 bg-slate-50">
                            <div>
                                <h2 class="font-heading font-bold text-lg text-bnb-navy leading-snug"><?= e($grad['nama']) ?></h2>
                                <p class="text-xs font-semibold text-blue-700">Jurusan <?= e($grad['jurusan']) ?> • Angkatan <?= e($grad['tahun_lulus']) ?></p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 text-xs font-extrabold shrink-0">
                            <?= e($grad['nilai_akhir']) ?>
                        </span>
                    </div>

                    <div class="bg-blue-50/70 border border-blue-100 rounded-xl p-3 mb-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-blue-700">Prestasi & Predikat</p>
                        <p class="text-xs font-semibold text-bnb-navy mt-0.5"><?= e($grad['predikat']) ?></p>
                    </div>

                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Jejak Karier / Kuliah</p>
                        <p class="text-sm text-slate-700 font-medium mt-0.5 leading-relaxed"><?= e($grad['karier']) ?></p>
                    </div>
                </div>

                <blockquote class="mt-4 pt-3.5 border-t border-slate-100 text-xs italic text-slate-500">
                    "<?= e($grad['testimoni']) ?>"
                </blockquote>
            </div>
        <?php endforeach; ?>
    </div>

    <div id="alumni-empty" class="<?= empty($filteredGraduates) ? '' : 'hidden' ?> bg-white rounded-2xl p-12 border border-slate-200 text-center mt-4">
        <p class="font-heading font-bold text-lg text-bnb-navy">Data alumni tidak ditemukan</p>
        <p class="text-sm text-slate-500 mt-1">Silakan ubah kata kunci atau pilih jurusan/tahun lulus lainnya.</p>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
