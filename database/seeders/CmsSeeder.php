<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\HeroSlider;
use App\Models\Post;
use App\Models\ServiceHighlight;
use App\Models\SiteSetting;
use App\Models\Statistic;
use App\Models\TeamMember;
use App\Models\Event;
use Illuminate\Database\Seeder;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        // ── Site Settings ──
        $settings = [
            ['key' => 'site_name', 'value' => 'HKBP Braja Emas', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Gereja & Pelayanan Jemaat', 'group' => 'general'],
            ['key' => 'site_description', 'value' => 'Website resmi HKBP Braja Emas untuk informasi ibadah, pelayanan jemaat, galeri kegiatan, dan donasi pembangunan gereja.', 'group' => 'meta'],
            ['key' => 'footer_text', 'value' => '© 2024 HKBP Braja Emas. Seluruh hak cipta dilindungi.', 'group' => 'footer'],
            ['key' => 'contact_phone', 'value' => '+62 812-3456-7890', 'group' => 'general'],
            ['key' => 'contact_email', 'value' => 'info@hkbpbrajaemas.org', 'group' => 'general'],
            ['key' => 'contact_address', 'value' => 'Jl. Braja Emas, Lampung Timur', 'group' => 'general'],
        ];
        foreach ($settings as $s) {
            SiteSetting::set($s['key'], $s['value'], $s['group']);
        }

        // ── Hero Slider ──
        HeroSlider::create([
            'title' => 'Melayani Tuhan, Bersaksi dalam kasih',
            'subtitle' => 'HKBP Braja Emas',
            'description' => 'Berakar pada Firman, Bertumbuh dalam kasih, Berdampak bagi sesama.',
            'image' => 'images/landing/hero-church.jpg',
            'cta_text' => 'Tentang Kami',
            'cta_url' => '/tentang-kami',
            'cta_text_secondary' => 'Jadwal Ibadah',
            'cta_url_secondary' => '#berita',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // ── Service Highlights ──
        $highlights = [
            ['title' => 'Firman Tuhan', 'description' => 'Berakar pada Firman Tuhan sebagai dasar kehidupan dan pelayanan.', 'icon_svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 5.75A2.75 2.75 0 019.75 3h7.5A2.75 2.75 0 0120 5.75v12.5A2.75 2.75 0 0117.25 21h-7.5A2.75 2.75 0 017 18.25V5.75z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.5 7.5h8M9.5 11h8M9.5 14.5h5.5"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6.25v11.5A2.25 2.25 0 006.25 20H7"/>'],
            ['title' => 'Persekutuan', 'description' => 'Menjalin kebersamaan dalam kasih Kristus dan persaudaraan jemaat.', 'icon_svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 11a3 3 0 116 0 3 3 0 01-6 0zM4.5 18.25a5.75 5.75 0 0111.5 0"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.75 9.25a2.25 2.25 0 112.33 3.8M18.5 18.25a4.6 4.6 0 00-2.46-4.08"/>'],
            ['title' => 'Pelayanan', 'description' => 'Melayani dengan ketulusan hati sebagai wujud iman kepada Tuhan.', 'icon_svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.5l1.55 3.14 3.47.5-2.51 2.44.59 3.45L12 12.5l-3.1 1.63.59-3.45-2.51-2.44 3.47-.5L12 4.5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 16.25h10M8.25 19.5h7.5"/>'],
            ['title' => 'Misi', 'description' => 'Menjangkau dan memberitakan Injil Kristus kepada semua bangsa.', 'icon_svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v18M6.25 6.5h10.5M4.5 12h15M6.25 17.5h10.5"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 3.75c-1.7 1.98-2.75 4.89-2.75 8.25S7.3 18.27 9 20.25M15 3.75c1.7 1.98 2.75 4.89 2.75 8.25S16.7 18.27 15 20.25"/>'],
        ];
        foreach ($highlights as $i => $h) {
            ServiceHighlight::create(array_merge($h, ['sort_order' => $i + 1]));
        }

        // ── Categories ──
        $categories = [
            ['name' => 'Natal', 'type' => 'gallery', 'color' => '#dc2626'],
            ['name' => 'Pembangunan', 'type' => 'gallery', 'color' => '#2563eb'],
            ['name' => 'Aktivitas', 'type' => 'gallery', 'color' => '#16a34a'],
            ['name' => 'Ibadah', 'type' => 'gallery', 'color' => '#9333ea'],
            ['name' => 'Pelayanan Sosial', 'type' => 'gallery', 'color' => '#ea580c'],
            ['name' => 'Retreat', 'type' => 'gallery', 'color' => '#0891b2'],
            ['name' => 'Berita Gereja', 'type' => 'post', 'color' => '#2563eb'],
            ['name' => 'Pengumuman', 'type' => 'post', 'color' => '#dc2626'],
            ['name' => 'Renungan', 'type' => 'post', 'color' => '#9333ea'],
            ['name' => 'Ibadah Minggu', 'type' => 'event', 'color' => '#2563eb'],
            ['name' => 'Ibadah Khusus', 'type' => 'event', 'color' => '#dc2626'],
            ['name' => 'Kegiatan Jemaat', 'type' => 'event', 'color' => '#16a34a'],
        ];
        foreach ($categories as $i => $c) {
            Category::create(array_merge($c, ['sort_order' => $i + 1]));
        }

        // ── Gallery Items ──
        $galleryData = [
            ['title' => 'Bakti Sosial', 'date_label' => 'Maret 2024', 'photo_count' => '24 Foto', 'image' => 'images/landing/gallery-bhakti.jpg', 'category_id' => 5],
            ['title' => 'Perayaan Natal 2023', 'date_label' => '25 Desember 2023', 'photo_count' => '48 Foto', 'image' => 'images/landing/news-card.jpg', 'category_id' => 1],
            ['title' => 'Progress Pembangunan', 'date_label' => 'Mei 2024', 'photo_count' => '30 Foto', 'image' => 'images/landing/hero-church.jpg', 'category_id' => 2],
            ['title' => 'Ibadah Minggu', 'date_label' => '5 Mei 2024', 'photo_count' => '15 Foto', 'image' => 'images/landing/donation-person.jpg', 'category_id' => 4],
            ['title' => 'Retreat Remaja', 'date_label' => 'Februari 2024', 'photo_count' => '40 Foto', 'image' => 'images/landing/gallery-bhakti.jpg', 'category_id' => 6],
        ];
        foreach ($galleryData as $i => $g) {
            GalleryItem::create(array_merge($g, ['status' => 'published', 'sort_order' => $i + 1]));
        }

        // ── Posts ──
        $posts = [
            ['title' => 'Jadwal Ibadah Minggu Mei 2024', 'excerpt' => 'Informasi lengkap jadwal ibadah minggu untuk bulan Mei 2024.', 'featured_image' => 'images/landing/news-card.jpg', 'category_id' => 7, 'read_time' => '3 menit', 'status' => 'published', 'published_at' => now()],
            ['title' => 'Renovasi Gereja Tahap 2 Dimulai', 'excerpt' => 'Pembangunan tahap kedua renovasi gedung gereja resmi dimulai.', 'featured_image' => 'images/landing/hero-church.jpg', 'category_id' => 7, 'read_time' => '5 menit', 'status' => 'published', 'published_at' => now()->subDays(3)],
            ['title' => 'Renungan Harian: Kasih yang Sejati', 'excerpt' => 'Merenungkan makna kasih sejati dalam kehidupan sehari-hari.', 'featured_image' => 'images/landing/donation-person.jpg', 'category_id' => 9, 'read_time' => '4 menit', 'status' => 'published', 'published_at' => now()->subDays(7)],
        ];
        foreach ($posts as $p) {
            Post::create(array_merge($p, ['body' => '<p>Konten artikel akan ditambahkan.</p>', 'author_id' => 1]));
        }

        // ── Events ──
        Event::create([
            'title' => 'Ibadah Minggu',
            'description' => 'Ibadah minggu reguler HKBP Braja Emas.',
            'location' => 'Gereja HKBP Braja Emas',
            'category_id' => 10,
            'start_date' => now()->next('Sunday')->setTime(9, 0),
            'time_label' => '09:00 - 11:00 WIB',
            'status' => 'published',
            'is_recurring' => true,
            'recurrence_pattern' => 'weekly',
        ]);

        // ── FAQs ──
        $faqs = [
            ['question' => 'Kapan jadwal ibadah rutin?', 'answer' => 'Ibadah rutin dilaksanakan setiap Minggu pukul 09:00 - 11:00 WIB di Gereja HKBP Braja Emas.', 'page' => 'home'],
            ['question' => 'Bagaimana cara berdonasi untuk pembangunan?', 'answer' => 'Donasi dapat disalurkan melalui rekening resmi gereja atau langsung ke sekretariat.', 'page' => 'home'],
            ['question' => 'Apakah ada kegiatan untuk pemuda?', 'answer' => 'Ya, terdapat persekutuan pemuda yang aktif dengan berbagai kegiatan pembinaan dan retreat.', 'page' => 'home'],
            ['question' => 'Dimana lokasi gereja?', 'answer' => 'Gereja HKBP Braja Emas berlokasi di Jl. Braja Emas, Lampung Timur.', 'page' => 'home'],
            ['question' => 'Apa saja kegiatan yang ditampilkan di galeri?', 'answer' => 'Galeri memuat dokumentasi ibadah, perayaan gerejawi, pelayanan sosial, retreat, aktivitas jemaat, dan progres pembangunan gereja.', 'page' => 'gallery'],
            ['question' => 'Apakah foto galeri bisa dilihat berdasarkan kategori?', 'answer' => 'Bisa. Foto dikelompokkan berdasarkan kategori seperti Natal, Aktivitas, Pembangunan, Ibadah, Pelayanan Sosial, dan Retreat.', 'page' => 'gallery'],
            ['question' => 'Apakah informasi tanggal dan jumlah foto tersedia?', 'answer' => 'Setiap album menampilkan judul kegiatan, tanggal dokumentasi, dan jumlah foto agar jemaat mudah menemukan momen yang dicari.', 'page' => 'gallery'],
            ['question' => 'Apakah galeri akan diperbarui secara berkala?', 'answer' => 'Ya. Galeri dapat diperbarui ketika ada kegiatan baru atau dokumentasi pelayanan yang perlu ditampilkan untuk jemaat.', 'page' => 'gallery'],
        ];
        foreach ($faqs as $i => $f) {
            Faq::create(array_merge($f, ['sort_order' => $i + 1]));
        }

        // ── Team Members ──
        $team = [
            ['name' => 'Pdt. [Nama Pendeta]', 'role' => 'Pendeta Resort'],
            ['name' => 'St. [Nama Ketua]', 'role' => 'Ketua Majelis'],
            ['name' => 'St. [Nama Sekretaris]', 'role' => 'Sekretaris'],
            ['name' => 'St. [Nama Bendahara]', 'role' => 'Bendahara'],
            ['name' => 'Tim Pelayan', 'role' => 'Komisi & Sie'],
        ];
        foreach ($team as $i => $t) {
            TeamMember::create(array_merge($t, [
                'photo' => $i === 4 ? 'images/landing/hero-church.jpg' : 'images/landing/donation-person.jpg',
                'sort_order' => $i + 1,
            ]));
        }

        // ── Statistics ──
        $stats = [
            ['label' => 'Total Jemaat', 'value' => '1.200+'],
            ['label' => 'Komisi Pelayanan', 'value' => '15+'],
            ['label' => 'Kegiatan Aktif / Tahun', 'value' => '50+'],
            ['label' => 'Tahun Melayani', 'value' => '20+'],
        ];
        foreach ($stats as $i => $s) {
            Statistic::create(array_merge($s, ['page' => 'about', 'sort_order' => $i + 1]));
        }
    }
}
