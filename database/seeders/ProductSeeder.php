<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $survei = Category::where('slug', 'alat-survei-dan-pemetaan')->first();
        $uji    = Category::where('slug', 'alat-uji-konstruksi')->first();
        $k3     = Category::where('slug', 'perlengkapan-k3')->first();
        $bantu  = Category::where('slug', 'alat-bantu-lapangan')->first();

        $products = [
            // ─── Alat Survei dan Pemetaan (7 Produk) ──────────────────────
            [
                'category_id'  => $survei->id,
                'sku'          => 'SRV-TSD-01',
                'name'         => 'Total Station Digital',
                'description'  => 'Instrumen ukur sudut dan jarak elektro-optis dengan ketelitian tinggi untuk pemetaan topografi dan rekayasa konstruksi. Dilengkapi layar ganda monokrom, kompensator sumbu ganda, serta memori internal penyimpanan ribuan titik koordinat. Sangat andal untuk pengukuran batas lahan, stake-out fondasi, dan deformasi struktur.',
                'stock_status' => 'tersedia',
            ],
            [
                'category_id'  => $survei->id,
                'sku'          => 'SRV-THD-02',
                'name'         => 'Theodolite Digital',
                'description'  => 'Alat pengukur sudut horizontal dan vertikal berpresisi 2 detik dengan pembacaan digital otomatis pada layar LCD. Memiliki sensor kemiringan sensitif dan teleskop perbesaran 30x dengan lensa anti-refleksi. Ideal untuk penentuan as bangunan, leveling vertikal kolom beton, dan pekerjaan survei lapangan.',
                'stock_status' => 'habis', // Status habis (1 dari 2)
            ],
            [
                'category_id'  => $survei->id,
                'sku'          => 'SRV-ALV-03',
                'name'         => 'Automatic Level 32x',
                'description'  => 'Waterpass optik otomatis dengan daya perbesaran lensa 32x dan kompensator redaman magnetik yang stabil terhadap getaran mesin proyek. Bodi logam berstandar proteksi IP54 tahan debu dan percikan air hujan. Memudahkan pengukuran beda tinggi kontur tanah dan perataan elevasi jalan.',
                'stock_status' => 'tersedia',
            ],
            [
                'category_id'  => $survei->id,
                'sku'          => 'SRV-RTK-04',
                'name'         => 'GPS GNSS RTK',
                'description'  => 'Receiver pemetaan satelit multi-konstelasi dengan teknologi RTK untuk penentuan koordinat real-time berketelitian milimeter. Mendukung komunikasi radio UHF internal dan modem seluler 4G untuk koneksi base-rover yang stabil di berbagai medan. Dilengkapi sensor IMU bebas kalibrasi untuk pengukuran pada sudut kemiringan tiang survei.',
                'stock_status' => 'tersedia',
            ],
            [
                'category_id'  => $survei->id,
                'sku'          => 'SRV-RMU-05',
                'name'         => 'Rambu Ukur Aluminium 5 m',
                'description'  => 'Mistar ukur teleskopik berbahan aluminium paduan tebal sepanjang 5 meter dengan skala graduasi milimeter dan huruf E kontras tinggi. Dilengkapi nivo bulat untuk memastikan ketegakan posisi rambu saat pembacaan optik waterpass. Sambungan antar segmen diperkuat tombol pengunci pegas logam yang kokoh.',
                'stock_status' => 'tersedia',
            ],
            [
                'category_id'  => $survei->id,
                'sku'          => 'SRV-PRF-06',
                'name'         => 'Prisma Reflektor dengan Tripod',
                'description'  => 'Prisma reflektor tunggal presisi tinggi berlapis tembaga dengan target plate berwarna kontras dan offset standar. Dilengkapi unit tribrach optik berkualitas serta tripod aluminium tugas berat dengan sistem pengunci ganda. Menjamin stabilitas pemantulan sinyal laser pada pengukuran jarak jauh.',
                'stock_status' => 'tersedia',
            ],
            [
                'category_id'  => $survei->id,
                'sku'          => 'SRV-LDM-07',
                'name'         => 'Laser Distance Meter 100 m',
                'description'  => 'Pengukur jarak laser digital portabel dengan jangkauan pengukuran hingga 100 meter dan akurasi ±1.5 mm. Dilengkapi fungsi kalkulasi otomatis luas, volume, dan teorema Pythagoras langsung di layar berwarna backlit. Memiliki sensor kemiringan 360 derajat untuk pengukuran jarak horizontal tidak langsung secara praktis.',
                'stock_status' => 'tersedia',
            ],

            // ─── Alat Uji Konstruksi (3 Produk) ───────────────────────────
            [
                'category_id'  => $uji->id,
                'sku'          => 'UJI-CTH-01',
                'name'         => 'Concrete Test Hammer',
                'description'  => 'Palu pantul uji beton non-destruktif tipe N dengan energi impak 2.207 Nm untuk estimasi kekuatan tekan beton struktur di lapangan. Bodi aluminium ringan dengan skala pembacaan nilai rebound yang presisi serta kurva konversi kekuatan standar. Dilengkapi batu gosok perata permukaan dan kotak penyimpanan jinjing yang kokoh.',
                'stock_status' => 'tersedia',
            ],
            [
                'category_id'  => $uji->id,
                'sku'          => 'UJI-STS-02',
                'name'         => 'Slump Test Set',
                'description'  => 'Perangkat lengkap pengujian konsistensi dan kelecakan adukan beton segar sesuai standar SNI dan ASTM. Terdiri dari kerucut slump baja tebal anti-karat, pelat dasar dengan klem penginjak kaki, batang pemadat bundar, dan sendok semen. Memastikan kontrol kualitas mutu beton ready-mix sebelum proses pengecoran dimulai.',
                'stock_status' => 'tersedia',
            ],
            [
                'category_id'  => $uji->id,
                'sku'          => 'UJI-CKB-03',
                'name'         => 'Cetakan Kubus Beton 15 cm',
                'description'  => 'Cetakan spesimen uji kuat tekan beton berbentuk kubus ukuran 15 x 15 x 15 cm berbahan besi cor berat berkualitas tinggi. Didesain dengan sambungan presisi dan baut pengencang yang mudah dibuka tanpa merusak bentuk sampel beton. Dinding bagian dalam halus untuk menghasilkan permukaan benda uji yang rata dan tegak lurus.',
                'stock_status' => 'habis', // Status habis (2 dari 2)
            ],

            // ─── Perlengkapan K3 (4 Produk) ───────────────────────────────
            [
                'category_id'  => $k3->id,
                'sku'          => 'K3-HLM-01',
                'name'         => 'Helm Proyek',
                'description'  => 'Helm keselamatan kerja lapangan berbahan HDPE tahan benturan tinggi dengan sertifikasi keselamatan industri standar nasional. Dilengkapi sistem suspensi inner harness 6 titik dengan roda putar pengatur lingkar kepala yang presisi. Memiliki ventilasi sirkulasi udara dan tali dagu elastis untuk kenyamanan kerja sepanjang hari.',
                'stock_status' => 'tersedia',
            ],
            [
                'category_id'  => $k3->id,
                'sku'          => 'K3-RMP-02',
                'name'         => 'Rompi Safety Reflektif',
                'description'  => 'Rompi keselamatan kerja lapangan berbahan polyester mesh berpori dengan pita reflektif visibilitas tinggi standar EN 471. Memantulkan cahaya secara optimal saat terkena sorot lampu pada malam hari atau kondisi medan minim penerangan. Dilengkapi ritsleting depan kuat dan kantong serbaguna untuk kartu identitas, alat tulis, dan gawai.',
                'stock_status' => 'tersedia',
            ],
            [
                'category_id'  => $k3->id,
                'sku'          => 'K3-SPT-03',
                'name'         => 'Sepatu Safety',
                'description'  => 'Sepatu pelindung kerja berbahan kulit asli dengan ujung pelindung baja tahan tekanan beban benturan hingga 200 Joule. Sol luar berbahan polyurethane anti-slip, tahan minyak, zat kimia ringan, serta antistatis untuk medan kerja ekstrem. Dilengkapi bantalan insole ergonomis yang empuk guna mencegah kelelahan kaki saat inspeksi proyek.',
                'stock_status' => 'tersedia',
            ],
            [
                'category_id'  => $k3->id,
                'sku'          => 'K3-KCM-04',
                'name'         => 'Kacamata Safety',
                'description'  => 'Kacamata pelindung mata dengan lensa polikarbonat bening tahan gores dan anti-pecah dari percikan partikel material proyek. Memberikan perlindungan optimal dari radiasi sinar UV dan debu lapangan tanpa mendistorsi sudut pandang surveyor. Gagang kacamata ergonomis berlapis karet fleksibel nyaman digunakan bersamaan dengan helm proyek.',
                'stock_status' => 'tersedia',
            ],

            // ─── Alat Bantu Lapangan (3 Produk) ───────────────────────────
            [
                'category_id'  => $bantu->id,
                'sku'          => 'BLP-RMF-01',
                'name'         => 'Roll Meter Fiber 50 m',
                'description'  => 'Meteran gulung pita fiber fleksibel sepanjang 50 meter yang tahan regang, anti-kusut, dan tidak mudah patah saat terinjak. Menggunakan rangka plastik ABS berdaya tahan benturan tinggi dengan tuas pemutar gulungan cepat. Skala graduasi cetak tahan gesekan dan tahan air, ideal untuk pengukuran panjang jalan dan dimensi tapak proyek.',
                'stock_status' => 'tersedia',
            ],
            [
                'category_id'  => $bantu->id,
                'sku'          => 'BLP-PSK-02',
                'name'         => 'Patok Survei Kayu (isi 50)',
                'description'  => 'Patok penanda batas dan titik pengukuran berbahan kayu keras kering oven dengan ujung runcing untuk kemudahan pemancangan ke tanah. Satu bundel berisi 50 batang patok ukuran panjang 50 cm dengan kepala datar yang mudah diberi paku payung penanda koordinat. Tahan lapuk terhadap kelembaban tanah selama tahapan pelaksanaan konstruksi.',
                'stock_status' => 'tersedia',
            ],
            [
                'category_id'  => $bantu->id,
                'sku'          => 'BLP-CSL-03',
                'name'         => 'Cat Semprot Tanda Lapangan',
                'description'  => 'Cat aerosol penanda titik survei dan batas galian dengan formula cepat kering dan pigmen warna fluoresen yang sangat mencolok. Dilengkapi nosel semprot khusus 360 derajat yang dapat diaplikasikan terbalik langsung menghadap permukaan tanah, aspal, maupun beton. Hasil semprotan tahan terhadap hujan dan panas terik matahari hingga berbulan-bulan.',
                'stock_status' => 'tersedia',
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(
                ['sku' => $data['sku']],
                $data
            );
        }
    }
}
