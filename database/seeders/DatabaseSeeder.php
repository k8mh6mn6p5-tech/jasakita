<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Category;
use App\Models\User;
use App\Models\WorkerProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new \RuntimeException('Akun contoh hanya untuk demo lokal.');
        }
        if (User::exists() || Category::exists()) {
            throw new \RuntimeException('Gunakan database demo kosong.');
        }
        DB::transaction(function () {
            $catalog = [
                'Pertukangan' => ['Tukang kayu', 'Tukang cat', 'Tukang batu', 'Perbaikan furnitur'],
                'Servis rumah' => ['Servis AC', 'Servis kulkas', 'Perbaikan pipa', 'Perbaikan listrik'],
                'Kebersihan' => ['Bersih rumah', 'Cuci sofa', 'Bersih dapur'],
                'Pindahan' => ['Bantu pindahan', 'Angkut barang', 'Bongkar muat'],
                'Taman' => ['Rawat taman', 'Potong rumput', 'Bersih halaman'],
                'Jasa harian' => ['Bantu acara', 'Bantu harian', 'Jaga rumah'],
                'Otomotif' => ['Servis motor', 'Ganti oli', 'Cuci mobil'],
                'Jahit' => ['Jahit pakaian', 'Permak celana', 'Ganti ritsleting'],
            ];
            $groups = [];
            foreach ($catalog as $name => $items) {
                $cat = Category::create(['name' => $name, 'slug' => str()->slug($name), 'description' => implode(', ', $items).'.']);
                $groups[] = $cat->skills()->createMany(array_map(fn ($s) => ['name' => $s], $items));
            }
            $counter = 0;
            $hash = Hash::make(str()->random(32));
            $account = function ($name, $role, $key = null, $photo = null) use (&$counter, $hash) {
                $counter++;

                return User::create(['name' => $name, 'phone' => '0800000'.sprintf('%05d', $counter), 'role' => $role, 'photo' => $photo,
                    'email' => ($key ?? 'demo'.$counter).'@jasakita.test', 'password' => $key ? ucfirst($key).'123!' : $hash]);
            };
            $account('Admin JasaKita', 'admin', 'admin');
            $clients = [$account('Rina Putri', 'customer', 'rina')];
            foreach (['Sari Lestari', 'Hendra Gunawan', 'Dian Puspita', 'Tono Adi', 'Yulia Kurnia', 'Eko Saputra'] as $name) {
                $clients[] = $account($name, 'customer');
            }
            $names = ['Dedi Suherman', 'Rizky Pratama', 'Siti Nurhayati', 'Asep Hidayat', 'Ujang Mulyana', 'Dewi Anggraini', 'Fajar Ramadhan', 'Yanti Kartika', 'Agus Setiawan', 'Taufik Ismail', 'Ratna Sari', 'Rudi Wijaya', 'Dadang Surya', 'Nur Aini', 'Hadi Kurnia', 'Indah Pratiwi', 'Budi Santoso', 'Iman Firmansyah', 'Maya Pertiwi', 'Dani Saputra'];
            $description = ['Saya membawa alat sendiri dan merapikan area kerja setelah selesai. Saya juga bisa membantu memilih bahan sesuai anggaran.',
                'Saya memeriksa masalahnya dahulu dan menjelaskan pilihan perbaikan sebelum mulai. Biaya suku cadang dibahas terpisah.',
                'Saya membersihkan setiap sudut dengan teliti. Beri tahu saya jika ada permukaan yang perlu perawatan khusus.',
                'Saya membantu menata, mengangkat, dan memindahkan barang dengan aman. Mohon sebutkan jumlah barang dan akses tangga.',
                'Saya merawat tanaman, merapikan area hijau dan mengumpulkan sisa daun setelah bekerja.',
                'Saya siap membantu pekerjaan harian di rumah maupun persiapan acara keluarga. Jam kerja bisa disepakati bersama.',
                'Saya melayani panggilan ke rumah. Saya membawa peralatan kerja dan menjelaskan kondisi kendaraan sebelum mulai.',
                'Saya menerima penyesuaian ukuran dan perbaikan pakaian. Saya akan mengukur dan memastikan hasilnya nyaman dipakai.'];
            $comments = ['Datang sesuai jadwal dan hasilnya rapi. Terima kasih!', 'Komunikasinya jelas, biaya sesuai kesepakatan awal.', 'Pekerjaan selesai tepat waktu. Sangat membantu keluarga kami.', 'Hasilnya bagus, area kerja juga ditinggalkan bersih.', 'Mudah diajak berdiskusi dan teliti saat bekerja.', 'Ramah dan sigap. Semua kebutuhan kami ditangani dengan baik.'];
            foreach ($names as $i => $name) {
                $k = $i % 8;
                $area = WorkerProfile::AREAS[$i % 10];
                $main = $groups[$k][$i < 8 ? 0 : ($i < 16 ? ($i === 9 ? 2 : 1) : 2)];
                $w = $account($name, 'worker', [0 => 'dedi', 16 => 'budi'][$i] ?? null, $i < 16 ? "seed:$i" : null);
                $rate = [150, 85, 55, 180, 100, 75, 65, 40][$k] * 1000 + intdiv($i, 8) * 10000;
                $unit = ['hari', 'pekerjaan', 'jam', 'pekerjaan', 'hari', 'hari', 'pekerjaan', 'pekerjaan'][$k];
                $p = $w->profile()->create(['bio' => $description[$k], 'experience' => 'Berpengalaman '.(3 + (7 + $i) % 10).' tahun menangani layanan '.strtolower($main->name).' untuk pelanggan di '.$area.' dan sekitarnya.',
                    'service_area' => $area, 'estimated_rate' => $rate, 'rate_unit' => $unit, 'available' => ! in_array($i, [11, 14])]);
                $p->skills()->sync([$main->id, $groups[$k]->last()->id]);
                $number = $i === 16 ? 0 : ($i === 0 ? 6 : ($i === 2 ? 5 : ($i === 1 ? 4 : 2 + $i % 4)));
                for ($j = 0; $j < $number; $j++) {
                    $date = now()->subDays(6 * $i + $j + 2)->setTime(9, 0);
                    $c = $clients[$j];
                    $b = Booking::create(['customer_id' => $c->id, 'worker_id' => $w->id, 'skill_id' => $main->id, 'skill_name' => $main->name,
                        'service_area' => $area, 'address' => 'Jalan Contoh No. 12, '.$area, 'scheduled_at' => $date, 'description' => 'Mohon bantuan untuk layanan '.strtolower($main->name).' di rumah kami.',
                        'estimated_amount' => $rate, 'rate_unit' => $unit, 'status' => 'COMPLETED', 'created_at' => $date->copy()->subDays(2), 'updated_at' => $date->copy()->addHours(4), 'completed_at' => $date->copy()->addHours(4)]);
                    foreach (['PENDING' => -48, 'ACCEPTED' => -24, 'COMPLETED' => 4] as $status => $offset) {
                        DB::table('booking_events')->insert(['booking_id' => $b->id, 'user_id' => $offset === -48 ? $c->id : $w->id, 'status' => $status, 'created_at' => $date->copy()->addHours($offset)]);
                    }
                    $b->review()->create(['customer_id' => $c->id, 'worker_id' => $w->id, 'rating' => (string) (5 - (int) ($j === 0 || ($i >= 3 && $j === 1))),
                        'comment' => $comments[($j + $i) % 6], 'created_at' => $date->copy()->addHours(6)]);
                }
            }
        });
    }
}
