<?php
$activePage = 'kontak';
$pageTitle = 'Lokasi & Kontak Resmi - SMK Bangun Nusa Bangsa';
require_once __DIR__ . '/includes/header.php';

$formSubmitted = false;
$formName = '';
$formJurusan = '';
$formMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formSubmitted = true;
    $formName    = trim($_POST['nama']    ?? '');
    $formJurusan = trim($_POST['jurusan'] ?? '');
    $formMessage = trim($_POST['pesan']   ?? '');

    // Simpan pesan ke database (jika MySQL tersedia)
    if ($formName !== '' && $formMessage !== '') {
        simpan_pesan_kontak($formName, $formJurusan, $formMessage);
    }
}
?>

<section class="hero-pattern text-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="inline-block text-xs font-bold uppercase tracking-widest text-sky-300 mb-2">Hubungi Kami</span>
        <h1 class="font-heading font-extrabold text-3xl sm:text-4xl">Lokasi & Kontak Resmi SMK BNB</h1>
        <p class="text-slate-300 text-sm sm:text-base mt-2 max-w-2xl">
            Silakan kunjungi kampus kami, hubungi Admin PPDB via WhatsApp, atau ikuti akun media sosial resmi SMK Bangun Nusa Bangsa.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Info Alamat, WA Cepat & Sosmed -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4">
                <h2 class="font-heading font-bold text-xl text-bnb-navy">Informasi Kampus</h2>
                <div class="space-y-3 text-sm text-slate-600">
                    <div>
                        <p class="text-xs font-bold uppercase text-slate-400">Alamat Lengkap</p>
                        <p class="font-medium text-slate-800 mt-0.5"><?= e($identitas['alamat']) ?></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase text-slate-400">Jam Operasional</p>
                        <p class="font-medium text-slate-800 mt-0.5"><?= e($identitas['jam_operasional']) ?></p>
                    </div>
                    <div class="grid grid-cols-2 gap-3 pt-1">
                        <div>
                            <p class="text-xs font-bold uppercase text-slate-400">Telepon</p>
                            <p class="font-semibold text-bnb-navy"><?= e($sosmedLinks['telepon']) ?></p>
                        </div>
                        <div>
                            <p class="text-xs font-bold uppercase text-slate-400">Email</p>
                            <p class="font-semibold text-bnb-navy break-all"><?= e($sosmedLinks['email']) ?></p>
                        </div>
                    </div>
                </div>

                <!-- Tombol Cepat WhatsApp Admin Sekolah -->
                <a href="<?= e(get_whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer"
                   class="flex items-center justify-center gap-2.5 w-full bg-emerald-600 hover:bg-emerald-700 text-white font-heading font-bold text-sm py-3.5 rounded-xl shadow-md transition">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-1.984 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.031-1.313-5-4.375-5.156-4.578-.156-.203-1.234-1.641-1.234-3.125s.781-2.219 1.063-2.516c.281-.297.609-.375.813-.375s.406 0 .578.016c.188.016.438-.078.688.531.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.328-.313.5-.156.172-.328.391-.469.516-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.484.125.672-.078.188-.203.766-.891.969-1.203.203-.313.406-.25.672-.156.266.094 1.703.813 2 .953.297.141.484.219.563.344.078.125.078.719-.172 1.422z"/></svg>
                    <span>Chat WhatsApp Admin (<?= e($sosmedLinks['whatsapp']['nomor_tampil']) ?>)</span>
                </a>
            </div>

            <!-- Tautan Langsung Media Sosial Resmi (dari config/sosmed_links.php) -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-3">
                <h2 class="font-heading font-bold text-lg text-bnb-navy">Media Sosial Resmi Sekolah</h2>
                <a href="<?= e($sosmedLinks['instagram']['url']) ?>" target="_blank" rel="noopener noreferrer"
                   class="flex items-center justify-between p-3.5 rounded-xl bg-pink-50 hover:bg-pink-100 border border-pink-100 transition">
                    <div>
                        <p class="font-bold text-sm text-pink-700">Instagram</p>
                        <p class="text-xs text-slate-600">@<?= e($sosmedLinks['instagram']['username']) ?></p>
                    </div>
                    <span class="text-xs font-bold text-pink-700">Ikuti &rarr;</span>
                </a>
                <a href="<?= e($sosmedLinks['tiktok']['url']) ?>" target="_blank" rel="noopener noreferrer"
                   class="flex items-center justify-between p-3.5 rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-200 transition">
                    <div>
                        <p class="font-bold text-sm text-slate-900">TikTok</p>
                        <p class="text-xs text-slate-600">@<?= e($sosmedLinks['tiktok']['username']) ?></p>
                    </div>
                    <span class="text-xs font-bold text-slate-900">Tonton &rarr;</span>
                </a>
                <a href="<?= e($sosmedLinks['facebook']['url']) ?>" target="_blank" rel="noopener noreferrer"
                   class="flex items-center justify-between p-3.5 rounded-xl bg-blue-50 hover:bg-blue-100 border border-blue-100 transition">
                    <div>
                        <p class="font-bold text-sm text-blue-700">Facebook Page</p>
                        <p class="text-xs text-slate-600"><?= e($sosmedLinks['facebook']['username']) ?></p>
                    </div>
                    <span class="text-xs font-bold text-blue-700">Kunjungi &rarr;</span>
                </a>
            </div>
        </div>

        <!-- Google Maps Embed + Form Pesan Cepat -->
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-heading font-bold text-lg text-bnb-navy">Peta Lokasi Kampus</h2>
                    <a href="<?= e($identitas['maps_link']) ?>" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-blue-700 hover:underline">
                        Buka di Google Maps &rarr;
                    </a>
                </div>
                <div class="rounded-xl overflow-hidden border border-slate-200 aspect-[16/10] bg-slate-100">
                    <!-- Ganti URL maps_embed_url di config/data_sekolah.php dengan titik lokasi asli sekolah -->
                    <iframe src="<?= e($identitas['maps_embed_url']) ?>"
                            class="w-full h-full border-0"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Peta Lokasi SMK Bangun Nusa Bangsa"></iframe>
                </div>
            </div>

            <!-- Form Kirim Pesan / Konsultasi -->
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                <h2 class="font-heading font-bold text-lg text-bnb-navy mb-1">Kirim Pesan ke Panitia PPDB / Humas</h2>
                <p class="text-xs text-slate-500 mb-4">Tulis pertanyaan Anda, lalu teruskan langsung ke WhatsApp Admin Sekolah.</p>

                <?php if ($formSubmitted && $formName !== '' && $formMessage !== ''): ?>
                    <?php
                    $waPayload = "Halo Admin SMK BNB, saya {$formName}" . ($formJurusan ? " (Minat: {$formJurusan})" : '') . ".\nPesan: {$formMessage}";
                    ?>
                    <div class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-800 space-y-2">
                        <p class="font-bold">Terima kasih, <?= e($formName) ?>! Pesan Anda siap dikirimkan ke Admin.</p>
                        <a href="<?= e(get_whatsapp_url($waPayload)) ?>" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-lg transition">
                            Kirim Sekarang via WhatsApp &rarr;
                        </a>
                    </div>
                <?php endif; ?>

                <form method="POST" action="kontak.php" class="space-y-3.5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="nama" class="block text-xs font-bold text-slate-600 mb-1">Nama Lengkap</label>
                            <input id="nama" name="nama" type="text" required placeholder="Nama Anda / Orang Tua"
                                   class="w-full bg-slate-50 border border-slate-200 focus:border-blue-600 rounded-xl px-4 py-2.5 text-sm outline-none">
                        </div>
                        <div>
                            <label for="jurusan" class="block text-xs font-bold text-slate-600 mb-1">Jurusan Diminati</label>
                            <select id="jurusan" name="jurusan" class="w-full bg-slate-50 border border-slate-200 focus:border-blue-600 rounded-xl px-3.5 py-2.5 text-sm outline-none">
                                <option value="Belum Memilih / Konsultasi">Belum Memilih / Konsultasi</option>
                                <option value="TKJ (Teknik Komputer & Jaringan)">TKJ (Teknik Komputer & Jaringan)</option>
                                <option value="AK (Akuntansi)">AK (Akuntansi)</option>
                                <option value="TKR (Teknik Kendaraan Ringan)">TKR (Teknik Kendaraan Ringan)</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="pesan" class="block text-xs font-bold text-slate-600 mb-1">Pertanyaan / Pesan</label>
                        <textarea id="pesan" name="pesan" rows="3" required placeholder="Tulis pertanyaan seputar pendaftaran, jadwal survei sekolah, atau beasiswa..."
                                  class="w-full bg-slate-50 border border-slate-200 focus:border-blue-600 rounded-xl px-4 py-2.5 text-sm outline-none"></textarea>
                    </div>
                    <button type="submit" class="bg-bnb-navy hover:bg-blue-800 text-white text-sm font-bold px-6 py-2.5 rounded-xl transition">
                        Siapkan Pesan WhatsApp
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
