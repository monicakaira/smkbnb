<?php
$activePage = 'artikel';
$pageTitle = 'Artikel & Berita Sekolah - SMK Bangun Nusa Bangsa';
require_once __DIR__ . '/includes/header.php';

$selectedCategory = trim($_GET['kategori'] ?? '');
$searchQuery = trim($_GET['q'] ?? '');

$categories = get_article_categories();
$articles = load_articles($selectedCategory, $searchQuery);
?>

<section class="hero-pattern text-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="inline-block text-xs font-bold uppercase tracking-widest text-sky-300 mb-2">Informasi & Publikasi</span>
        <h1 class="font-heading font-extrabold text-3xl sm:text-4xl">Artikel & Berita Sekolah</h1>
        <p class="text-slate-300 text-sm sm:text-base mt-2 max-w-2xl">
            Liputan kegiatan, prestasi siswa, pengumuman PPDB, dan berita kemitraan industri SMK Bangun Nusa Bangsa.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">
    <!-- Filter Kategori & Pencarian -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm mb-8 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="artikel.php<?= $searchQuery !== '' ? '?q=' . e(urlencode($searchQuery)) : '' ?>"
               class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition <?= $selectedCategory === '' ? 'bg-bnb-navy text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>">
                Semua
            </a>
            <?php foreach ($categories as $cat): ?>
                <?php
                $isActiveCat = (strcasecmp($selectedCategory, $cat) === 0);
                $catUrl = 'artikel.php?kategori=' . urlencode($cat) . ($searchQuery !== '' ? '&q=' . urlencode($searchQuery) : '');
                ?>
                <a href="<?= e($catUrl) ?>"
                   class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition <?= $isActiveCat ? 'bg-bnb-navy text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>">
                    <?= e($cat) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <form method="GET" action="artikel.php" class="flex items-center gap-2 w-full lg:w-auto">
            <?php if ($selectedCategory !== ''): ?>
                <input type="hidden" name="kategori" value="<?= e($selectedCategory) ?>">
            <?php endif; ?>
            <input type="search" name="q" value="<?= e($searchQuery) ?>"
                   placeholder="Cari judul atau topik artikel..."
                   class="w-full lg:w-72 bg-slate-50 border border-slate-200 focus:border-blue-600 rounded-xl px-4 py-2 text-sm outline-none">
            <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white text-sm font-semibold px-4 py-2 rounded-xl transition shrink-0">
                Cari
            </button>
        </form>
    </div>

    <?php if (empty($articles)): ?>
        <div class="bg-white rounded-2xl p-12 border border-slate-200 text-center">
            <p class="font-heading font-bold text-lg text-bnb-navy">Artikel tidak ditemukan</p>
            <p class="text-sm text-slate-500 mt-1">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
            <a href="artikel.php" class="inline-block mt-4 text-sm font-bold text-blue-700 hover:underline">Reset Pencarian</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($articles as $art): ?>
                <article class="bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-sm card-hover flex flex-col">
                    <a href="detail_artikel.php?slug=<?= e(urlencode($art['slug'])) ?>" class="block relative h-52 overflow-hidden bg-slate-100">
                        <img src="<?= e($art['gambar']) ?>" alt="<?= e($art['judul']) ?>" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                        <span class="absolute top-3 left-3 bg-bnb-navy/85 backdrop-blur text-white text-[11px] font-bold px-2.5 py-1 rounded-lg">
                            <?= e($art['kategori']) ?>
                        </span>
                    </a>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <p class="text-xs text-slate-400 font-medium mb-2"><?= e(format_tanggal_id($art['tanggal'])) ?> • <?= e($art['penulis']) ?></p>
                            <h2 class="font-heading font-bold text-lg text-bnb-navy leading-snug hover:text-blue-700 transition">
                                <a href="detail_artikel.php?slug=<?= e(urlencode($art['slug'])) ?>"><?= e($art['judul']) ?></a>
                            </h2>
                            <p class="text-sm text-slate-600 mt-2.5 leading-relaxed"><?= e($art['ringkasan']) ?></p>
                        </div>
                        <a href="detail_artikel.php?slug=<?= e(urlencode($art['slug'])) ?>" class="inline-flex items-center gap-1 text-xs font-bold text-blue-700 mt-4 hover:underline">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
