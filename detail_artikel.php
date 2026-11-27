<?php
require_once __DIR__ . '/includes/helpers.php';

$slug = trim($_GET['slug'] ?? '');
$article = $slug !== '' ? find_article_by_slug($slug) : null;

$activePage = 'artikel';
$pageTitle = $article ? ($article['judul'] . ' - SMK Bangun Nusa Bangsa') : 'Artikel Tidak Ditemukan - SMK BNB';
require_once __DIR__ . '/includes/header.php';

$relatedArticles = array_values(array_filter(load_articles(), static function ($item) use ($article) {
    return !$article || ($item['slug'] !== $article['slug']);
}));
$relatedArticles = array_slice($relatedArticles, 0, 3);
?>

<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">
    <a href="artikel.php" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 hover:text-blue-900 mb-6">
        &larr; Kembali ke Daftar Artikel
    </a>

    <?php if (!$article): ?>
        <div class="bg-white rounded-2xl p-12 border border-slate-200 text-center shadow-sm">
            <h1 class="font-heading font-extrabold text-2xl text-bnb-navy">Artikel Tidak Ditemukan</h1>
            <p class="text-slate-500 text-sm mt-2">Maaf, artikel yang Anda cari tidak tersedia atau telah dipindahkan.</p>
            <a href="artikel.php" class="inline-block mt-5 bg-blue-700 text-white text-sm font-bold px-5 py-2.5 rounded-xl">Lihat Semua Berita</a>
        </div>
    <?php else: ?>
        <article class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-sm">
            <div class="relative h-64 sm:h-96 bg-slate-100">
                <img src="<?= e($article['gambar']) ?>" alt="<?= e($article['judul']) ?>" class="w-full h-full object-cover">
            </div>
            <div class="p-6 sm:p-10">
                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 mb-4">
                    <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 font-bold"><?= e($article['kategori']) ?></span>
                    <span><?= e(format_tanggal_id($article['tanggal'])) ?></span>
                    <span>&bull;</span>
                    <span>Oleh <strong class="text-slate-700"><?= e($article['penulis']) ?></strong></span>
                </div>

                <h1 class="font-heading font-extrabold text-2xl sm:text-3xl lg:text-4xl text-bnb-navy leading-tight">
                    <?= e($article['judul']) ?>
                </h1>

                <p class="mt-4 text-base font-medium text-slate-600 bg-slate-50 border-l-4 border-blue-600 p-4 rounded-r-xl">
                    <?= e($article['ringkasan']) ?>
                </p>

                <div class="mt-6 space-y-4 text-slate-700 leading-relaxed text-base [&_ul]:list-disc [&_ul]:pl-6 [&_ul]:space-y-1.5 [&_strong]:text-bnb-navy">
                    <?= $article['konten'] ?>
                </div>

                <div class="mt-10 pt-6 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
                    <div class="text-xs text-slate-500">
                        Ingin tahu lebih lanjut tentang PPDB atau jurusan terkait?
                    </div>
                    <a href="<?= e(get_whatsapp_url('Halo Admin SMK BNB, saya baru membaca artikel "' . $article['judul'] . '" dan ingin bertanya lebih lanjut.')) ?>"
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition">
                        Tanya Admin via WhatsApp
                    </a>
                </div>
            </div>
        </article>

        <!-- Artikel Terkait -->
        <div class="mt-14">
            <h2 class="font-heading font-bold text-xl text-bnb-navy mb-5">Berita Lainnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <?php foreach ($relatedArticles as $rel): ?>
                    <a href="detail_artikel.php?slug=<?= e(urlencode($rel['slug'])) ?>" class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm card-hover block">
                        <span class="text-[11px] font-bold text-blue-700"><?= e($rel['kategori']) ?></span>
                        <h3 class="font-heading font-bold text-sm text-bnb-navy mt-1 line-clamp-2"><?= e($rel['judul']) ?></h3>
                        <p class="text-xs text-slate-400 mt-2"><?= e(format_tanggal_id($rel['tanggal'])) ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
