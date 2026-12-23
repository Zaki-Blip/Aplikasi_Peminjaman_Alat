<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetFine;
use App\Models\AssetReturn;
use App\Models\Category;
use App\Models\Classroom;
use App\Models\Major;
use App\Models\Student;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class RealisticRandomSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake('id_ID');

        // 1. Pastikan role & akun demo tersedia
        $this->call(DemoAccountSeeder::class);

        $studentRole = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);
        $staffUsers = User::role(['super_admin', 'staff'])->get();
        if ($staffUsers->isEmpty()) {
            $staffUsers = User::limit(2)->get();
        }

        // 2. Jurusan (Majors)
        $majorSeeds = [
            ['name' => 'Rekayasa Perangkat Lunak', 'code' => 'RPL'],
            ['name' => 'Teknik Komputer dan Jaringan', 'code' => 'TKJ'],
            ['name' => 'Desain Komunikasi Visual', 'code' => 'DKV'],
            ['name' => 'Multimedia', 'code' => 'MM'],
            ['name' => 'Akuntansi dan Keuangan Lembaga', 'code' => 'AKL'],
            ['name' => 'Manajemen Perkantoran', 'code' => 'MP'],
            ['name' => 'Teknik Kendaraan Ringan', 'code' => 'TKR'],
            ['name' => 'Teknik Elektronika Industri', 'code' => 'TEI'],
        ];

        $majors = collect($majorSeeds)->map(function (array $item) {
            return Major::firstOrCreate(
                ['code' => $item['code']],
                ['name' => $item['name'], 'is_active' => true]
            );
        });

        // 3. Kelas (Classrooms)
        $levelRomawi = [10 => 'X', 11 => 'XI', 12 => 'XII'];
        $classrooms = collect();

        foreach ($majors as $major) {
            foreach ([10, 11, 12] as $level) {
                $rombelCount = rand(1, 2);
                for ($i = 1; $i <= $rombelCount; $i++) {
                    $name = $levelRomawi[$level] . ' ' . $major->code . ' ' . $i;
                    $classrooms->push(Classroom::firstOrCreate(
                        [
                            'major_id' => $major->id,
                            'name' => $name,
                            'level' => $level,
                        ],
                        ['is_active' => true]
                    ));
                }
            }
        }

        // 4. Lengkapi profil Student untuk akun demo siswa1-siswa6 jika belum ada
        $demoStudents = User::where('email', 'like', 'siswa%@sekolah.test')->get();
        foreach ($demoStudents as $demoUser) {
            if (! Student::where('user_id', $demoUser->id)->exists()) {
                Student::create([
                    'user_id' => $demoUser->id,
                    'classroom_id' => $classrooms->random()->id,
                    'nisn' => $this->generateUniqueNisn(),
                    'phone_number' => '08' . rand(11, 99) . rand(10000000, 99999999),
                    'gender' => $faker->randomElement(['male', 'female']),
                    'address' => $faker->address(),
                ]);
            }
        }

        // 5. Tambah 70 Siswa acak baru
        $hashedPassword = Hash::make(DemoAccountSeeder::PASSWORD);
        $studentUsers = collect($demoStudents);

        for ($i = 0; $i < 70; $i++) {
            $gender = $faker->randomElement(['male', 'female']);
            $name = $gender === 'male' ? $faker->name('male') : $faker->name('female');
            $email = Str::slug($name, '.') . '.' . rand(1000, 99999) . '@siswa.sekolah.test';

            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => $hashedPassword,
                'email_verified_at' => now(),
            ]);
            $user->assignRole($studentRole);

            Student::create([
                'user_id' => $user->id,
                'classroom_id' => $classrooms->random()->id,
                'nisn' => $this->generateUniqueNisn(),
                'phone_number' => '08' . rand(11, 99) . rand(10000000, 99999999),
                'gender' => $gender,
                'address' => $faker->address(),
            ]);

            $studentUsers->push($user);
        }

        // 6. Kategori Alat (Categories)
        $categorySeeds = [
            ['name' => 'Komputer & Laptop', 'description' => 'Perangkat laptop, PC, dan aksesoris komputasi untuk praktik siswa.'],
            ['name' => 'Jaringan & Server', 'description' => 'Router, switch, access point, crimping tool, dan LAN tester.'],
            ['name' => 'Multimedia & Kamera', 'description' => 'Kamera DSLR, mirrorless, lensa, tripod, dan gimbal stabilizer.'],
            ['name' => 'Audio & Sound System', 'description' => 'Mikrofon wireless, audio mixer, speaker aktif, dan recorder.'],
            ['name' => 'Presentasi & Proyektor', 'description' => 'Proyektor LCD, layar portable, pointer, dan kabel HDMI/VGA.'],
            ['name' => 'Elektronika & Solder', 'description' => 'Multimeter digital, osiloskop, power supply, dan station solder.'],
            ['name' => 'Perkakas & Bengkel', 'description' => 'Kunci pas, obeng presisi, bor listrik, dan toolkit mekanik.'],
            ['name' => 'Laboratorium Sains', 'description' => 'Mikroskop, gelas ukur, timbangan digital, dan alat peraga IPA.'],
            ['name' => 'Alat Ukur & Survey', 'description' => 'Meteran laser, jangka sorong digital, dan waterpass.'],
            ['name' => 'Perlengkapan Acara', 'description' => 'Handy talkie, papan jalan, stopwach, dan lampu studio LED.'],
        ];

        $categories = collect($categorySeeds)->mapWithKeys(function (array $cat) {
            $model = Category::firstOrCreate(
                ['name' => $cat['name']],
                ['description' => $cat['description'], 'is_active' => true]
            );
            return [$cat['name'] => $model];
        });

        // 7. Data Alat / Aset (Assets) - 60 jenis alat realistis & acak
        $assetCatalog = [
            'Komputer & Laptop' => [
                ['Laptop Lenovo ThinkPad L14', 'LNV', 7500000],
                ['Laptop ASUS VivoBook 14', 'ASU', 6800000],
                ['Laptop Acer Aspire 5', 'ACR', 6500000],
                ['Tablet Wacom Intuos Medium', 'WCM', 2800000],
                ['Monitor Portable ASUS ZenScreen', 'ZNS', 3200000],
                ['Scanner Dokumen Epson DS-1630', 'SCN', 4500000],
            ],
            'Jaringan & Server' => [
                ['Router MikroTik RB750Gr3 hEX', 'MKT', 950000],
                ['Switch Managed TP-Link 24 Port', 'SWT', 2400000],
                ['Access Point Ubiquiti UniFi AC Lite', 'UBQ', 1650000],
                ['Tang Crimping RJ45 Proskit', 'CRM', 250000],
                ['LAN Cable Tester Noyafa NF-8209', 'LNT', 650000],
                ['Fusion Splicer Mini Fiber Optic', 'FSP', 14500000],
            ],
            'Multimedia & Kamera' => [
                ['Kamera Canon EOS 200D II Kit', 'CNN', 9200000],
                ['Kamera Sony Alpha A6400 Body', 'SNY', 13500000],
                ['Lensa Canon EF 50mm f/1.8 STM', 'LNS', 1950000],
                ['Tripod Takara Rover 66', 'TRP', 550000],
                ['Gimbal Stabilizer DJI Ronin SC', 'GMB', 4800000],
                ['Flash Eksternal Godox TT600', 'FLS', 980000],
                ['Action Cam GoPro Hero 11', 'GPR', 6200000],
            ],
            'Audio & Sound System' => [
                ['Mic Wireless Saramonic Blink 500', 'SRM', 2600000],
                ['Mic Condenser Audio-Technica AT2020', 'ATC', 1750000],
                ['Audio Mixer Behringer Xenyx Q802USB', 'MXR', 1850000],
                ['Speaker Aktif Huper 15 Inch', 'SPK', 4500000],
                ['Voice Recorder Zoom H1n', 'ZOM', 1600000],
                ['Headphone Monitoring Sony MDR-7506', 'HDP', 1550000],
            ],
            'Presentasi & Proyektor' => [
                ['Proyektor Epson EB-X500 XGA', 'EPS', 6400000],
                ['Proyektor BenQ MS560 SVGA', 'BNQ', 5300000],
                ['Layar Proyektor Tripod 70 Inch', 'SCR', 950000],
                ['Laser Pointer Logitech R400', 'LGT', 420000],
                ['Kabel HDMI 15 Meter Vention', 'HDM', 320000],
                ['Converter HDMI to VGA Ugreen', 'CNV', 145000],
            ],
            'Elektronika & Solder' => [
                ['Multimeter Digital Sanwa CD800a', 'SNW', 780000],
                ['Oscilloscope Digital Rigol DS1054Z', 'RGL', 6800000],
                ['Soldering Station Hakko FX-888D', 'HAK', 1850000],
                ['DC Power Supply 30V 5A', 'PSU', 950000],
                ['Hot Air Gun Blower SMD 858D', 'BLW', 620000],
                ['Logic Analyzer 8 Channel USB', 'LGA', 280000],
            ],
            'Perkakas & Bengkel' => [
                ['Bor Cordless Makita 12V', 'MKT', 1750000],
                ['Set Kunci Sok Tekiro 24 Pcs', 'TKR', 850000],
                ['Obeng Presisi Set Xiaomi Wiha', 'WHA', 350000],
                ['Gerinda Tangan Bosch GWS 060', 'BSC', 720000],
                ['Tang Ampere Digital UNI-T', 'UNT', 540000],
                ['Kabel Roll 25 Meter Krisbow', 'KRL', 380000],
            ],
            'Laboratorium Sains' => [
                ['Mikroskop Binokuler Olympus CX23', 'OLY', 12500000],
                ['Timbangan Digital Analitik 0.01g', 'TMB', 1450000],
                ['pH Meter Digital Hanna', 'PHM', 890000],
                ['Centrifuge Lab 6 Tabung', 'CNT', 3400000],
                ['Thermometer Infrared Fluke', 'THM', 1200000],
                ['Kit Praktikum Listrik Dinamis', 'KLD', 1100000],
            ],
            'Alat Ukur & Survey' => [
                ['Jangka Sorong Digital Mitutoyo', 'MTT', 1950000],
                ['Meteran Laser Bosch GLM 40', 'GLM', 1350000],
                ['Mikrometer Sekrup 0-25mm', 'MKR', 680000],
                ['Lux Meter Digital Krisbow', 'LUX', 720000],
                ['Sound Level Meter Digital', 'SLM', 810000],
                ['Anemometer Digital', 'ANM', 690000],
            ],
            'Perlengkapan Acara' => [
                ['Handy Talkie Baofeng UV-5R', 'HTB', 380000],
                ['Lampu Studio LED Godox SL60W', 'GSL', 2250000],
                ['Softbox Octagon 80cm + Stand', 'SFX', 650000],
                ['Green Screen Portable 2x3m', 'GRS', 850000],
                ['Stopwatch Digital Casio', 'STW', 290000],
                ['Megaphone Toa ZR-2015S', 'TOA', 920000],
            ],
        ];

        $fundingSources = ['Dana BOS', 'DAK Pendidikan', 'Komite Sekolah', 'Hibah Pemerintah', 'CSR Industri'];
        $assets = collect();

        foreach ($assetCatalog as $categoryName => $items) {
            $category = $categories->get($categoryName);
            foreach ($items as [$assetName, $prefix, $basePrice]) {
                $goodQty = rand(4, 18);
                $damagedQty = rand(0, 2);
                $lostQty = rand(0, 1);
                $borrowedQty = 0;
                $totalQty = $goodQty + $damagedQty + $borrowedQty + $lostQty;
                $availableQty = $goodQty;

                $code = $prefix . '-' . strtoupper(Str::random(3)) . '-' . rand(100, 999);

                $asset = Asset::create([
                    'category_id' => $category->id,
                    'name' => $assetName,
                    'code' => $code,
                    'description' => $assetName . ' milik laboratorium/sarpras sekolah untuk kegiatan praktikum, proyek, dan pembelajaran siswa.',
                    'is_available' => $availableQty > 0,
                    'total_qty' => $totalQty,
                    'good_qty' => $goodQty,
                    'damaged_qty' => $damagedQty,
                    'borrowed_qty' => $borrowedQty,
                    'lost_qty' => $lostQty,
                    'available_qty' => $availableQty,
                    'purchase_price' => $basePrice + rand(-150000, 250000),
                    'funding_source' => $faker->randomElement($fundingSources),
                ]);

                $assets->push($asset);
            }
        }

        // 8. Transaksi Peminjaman (Tickets), Pengembalian (AssetReturns), & Denda (AssetFines)
        $borrowNotes = [
            'Untuk praktikum mata pelajaran produktif di lab.',
            'Keperluan dokumentasi kegiatan OSIS dan sekolah.',
            'Pengambilan video tugas proyek akhir kelompok.',
            'Persiapan lomba kompetensi siswa (LKS).',
            'Simulasi presentasi proyek di aula sekolah.',
            'Uji coba jaringan lokal dan konfigurasi router.',
            'Kegiatan ekstrakurikuler rutin minggu ini.',
            'Pengukuran dan kalibrasi alat praktikum kelas.',
        ];

        $statuses = ['booked', 'borrowed', 'verifying', 'returned', 'returned', 'returned', 'cancelled'];
        $ticketCount = 165;

        for ($i = 0; $i < $ticketCount; $i++) {
            $asset = $assets->random();
            $borrower = $studentUsers->random();
            $status = $faker->randomElement($statuses);

            // Hitung sisa stok tersedia saat ini pada asset
            $currentAvailable = max(0, $asset->good_qty - $asset->borrowed_qty);

            // Jika stok habis dan status butuh stok aktif, jadikan returned/cancelled
            if (in_array($status, ['booked', 'borrowed', 'verifying'], true) && $currentAvailable < 1) {
                $status = $faker->randomElement(['returned', 'cancelled']);
            }

            $maxQty = $currentAvailable >= 1 ? min(3, $currentAvailable) : 1;
            $qty = rand(1, max(1, $maxQty));

            $bookedAt = Carbon::now()->subDays(rand(1, 90))->subHours(rand(0, 12));
            $borrowedAt = null;
            $dueAt = null;
            $returnedAt = null;

            if ($status === 'booked') {
                $dueAt = (clone $bookedAt)->addDays(rand(2, 7))->toDateString();
            } elseif (in_array($status, ['borrowed', 'verifying'], true)) {
                $bookedAt = Carbon::now()->subDays(rand(1, 10))->subHours(rand(1, 8));
                $borrowedAt = (clone $bookedAt)->addHours(rand(1, 6));
                // Sebagian ada yang melewati jatuh tempo agar data keterlambatan muncul
                $dueAt = rand(1, 100) <= 25
                    ? Carbon::now()->subDays(rand(1, 4))->toDateString()
                    : Carbon::now()->addDays(rand(1, 6))->toDateString();

                $asset->borrowed_qty += $qty;
                $asset->available_qty = max(0, $asset->good_qty - $asset->borrowed_qty);
                $asset->total_qty = $asset->good_qty + $asset->damaged_qty + $asset->borrowed_qty + $asset->lost_qty;
                $asset->is_available = $asset->available_qty > 0;
                $asset->save();
            } elseif ($status === 'returned') {
                $borrowedAt = (clone $bookedAt)->addHours(rand(1, 5));
                $dueCarbon = (clone $borrowedAt)->addDays(rand(2, 7));
                $dueAt = $dueCarbon->toDateString();

                $isLate = rand(1, 100) <= 22;
                $returnedAt = $isLate
                    ? (clone $dueCarbon)->addDays(rand(1, 5))->addHours(rand(1, 6))
                    : (clone $borrowedAt)->addDays(rand(1, 3))->addHours(rand(1, 5));

                if ($returnedAt->greaterThan(Carbon::now())) {
                    $returnedAt = Carbon::now()->subHours(rand(1, 24));
                }
            }

            $ticket = Ticket::create([
                'user_id' => $borrower->id,
                'asset_id' => $asset->id,
                'ticket_number' => 'TKT-' . $bookedAt->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'qty' => $qty,
                'booked_at' => $bookedAt,
                'borrowed_at' => $borrowedAt,
                'due_at' => $dueAt,
                'returned_at' => $returnedAt,
                'status' => $status,
                'note' => $faker->randomElement($borrowNotes),
            ]);

            if ($status === 'returned') {
                $roll = rand(1, 100);
                $condition = $roll <= 82 ? 'good' : ($roll <= 95 ? 'damaged' : 'lost');

                $processor = $staffUsers->isNotEmpty() ? $staffUsers->random() : $borrower;

                $returnRecord = AssetReturn::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $processor->id,
                    'asset_id' => $asset->id,
                    'qty' => $qty,
                    'condition' => $condition,
                    'returned_at' => $returnedAt,
                    'noted' => match ($condition) {
                        'good' => 'Alat dikembalikan dalam kondisi baik dan lengkap.',
                        'damaged' => 'Terdapat kerusakan ringan/sedang pada komponen saat pemeriksaan.',
                        'lost' => 'Alat atau kelengkapan utama dilaporkan hilang oleh peminjam.',
                    },
                ]);

                // Buat denda jika terlambat, rusak, atau hilang
                $lateDays = $dueAt && $returnedAt
                    ? max(0, Carbon::parse($dueAt)->startOfDay()->diffInDays($returnedAt->copy()->startOfDay(), false))
                    : 0;

                if ($lateDays > 0) {
                    AssetFine::create([
                        'asset_return_id' => $returnRecord->id,
                        'type' => 'late',
                        'amount' => $lateDays * 10000,
                        'noted' => "Keterlambatan pengembalian selama {$lateDays} hari.",
                    ]);
                }

                if ($condition === 'damaged') {
                    AssetFine::create([
                        'asset_return_id' => $returnRecord->id,
                        'type' => 'damaged',
                        'amount' => rand(3, 25) * 10000,
                        'noted' => 'Biaya perbaikan/servis kerusakan alat.',
                    ]);
                } elseif ($condition === 'lost') {
                    AssetFine::create([
                        'asset_return_id' => $returnRecord->id,
                        'type' => 'lost',
                        'amount' => max(100000, (int) round(($asset->purchase_price ?? 500000) * 0.5)),
                        'noted' => 'Denda penggantian unit alat yang hilang.',
                    ]);
                }
            }
        }

        $this->command?->info('RealisticRandomSeeder selesai: jurusan, kelas, siswa, kategori, aset, tiket, pengembalian, dan denda berhasil ditambahkan.');
    }

    private function generateUniqueNisn(): string
    {
        do {
            $nisn = '00' . rand(10000000, 99999999);
        } while (Student::where('nisn', $nisn)->exists());

        return $nisn;
    }
}
