<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Faq;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sewahtkediriraya.com'],
            [
                'name' => 'Admin Sewa HT',
                'password' => Hash::make('sewaht2026'),
            ]
        );

        SiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'site_name' => 'Sewa HT Kediri Raya',
                'tagline' => 'Solusi Komunikasi Event, WO, Kampus & Security di Kediri',
                'hero_title' => 'Sewa HT & Intercom Kediri — Siap Pakai Mulai Rp 10.000/Hari',
                'hero_subtitle' => 'Dipercaya sejak 2023 di Kota & Kabupaten Kediri. Booking online real-time kurang dari 1 menit, otomatis gratis charger untuk sewa 2 hari atau lebih.',
                'booking_url' => 'https://sewahtkediriraya.com/booking',
                'whatsapp_number' => '62857846088410',
                'instagram_handle' => 'sewaht.kediriraya',
                'address' => 'Bujel Gg. Sampan No. 5, RT 02 RW 03, Kel. Bujel, Kec. Mojoroto, Kota Kediri, Jawa Timur',
                'opening_hours' => '07:30–12:00 & 14:30–21:00 WIB',
                'gmaps_url' => 'https://maps.app.goo.gl/BdXtWG9phviEEZTS8',
                'gmaps_review_url' => 'https://search.google.com/local/writereview?placeid=ChIJ00_JqhpXeC4RZ9l8kryLCuU',
                'meta_title' => 'Sewa HT Kediri Terpercaya | Sewa HT Kediri Raya & Intercom',
                'meta_description' => 'Sewa HT Kediri terpercaya melayani Kota & Kabupaten Kediri. Mulai Rp 10.000/hari, free charger sewa ≥ 2 hari, booking online cepat kurang dari 1 menit.',
                'histats_id' => '5070170',
            ]
        );

        $units = [
            [
                'name' => 'HT Baofeng BF-888S',
                'slug' => 'sewa-ht-bf888s',
                'category' => 'ht',
                'tagline' => 'Pilihan paling hemat & bandel untuk panitia event, sekolah & security',
                'price_per_day' => 10000,
                'range_spec' => 'Hingga 1–2 Km',
                'battery_spec' => '6–8 Jam Pemakaian',
                'inclusions_1day' => 'Unit + Earset (Charger +Rp 2.000/unit)',
                'inclusions_2day' => 'Unit + Earset + Gratis Charger',
                'description' => '<p>HT Single Band UHF 16 channel yang ringan, suara jernih, dan paling ekonomis untuk kegiatan kampus, panitia lomba, bazar, dan pengamanan area.</p>',
                'sort_order' => 1,
            ],
            [
                'name' => 'HT WLAN KD-C1',
                'slug' => 'sewa-ht-wlan-kdc1',
                'category' => 'ht',
                'tagline' => 'Desain slim elegan, cocok untuk Wedding Organizer & crew indoor',
                'price_per_day' => 15000,
                'range_spec' => 'Hingga 1–2 Km',
                'battery_spec' => '8–10 Jam Pemakaian',
                'inclusions_1day' => 'Unit + Earset (Charger +Rp 2.000/unit)',
                'inclusions_2day' => 'Unit + Earset + Gratis Charger',
                'description' => '<p>HT tipis dan ringan tanpa layar sehingga praktis diselipkan di saku jas atau seragam WO/EO. Suara bersih dan baterai awet seharian.</p>',
                'sort_order' => 2,
            ],
            [
                'name' => 'HT Baofeng UV-82 & UV-5R',
                'slug' => 'sewa-ht-uv-82--uv-5r',
                'category' => 'ht',
                'tagline' => 'Dual Band daya pancar lebih jauh untuk konser, proyek & outdoor',
                'price_per_day' => 20000,
                'range_spec' => 'Hingga 3–5 Km',
                'battery_spec' => '8–12 Jam Pemakaian',
                'inclusions_1day' => 'Unit + Earset (Charger +Rp 2.000/unit)',
                'inclusions_2day' => 'Unit + Earset + Gratis Charger',
                'description' => '<p>HT Dual Band (VHF/UHF) dengan layar frekuensi dan daya pancar lebih kuat untuk area luas, konvoi, atau koordinasi lintas divisi.</p>',
                'sort_order' => 3,
            ],
            [
                'name' => 'Intercom Hollyland Solidcom SE',
                'slug' => 'sewa-intercom-hollyland-solidcom-se-kediri',
                'category' => 'intercom',
                'tagline' => 'Full-duplex 2 arah tanpa pencet PTT, jernih hingga 350m',
                'price_per_day' => 180000,
                'range_spec' => 'Hingga 350 Meter (1.9 GHz DECT)',
                'battery_spec' => 'Baterai Rechargeable Swap',
                'inclusions_1day' => '1 Headset Intercom + 1 Baterai',
                'inclusions_2day' => 'Rp 150.000/hari (Sewa ≥ 2 Hari)',
                'description' => '<p>Wireless Intercom profesional untuk tim produksi video, live streaming, konser, dan WO. Komunikasi 2 arah real-time bebas tangan dengan Dual-Mic Noise Cancellation.</p>',
                'sort_order' => 4,
            ],
        ];

        foreach ($units as $u) {
            Unit::updateOrCreate(['slug' => $u['slug']], $u);
        }

        $faqs = [
            [
                'question' => 'Bagaimana aturan kelengkapan charger untuk sewa 1 hari dan 2 hari?',
                'answer' => 'Sewa 1 hari sudah termasuk Unit HT + Earset; jika butuh charger cukup tambah Rp 2.000/unit di keranjang. Untuk sewa 2 hari atau lebih, Anda otomatis mendapatkan GRATIS charger tanpa perlu menambahkannya lagi di keranjang.',
                'category' => 'kelengkapan',
                'sort_order' => 1,
            ],
            [
                'question' => 'Bagaimana cara cek stok dan booking online?',
                'answer' => 'Klik tombol Booking Online, pilih tanggal & jam pengambilan serta pengembalian, pilih unit yang tersedia secara real-time, lalu isi data penyewa. Prosesnya selesai kurang dari 1 menit dan stok langsung aman.',
                'category' => 'pembayaran',
                'sort_order' => 2,
            ],
            [
                'question' => 'Apa syarat jaminan dan bagaimana pengambilan unitnya?',
                'answer' => 'Cukup menitipkan 1 kartu identitas asli yang masih berlaku (KTP, KTM, SIM, KK, atau Ijazah). Pengambilan dan pengembalian dilakukan langsung di alamat kami di Mojoroto, Kota Kediri (tidak melayani COD).',
                'category' => 'umum',
                'sort_order' => 3,
            ],
        ];

        foreach ($faqs as $f) {
            Faq::updateOrCreate(['question' => $f['question']], $f);
        }

        $portfolios = [
            [
                'title' => 'Piala Bupati Kediri 2026 — Convention Hall SLG',
                'slug' => 'piala-bupati-kediri-2026-slg',
                'client_name' => 'Panitia Kejuaraan Daerah',
                'location' => 'Convention Hall SLG, Kab. Kediri',
                'unit_used' => 'HT UV-82 & BF-888S',
                'summary' => 'Koordinasi panitia pertandingan, tim medis, dan keamanan area gedung sepanjang acara berlangsung lancar.',
                'sort_order' => 1,
            ],
            [
                'title' => 'Sintesa 2026 — Universitas Dian Nuswantoro Kediri',
                'slug' => 'sintesa-2026-udinus-kediri',
                'client_name' => 'Panitia Mahasiswa Udinus Kediri',
                'location' => 'Kota Kediri',
                'unit_used' => 'HT WLAN KD-C1 & BF-888S',
                'summary' => 'Dukungan komunikasi lintas divisi acara, perlengkapan, dan konsumsi selama rangkaian acara kampus.',
                'sort_order' => 2,
            ],
            [
                'title' => 'Haul Akbar Kediri & Event Wedding Organizer',
                'slug' => 'haul-akbar-kediri-wedding-organizer',
                'client_name' => 'Event & Wedding Organizer Kediri',
                'location' => 'Kota & Kab. Kediri',
                'unit_used' => 'Intercom Hollyland Solidcom SE & HT',
                'summary' => 'Koordinasi tim panggung, lighting, dan dokumentasi menggunakan wireless intercom full-duplex minim interferensi.',
                'sort_order' => 3,
            ],
        ];

        foreach ($portfolios as $p) {
            Portfolio::updateOrCreate(['slug' => $p['slug']], $p);
        }

        $articles = [
            [
                'title' => 'Harga Sewa HT Kediri Terbaru & Tips Memilih Rental Terpercaya',
                'slug' => 'harga-sewa-ht-kediri-terbaru--tips-memilih-rental-terpercaya',
                'category' => 'Informasi',
                'excerpt' => 'Panduan lengkap tarif sewa HT mulai Rp 10.000/hari di Kediri serta tips mengecek baterai, earset, dan jangkauan sinyal sebelum acara.',
                'content' => '<p>Memilih jasa sewa HT di Kediri tidak cukup hanya melihat harga murah. Pastikan unit memiliki baterai sehat, earset bersih, dan frekuensi sudah disinkronkan sebelum hari-H acara.</p><p>Di Sewa HT Kediri Raya, tersedia unit mulai Rp 10.000/hari (BF-888S), Rp 15.000/hari (WLAN KD-C1), Rp 20.000/hari (UV-82), hingga Wireless Intercom Hollyland Solidcom SE. Sewa 2 hari atau lebih otomatis gratis charger.</p>',
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Sewa Intercom Hollyland Solidcom SE Kediri: Komunikasi Jernih & Minim Interferensi',
                'slug' => 'sewa-intercom-hollyland-solidcom-se-kediri--komunikasi-jernih--minim-interferensi',
                'category' => 'Tips & Trik',
                'excerpt' => 'Kenapa tim WO, live streaming, dan konser di Kediri mulai beralih ke wireless intercom full-duplex tanpa pencet tombol PTT?',
                'content' => '<p>Berbeda dengan HT konvensional, Hollyland Solidcom SE bekerja di frekuensi 1.9 GHz DECT yang minim gangguan Wi-Fi dan mendukung komunikasi dua arah bersamaan (full-duplex) hingga radius 350 meter.</p>',
                'published_at' => now()->subDays(2),
            ],
        ];

        foreach ($articles as $a) {
            Article::updateOrCreate(['slug' => $a['slug']], $a);
        }
    }
}
