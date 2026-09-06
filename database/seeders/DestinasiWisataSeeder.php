<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DestinasiWisata;
use App\Models\Kategori;

class DestinasiWisataSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil kategori by nama (karena tabel kategori kamu belum punya kolom kode/slug)
        $kategoriByNama = Kategori::query()->get()->keyBy('nama');

        $rows = [
            [
                'id' => 11,
                'kategori_nama' => 'Wisata Alam',
                'nama' => 'Kawah Ijen',
                'lokasi' => 'Banyuwangi, Jawa Timur',
                'deskripsi' => 'Ayo jelajahi Kawah Ijen dan rasakan sensasi wisata alam yang luar biasa. Nikmati keindahan blue fire yang langka, udara sejuk pegunungan, serta panorama danau kawah yang menakjubkan. Perjalanan singkat dengan pengalaman tak terlupakan menantimu di sini.',
                'gambar' => 'destinasi/oRdMRksDFitYqWNsjBIYVpyvxrPnRpw6CYFysO0O.png',
                'budget_min' => 50000,
                'budget_max' => 100000,
                'musim_terbaik' => 'Kemarau',
                'fasilitas' => 'Tiket Masuk, Masker Gas dan Surat Sehat',
            ],
            [
                'id' => 12,
                'kategori_nama' => 'Wisata Alam',
                'nama' => 'Gunung Bromo',
                'lokasi' => 'Probolinggo, Jawa Timur',
                'deskripsi' => 'Ayo jelajahi Gunung Bromo dan rasakan pesona alamnya yang ikonik. Saksikan matahari terbit yang memukau, hamparan lautan pasir yang luas, serta keindahan kawah yang menakjubkan. Perpaduan petualangan dan panorama eksotis menjadikan Bromo destinasi wajib untuk pengalaman wisata yang tak terlupakan.',
                'gambar' => 'destinasi/lKFSdUsxSd8C24b6eg6bW6qb4oGY1YewDZY52bPq.jpg',
                'budget_min' => 100000,
                'budget_max' => 200000,
                'musim_terbaik' => 'Kemarau',
                'fasilitas' => 'Tiket Masuk, Mobil Jeep',
            ],
            [
                'id' => 13,
                'kategori_nama' => 'Wisata Kuliner',
                'nama' => 'Malioboro',
                'lokasi' => 'DI Yogyakarta',
                'deskripsi' => 'Ayo jelajahi Malioboro, jantung wisata Yogyakarta yang selalu hidup. Nikmati serunya belanja oleh-oleh, mencicipi kuliner khas, dan merasakan suasana budaya yang hangat siang maupun malam. Malioboro adalah tempat tepat untuk menikmati wisata kota yang penuh cerita dan kesan.',
                'gambar' => null,
                'budget_min' => 0,
                'budget_max' => 100000,
                'musim_terbaik' => 'Sepanjang Tahun',
                'fasilitas' => 'Toko Souvenir, Kuliner Khas, Becak, Angkringan',
            ],
            [
                'id' => 14,
                'kategori_nama' => 'Wisata Budaya',
                'nama' => 'Monumen Nasional (MONAS)',
                'lokasi' => 'DKI Jakarta',
                'deskripsi' => 'Ayo kunjungi Monas, ikon kebanggaan Jakarta yang sarat sejarah. Nikmati panorama kota dari puncaknya, bersantai di taman yang luas, dan rasakan suasana wisata kota yang edukatif sekaligus menyenangkan. Monas adalah destinasi tepat untuk liburan singkat penuh makna.',
                'gambar' => null,
                'budget_min' => 0,
                'budget_max' => 40000,
                'musim_terbaik' => 'Kemarau',
                'fasilitas' => 'Tiket Masuk, Relief Sejarah Indonesia, Air Mancur Menari',
            ],
            [
                'id' => 15,
                'kategori_nama' => 'Wisata Alam',
                'nama' => 'Taman Margasatwa Ragunan',
                'lokasi' => 'DKI Jakarta',
                'deskripsi' => 'Ayo berkunjung ke Taman Margasatwa Ragunan dan nikmati wisata alam di tengah kota Jakarta. Jelajahi beragam satwa, suasana hijau yang sejuk, serta pengalaman edukatif yang seru untuk semua usia. Ragunan adalah pilihan tepat untuk liburan santai sekaligus menambah wawasan.',
                'gambar' => null,
                'budget_min' => 3500,
                'budget_max' => 25000,
                'musim_terbaik' => 'Kemarau',
                'fasilitas' => 'Tiket Masuk, Sepeda Keliling',
            ],
            [
                'id' => 16,
                'kategori_nama' => 'Wisata Modern',
                'nama' => 'Taman Safari Bogor',
                'lokasi' => 'Cisarua, Bogor',
                'deskripsi' => 'Ayo jelajahi Taman Safari Bogor dan rasakan sensasi wisata seru bersama satwa dari berbagai belahan dunia. Nikmati pengalaman berkeliling melihat hewan dari dekat, wahana edukatif, serta suasana alam yang sejuk. Taman Safari Bogor adalah destinasi liburan keluarga yang menyenangkan dan tak terlupakan',
                'gambar' => null,
                'budget_min' => 185000,
                'budget_max' => 280000,
                'musim_terbaik' => 'Kemarau',
                'fasilitas' => 'Tiket Masuk, Mobil Wara Wiri',
            ],
            [
                'id' => 17,
                'kategori_nama' => 'Wisata Alam',
                'nama' => 'Pantai Menjangan Tabuhan',
                'lokasi' => 'Banyuwangi',
                'deskripsi' => 'Ayo kunjungi Pantai Menjangan Tabuhan dan nikmati keindahan laut yang jernih serta pasir putih yang memikat. Rasakan keseruan snorkeling dengan pemandangan terumbu karang yang indah dan suasana',
                'gambar' => null,
                'budget_min' => 25000,
                'budget_max' => 180000,
                'musim_terbaik' => 'Kemarau',
                'fasilitas' => 'Snoorkling, Free Dive, Kapal',
            ],
            [
                'id' => 18,
                'kategori_nama' => 'Wisata Alam',
                'nama' => 'Gunung Prau',
                'lokasi' => 'Wonosobo, Jawa Tengah',
                'deskripsi' => 'Ayo daki Gunung Prau dan nikmati pesona alam Dieng yang memukau. Saksikan sunrise terbaik, hamparan bukit hijau yang indah, serta udara pegunungan yang sejuk. Gunung Prau menawarkan pendakian yang ramah dengan pengalaman alam yang tak terlupakan.',
                'gambar' => null,
                'budget_min' => 30000,
                'budget_max' => 100000,
                'musim_terbaik' => 'Kemarau',
                'fasilitas' => 'Tiket Masuk, Surat Sehat',
            ],
            [
                'id' => 19,
                'kategori_nama' => 'Wisata Alam',
                'nama' => 'Gunung Merbabu',
                'lokasi' => 'Magelang, Jawa Tengah',
                'deskripsi' => 'Ayo jelajahi Gunung Merbabu dan rasakan keindahan alamnya yang memikat. Nikmati hamparan sabana luas, jalur pendakian yang menantang, serta panorama gunung yang menakjubkan. Merbabu adalah pilihan tepat bagi pencinta alam yang ingin petualangan seru dengan pemandangan luar biasa.',
                'gambar' => null,
                'budget_min' => 80000,
                'budget_max' => 150000,
                'musim_terbaik' => 'Kemarau',
                'fasilitas' => 'Tiket Masuk, Surat Sehat',
            ],
            [
                'id' => 20,
                'kategori_nama' => 'Wisata Alam',
                'nama' => 'Pantai Anyer',
                'lokasi' => 'Serang, Banten',
                'deskripsi' => 'Ayo nikmati pesona Pantai Anyer dengan pasir putih, ombak tenang, dan panorama laut yang menenangkan. Saksikan matahari terbenam yang indah sambil bersantai di tepi pantai. Anyer adalah destinasi tepat untuk liburan singkat yang santai dan berkesan.',
                'gambar' => null,
                'budget_min' => 20000,
                'budget_max' => 50000,
                'musim_terbaik' => 'Kemarau',
                'fasilitas' => 'Tiket Masuk, Banana Boat',
            ],
            [
                'id' => 21,
                'kategori_nama' => 'Wisata Modern',
                'nama' => 'Taman Mini Indonesia Indah (TMII)',
                'lokasi' => 'DKI Jakarta',
                'deskripsi' => 'Ayo jelajahi Taman Mini Indonesia Indah (TMII) dan temukan keanekaragaman budaya Indonesia dalam satu tempat. Nikmati replika rumah adat, pertunjukan seni, serta wahana edukatif yang seru. TMII adalah destinasi tepat untuk liburan keluarga sambil belajar budaya bangsa.',
                'gambar' => null,
                'budget_min' => 30000,
                'budget_max' => 100000,
                'musim_terbaik' => 'Kemarau',
                'fasilitas' => 'Tiket Masuk, Anjungan, Mobil Wara Wiri, Museum',
            ],
            [
                'id' => 22,
                'kategori_nama' => 'Wisata Alam',
                'nama' => 'Kebun Raya Bogor',
                'lokasi' => 'Bogor',
                'deskripsi' => 'Ayo kunjungi Kebun Raya Bogor dan nikmati keindahan alam yang menenangkan. Jelajahi koleksi tanaman langka, taman luas yang hijau, dan udara segar pegunungan. Tempat ini sempurna untuk liburan santai sekaligus menambah pengetahuan tentang flora Indonesia.',
                'gambar' => null,
                'budget_min' => 25000,
                'budget_max' => 30000,
                'musim_terbaik' => 'Kemarau',
                'fasilitas' => 'Tiket Masuk, Sepeda Keliling',
            ],
            [
                'id' => 23,
                'kategori_nama' => 'Wisata Modern',
                'nama' => 'Dunia Fantasi (DUFAN)',
                'lokasi' => 'DKI Jakarta',
                'deskripsi' => 'Ayo seru-seruan di Dufan Ancol, taman hiburan ikonik di Jakarta. Nikmati wahana seru, pertunjukan menarik, dan suasana penuh keseruan untuk semua usia. Dufan adalah destinasi tepat untuk liburan keluarga yang penuh tawa dan pengalaman tak terlupakan.',
                'gambar' => null,
                'budget_min' => 150000,
                'budget_max' => 200000,
                'musim_terbaik' => 'Kemarau',
                'fasilitas' => 'Tiket Masuk, Mobil Wara Wiri',
            ],
            [
                'id' => 24,
                'kategori_nama' => 'Wisata Modern',
                'nama' => 'Seaworld Ancol',
                'lokasi' => 'DKI Jakarta',
                'deskripsi' => 'Ayo jelajahi Seaworld Ancol dan temukan keajaiban dunia laut. Saksikan beragam ikan dan satwa laut, atraksi edukatif, serta pengalaman interaktif yang seru. Seaworld adalah destinasi ideal untuk liburan keluarga sekaligus belajar tentang kehidupan bawah laut.',
                'gambar' => null,
                'budget_min' => 80000,
                'budget_max' => 120000,
                'musim_terbaik' => 'Kemarau',
                'fasilitas' => 'Tiket Masuk, Kolam Sentuh, Pertunjukan',
            ],
            [
                'id' => 25,
                'kategori_nama' => 'Wisata Kuliner',
                'nama' => 'Blok M',
                'lokasi' => 'DKI Jakarta',
                'deskripsi' => 'Ayo jelajahi Blok M, pusat wisata kota Jakarta yang ramai dan seru. Nikmati belanja fashion dan elektronik, kuliner khas, serta suasana kota yang hidup. Blok M adalah destinasi tepat untuk pengalaman wisata urban yang menyenangkan dan dinamis.',
                'gambar' => null,
                'budget_min' => 0,
                'budget_max' => 100000,
                'musim_terbaik' => 'Kemarau',
                'fasilitas' => 'Taman Literasi dan Berbagai macam Toko Makanan/Minuman',
            ],
            [
                'id' => 26,
                'kategori_nama' => 'Wisata Alam',
                'nama' => 'Kepulauan Seribu',
                'lokasi' => 'DKI Jakarta',
                'deskripsi' => 'Ayo jelajahi Kepulauan Seribu dan nikmati keindahan pulau-pulau tropis yang eksotis. Bersantai di pantai berpasir putih, berenang di perairan jernih, atau snorkeling menikmati terumbu karang yang menakjubkan. Pulau Seribu adalah destinasi tepat untuk liburan santai penuh petualangan di laut.',
                'gambar' => null,
                'budget_min' => 100000,
                'budget_max' => 250000,
                'musim_terbaik' => 'Kemarau',
                'fasilitas' => 'Tiket Masuk, Kapal, Snoorkeling',
            ],
        ];

        foreach ($rows as $r) {
            $kategori = $kategoriByNama[$r['kategori_nama']] ?? null;
            if (!$kategori) {
                throw new \RuntimeException("Kategori tidak ditemukan untuk destinasi: {$r['nama']} ({$r['kategori_nama']})");
            }

            $payload = $r;
            unset($payload['kategori_nama']);

            $payload['kategori_id'] = $kategori->id;

            DestinasiWisata::updateOrCreate(
                ['id' => $payload['id']],  // kunci unik: id dari data kamu
                $payload
            );
        }
    }
}
