<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Post;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $campaigns = [
            [
                'slug' => 'wakaf-lahan-smait-alfurqon',
                'title' => 'Wakaf Pembebasan Lahan Pembangunan SMAIT Al Furqon',
                'category' => 'wakaf',
                'sector' => 'pendidikan',
                'excerpt' => 'Ikhtiarkan pembebasan lahan di Jl. Soleiman Amin Palembang untuk berdirinya SMAIT Al Furqon, rumah bagi para penghafal Al-Qur\'an.',
                'description' => "UWISAF tengah mengikhtiarkan proses pembebasan lahan untuk pembangunan SMAIT Al Furqon Palembang tempat para siswa belajar dan menimba ilmu pengetahuan. Di lahan yang berlokasi di Jalan Soleiman Amin ini akan berdiri megah sebuah fasilitas pendidikan yang bermanfaat bagi para penghafal Al-Qur'an serta studi para siswa ataupun santri tahfidz Al-Qur'an dalam mentadaburi Al-Qur'an.\n\nJenis wakaf: wakaf melalui uang. Sekotor: pendidikan. Target pengumpulan dana 5 tahun (2026–2030).",
                'target_amount' => 12623509375,
                'collected_amount' => 831907500,
                'image' => 'images/wakaf-lahan.jpg',
                'is_featured' => true,
                'ends_at' => '2030-12-31',
            ],
            [
                'slug' => 'wakaf-mobil-ambulan-jenazah',
                'title' => 'Wakaf Mobil Ambulan Jenazah',
                'category' => 'wakaf',
                'sector' => 'sosial',
                'excerpt' => 'Banyak keluarga dhuafa tidak mampu menyewa kendaraan untuk menghantarkan jenazah. Wakafkan mobil ambulan jenazah agar bisa dimanfaatkan masyarakat secara GRATIS.',
                'description' => "Begitu banyak masyarakat dhuafa yang mengalami kesulitan, bahkan hingga meninggal pihak keluarga tidak mampu menyewa kendaraan untuk menghantarkan jenazah ke tempat pemakaman. Melihat hal ini UWISAF sangat prihatin dan berinisiatif melakukan pengumpulan dana untuk mobil jenazah agar bisa dimanfaatkan bagi masyarakat secara GRATIS.\n\nJenis wakaf: wakaf melalui uang. Sekotor: sosial. Target pengumpulan dana 2 tahun (2026–2027).",
                'target_amount' => 278324600,
                'collected_amount' => 90192371,
                'image' => 'images/wakaf-ambulan.jpg',
                'is_featured' => true,
                'ends_at' => '2027-12-31',
            ],
            [
                'slug' => 'freedom-palestina',
                'title' => 'Freedom Palestina: Bantuan Kemanusiaan Rakyat Palestina',
                'category' => 'infaq',
                'sector' => 'kemanusiaan',
                'excerpt' => 'Gerakan menyuarakan kepedulian serta memberikan bantuan kebutuhan pokok kepada rakyat Palestina. Tahun 2026 terkumpul 100 juta lebih.',
                'description' => "Sampai saat ini Palestina masih dijajah. Penindasan demi penindasan yang mereka alami bertahun-tahun seakan tidak ada henti-hentinya. Perjuangan bangsa Palestina untuk kembali merebut tanah tumpah darah mereka harus didukung dan dibantu dengan berbagai gerakan, salah satunya UWISAF menggagas FREEDOOM, sebuah gerakan berorasi menyuarakan kepedulian serta memberikan bantuan berupa kebutuhan pokok kepada rakyat Palestina.\n\nTahun 2025 UWISAF bersama unit-unit SIT Al Furqon berhasil menyalurkan bantuan sebesar 90 jutaan, dilanjutkan tahun 2026 aksi bela Palestina jilid II terkumpul 100 juta lebih. InsyaAllah program ini akan terus digulirkan agar kita tetap ingat dan peduli pada rakyat Palestina.",
                'target_amount' => 250000000,
                'collected_amount' => 100000000,
                'image' => 'images/palestina.jpg',
                'is_featured' => true,
                'ends_at' => null,
            ],
            [
                'slug' => 'masip-beasiswa-anak-yatim',
                'title' => 'MASIP: Beasiswa Anak Yatim & Dhuafa',
                'category' => 'infaq',
                'sector' => 'pendidikan',
                'excerpt' => 'Menerima Amanah Shodaqoh & Infaq Pendidikan: beasiswa biaya sekolah untuk anak yatim dan dhuafa di Yayasan SIT Al Furqon Palembang, dari TK hingga SMA.',
                'description' => "Program MASIP adalah bentuk kepedulian kepada anak-anak kurang mampu untuk diberikan beasiswa bantuan biaya sekolah. Saat ini banyak anak-anak yang sudah dibantu untuk dapat menuntut ilmu di Yayasan SIT Al Furqon Palembang mulai dari jenjang TK, SD, SMP, dan SMA bahkan sampai diberikan fasilitas untuk dapat berasrama di Asrama SIT Al Furqon Palembang. UWISAF juga membantu mahasiswa yatim yang kesulitan biaya pendidikan/kuliahnya.\n\nRata-rata penerima bantuan adalah anak yatim dan dhuafa. Untuk tahun ajaran 2026–2027 kami membuka kembali program ini untuk membantu anak-anak kurang mampu agar dapat bersekolah atau melanjutkan pendidikannya.",
                'target_amount' => 500000000,
                'collected_amount' => 187500000,
                'image' => 'images/masip.jpg',
                'is_featured' => true,
                'ends_at' => '2027-06-30',
            ],
            [
                'slug' => 'wakaf-mushaf-al-quran',
                'title' => 'Wakaf Mushaf Al-Qur\'an',
                'category' => 'wakaf',
                'sector' => 'dakwah',
                'excerpt' => 'Salurkan mushaf Al-Qur\'an untuk pesantren, TPQ, masjid, daerah pedalaman, dan santri penghafal Al-Qur\'an yang membutuhkan.',
                'description' => "Program wakaf Al-Qur'an adalah penyaluran mushaf atau dana untuk pengadaan Al-Qur'an agar dimanfaatkan masyarakat secara berkelanjutan. Penyalurannya difokuskan ke pesantren, TPQ, masjid, wilayah pedalaman, komunitas mualaf, dan santri penghafal Al-Qur'an yang membutuhkan mushaf baru di berbagai wilayah Indonesia.\n\n\"Kamu sekali-kali tidak akan mencapai kebajikan (yang sempurna), sebelum kamu menginfakkan sebagian harta yang kamu cintai.\" (QS. Ali Imran: 92)",
                'target_amount' => 150000000,
                'collected_amount' => 62500000,
                'image' => 'images/wakaf-quran.jpg',
                'is_featured' => false,
                'ends_at' => null,
            ],
            [
                'slug' => 'wakaf-fasilitas-masjid',
                'title' => 'Wakaf Fasilitas Masjid',
                'category' => 'wakaf',
                'sector' => 'dakwah',
                'excerpt' => 'Pembangunan, renovasi, dan pemeliharaan fasilitas masjid: karpet, sajadah, tempat wudu, sound system, hingga perbaikan kubah.',
                'description' => "Program Wakaf Sarana & Prasarana (Sapras) Masjid adalah penghimpunan dana atau material yang disalurkan khusus untuk pembangunan, renovasi, dan pemeliharaan fasilitas masjid guna menunjang kenyamanan ibadah umat Islam.\n\n\"Barang siapa yang membangun masjid karena Allah, maka Allah akan membangunkan untuknya yang semisal itu di surga.\" (HR. Bukhari no. 450 dan Muslim no. 533)\n\nBantuan disalurkan dalam berbagai bentuk: fasilitas ibadah (karpet, sajadah, mukena, Al-Qur'an), sarana kebersihan & sanitasi (renovasi tempat wudu, toilet), infrastruktur & bangunan (pengecatan ulang, perbaikan kubah, renovasi atap, genset, AC), serta teknologi & multimedia (sound system, kipas angin, penerangan).",
                'target_amount' => 300000000,
                'collected_amount' => 96000000,
                'image' => 'images/wakaf-masjid.jpg',
                'is_featured' => false,
                'ends_at' => null,
            ],
            [
                'slug' => 'kisah-kencleng-sedekah-subuh',
                'title' => 'KISAH: Kencleng Infaq & Shodaqoh Amalan Harian',
                'category' => 'infaq',
                'sector' => 'sosial',
                'excerpt' => 'Sedekah subuh melalui kencleng di setiap rumah, melatih keluarga berbagi dan memberi makan anak yatim di panti asuhan Kota Palembang.',
                'description' => "Sedekah subuh merupakan amalan harian yang hadir di setiap rumah melalui kencleng yang disediakan oleh UWISAF. Dengan adanya amalan sedekah subuh ini menambah kebaikan yang telah kita lakukan. Kencleng ini juga menjadi sarana edukasi bagi anak-anak kita untuk berbagi kepada sesama.\n\nMenghadirkan kencleng sedekah subuh sama artinya melatih keluarga untuk senantiasa peduli kepada anak yatim dan dhuafa. Sedekah subuh yang digagas UWISAF ini juga digunakan untuk memberi makan anak yatim yang ada di panti asuhan yang berada di Kota Palembang.",
                'target_amount' => 100000000,
                'collected_amount' => 41250000,
                'image' => 'images/kisah.jpg',
                'is_featured' => false,
                'ends_at' => null,
            ],
            [
                'slug' => 'totalitas-benahi-bencana',
                'title' => 'Totalitas Benahi: Tanggap Bencana Alam',
                'category' => 'infaq',
                'sector' => 'kemanusiaan',
                'excerpt' => 'Tanggap darurat, pemulihan, dan pemberdayaan untuk masyarakat terdampak bencana alam di Indonesia, seperti banjir bandang Sumatera dan lainnya.',
                'description' => "Program bantuan bencana alam dari UWISAF mencakup tiga fase utama: tanggap darurat (evakuasi, makanan, medis, tenda), pemulihan (air bersih, sanitasi, psikososial), dan pemberdayaan/rekonstruksi. Bantuan disalurkan melalui kampanye khusus kemanusiaan dan didistribusikan langsung oleh tim relawan di lokasi terdampak.\n\nSelama 2025–2026 UWISAF telah berkontribusi meringankan beban masyarakat terkena bencana banjir bandang di Provinsi Aceh, Sumatera Utara, dan Sumatera Barat, serta kebakaran di belakang SDIT Al Furqon.",
                'target_amount' => 400000000,
                'collected_amount' => 158000000,
                'image' => 'images/totalitas.jpg',
                'is_featured' => false,
                'ends_at' => null,
            ],
            [
                'slug' => 'religi-ramadhan-empati',
                'title' => 'RELIGI: Ramadhan Empati di Lingkungan Berbagi',
                'category' => 'infaq',
                'sector' => 'sosial',
                'excerpt' => 'Paket lebaran dan sembako untuk anak yatim, dhuafa, dan delapan asnap lainnya setiap Ramadhan.',
                'description' => "Program ini sudah berjalan dua tahun dan terus mengalami peningkatan dari sisi nominal bantuan yang disalurkan. Tahun 2025 bantuan diberikan berupa paket lebaran kepada anak yatim dan dhuafa serta masyarakat kategori delapan asnap lainnya sebesar Rp 16.750.500. Pada tahun 2026 masyarakat yang diberi bantuan sebesar Rp 31.760.000 ditambah paket sembako senilai Rp 10.000.000, semua dari para CSR Yayasan yang berkontribusi mempercayakan UWISAF sebagai lembaga yang terpercaya.",
                'target_amount' => 120000000,
                'collected_amount' => 41760000,
                'image' => 'images/religi.jpg',
                'is_featured' => false,
                'ends_at' => null,
            ],
            [
                'slug' => 'wakaf-peternakan-produktif',
                'title' => 'Wakaf Peternakan Produktif',
                'category' => 'wakaf',
                'sector' => 'ekonomi',
                'excerpt' => 'Wakaf ternak produktif: sapi, domba, dan ayam yang dikelola agar berkembang biak dan menghasilkan keuntungan berkelanjutan.',
                'description' => "Wakaf ternak produktif adalah instrumen wakaf di mana hewan ternak (seperti sapi, domba, atau ayam) dikelola agar berkembang biak dan menghasilkan keuntungan berkelanjutan (susu, telur, atau daging). UWISAF mengadakan pemberdayaan lahan tanah untuk dimaksimalkan pengembangan peternakan agar menjadi lebih efektif untuk digunakan usaha wakaf produktif.\n\nSkema ini memungkinkan nilai pokok wakaf tidak habis melainkan terus bertumbuh. Selain memberikan penghasilan jangka panjang, program ini turut membantu ketahanan pangan nasional dengan memberdayakan peternak lokal melalui sistem bagi hasil atau pembinaan teknis secara profesional.",
                'target_amount' => 250000000,
                'collected_amount' => 73500000,
                'image' => 'images/wakaf-peternakan.jpg',
                'is_featured' => false,
                'ends_at' => null,
            ],
            [
                'slug' => 'wakaf-pertanian-perkebunan',
                'title' => 'Wakaf Pertanian & Perkebunan Produktif',
                'category' => 'wakaf',
                'sector' => 'ekonomi',
                'excerpt' => 'Pengelolaan lahan atau dana wakaf menjadi usaha agrikultur yang menghasilkan keuntungan berkelanjutan untuk perekonomian lokal.',
                'description' => "Wakaf pertanian dan perkebunan produktif adalah pengelolaan lahan atau dana wakaf menjadi usaha agrikultur yang menghasilkan keuntungan berkelanjutan. Program ini sangat strategis untuk menggerakkan roda perekonomian lokal.\n\nAset berupa lahan atau dana wakaf dikelola oleh nazhir (UWISAF) yang bekerja sama dengan petani lokal atau ahli pertanian. Keuntungan dari panen kemudian disalurkan untuk program sosial maupun pemberdayaan. Hasil dari wakaf ini mencegah alih fungsi lahan dan menjadi solusi jangka panjang untuk memperkuat ketahanan pangan.",
                'target_amount' => 200000000,
                'collected_amount' => 54000000,
                'image' => 'images/wakaf-pertanian.jpg',
                'is_featured' => false,
                'ends_at' => null,
            ],
            [
                'slug' => 'cius-csr-uwisaf',
                'title' => 'CIUS: CSR Indonesia melalui UWISAF',
                'category' => 'infaq',
                'sector' => 'sosial',
                'excerpt' => 'Kolaborasi bersama perusahaan dan pelaku usaha untuk membantu saudara-saudara yang membutuhkan. 40 pelaku usaha telah berpartisipasi tahun ini.',
                'description' => "Program kerja sama dengan CSR menjadi salah satu motor penggerak kepedulian kepada masyarakat yang kurang mampu. UWISAF melakukan kolaborasi dengan perusahaan-perusahaan serta pelaku usaha lainnya untuk bersama-sama membantu saudara-saudara yang mengalami berbagai kesulitan.\n\nSetiap tahun berbagai pelaku usaha menyalurkan dan menyisihkan sebagian rezekinya kepada UWISAF untuk berbagi kepada sesama. Pada tahun ini jumlah yang berpartisipasi sebanyak 40 pelaku usaha yang bergerak di berbagai sekotor.",
                'target_amount' => 350000000,
                'collected_amount' => 210000000,
                'image' => 'images/csr.jpg',
                'is_featured' => false,
                'ends_at' => null,
            ],
        ];

        foreach ($campaigns as $c) {
            Campaign::create($c);
        }

        $posts = [
            [
                'slug' => 'wakaf-pembebasan-lahan-untuk-sekolah',
                'title' => 'Wakaf Pembebasan Lahan Tanah untuk Pembangunan SMAIT Al Furqon',
                'excerpt' => 'Alhamdulillah pada hari ini telah diserahkan wakaf melalui uang untuk pembebasan lahan tanah pembangunan SMAIT Al Furqon Palembang.',
                'body' => "Alhamdulillah pada hari ini telah diserahkan wakaf melalui uang untuk pembebasan lahan tanah pembangunan SMAIT Al Furqon Palembang. Wakaf ini dari wali murid yang diserahkan kepada Kepala SMAIT Al Furqon Palembang Ustadz Jusman Fitriansyah.\n\nSemoga Allah SWT membalas kebaikan para muwakif dengan pahala yang berlipat ganda dan menjadikan lahan ini ladang amal jariyah yang terus mengalir.",
                'image' => 'images/wakaf-lahan.jpg',
                'category' => 'Berita',
                'published_at' => '2026-07-23 09:00:00',
            ],
            [
                'slug' => 'kencleng-kelas-uwisaf',
                'title' => 'UWISAF Menerima Kencleng Infaq SDIT Al Furqon',
                'excerpt' => 'Kencleng infaq kelas diserahkan oleh SDIT Al Furqon Palembang, program untuk mengedukasi murid agar terbiasa berbagi.',
                'body' => "Alhamdulillah UWISAF kembali menerima kencleng infaq kelas yang diserahkan oleh SDIT Al Furqon Palembang. Kencleng infaq ini merupakan program UWISAF yang bertujuan untuk mengedukasi murid untuk terbiasa berbagi dengan sesama, khususnya yatim dan dhuafa.\n\nBarakallahu fiikum untuk seluruh siswa dan guru SDIT Al Furqon Palembang.",
                'image' => 'images/kisah.jpg',
                'category' => 'Berita',
                'published_at' => '2026-07-22 09:00:00',
            ],
            [
                'slug' => 'wakaf-dan-shodaqoh-parenting',
                'title' => 'Peserta Parenting SIT Al Furqon Berwakaf di UWISAF',
                'excerpt' => 'Open booth UWISAF dalam acara Parenting SIT Al Furqon Palembang di Hotel Aston, 18–19 Juli 2026, bersama Abah Ishan.',
                'body' => "Alhamdulillah UWISAF kembali membuka open booth dalam acara Parenting yang diselenggarakan oleh SIT Al Furqon Palembang di Hotel Aston pada tanggal 18–19 Juli 2026 pukul 07.30 s.d. 18.00. Acara ini menghadirkan Abah Ishan sebagai narasumber pelatihan.\n\nPeserta parenting berpartisipasi aktif berwakaf dan bersedekah melalui booth UWISAF. Jazakumullahu khairan.",
                'image' => 'images/csr.jpg',
                'category' => 'Berita',
                'published_at' => '2026-07-20 09:00:00',
            ],
            [
                'slug' => 'uwisaf-syiarkan-wakaf-ke-anak-tk',
                'title' => 'UWISAF Goes To IGTK Kota Palembang',
                'excerpt' => 'Syiar dakwah wakaf infaq shodaqoh di lingkungan IGTK Kota Palembang dalam rangkaian manasik haji selama 6 hari.',
                'body' => "Alhamdulillah kali ini UWISAF kembali hadir dalam rangka syiar dakwah wakaf infaq shodaqoh di lingkungan IGTK Kota Palembang. Acara ini merupakan kegiatan manasik haji yang dihadiri oleh seluruh TK se-Kota Palembang dan digelar selama 6 hari.\n\nSemoga menjadi pintu keberkahan bagi seluruh peserta dan panitia.",
                'image' => 'images/wakaf-quran.jpg',
                'category' => 'Berita',
                'published_at' => '2026-07-17 09:00:00',
            ],
        ];

        foreach ($posts as $p) {
            Post::create($p);
        }
    }
}
