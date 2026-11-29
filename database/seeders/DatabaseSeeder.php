<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Pengendara;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ==========================================
        // 1. MASTER LAHAN PARKIR KAMPUS 1 (KAHURIPAN)
        // ==========================================
        $k1Gp = Area::create([
            'nama_area'       => 'Kampus 1 - Gedung Parkir Utama',
            'kode_area'       => 'K1-GP',
            'kapasitas_total' => 200,
        ]);

        $feb = Area::create([
            'nama_area'       => 'Kampus 1 - Fakultas Ekonomi & Bisnis (FEB)',
            'kode_area'       => 'FEB',
            'kapasitas_total' => 50,
        ]);

        $fik = Area::create([
            'nama_area'       => 'Kampus 1 - Fakultas Ilmu Kesehatan (FIK)',
            'kode_area'       => 'FIK',
            'kapasitas_total' => 40,
        ]);

        $fkip = Area::create([
            'nama_area'       => 'Kampus 1 - Fakultas Keguruan & Ilmu Pendidikan (FKIP)',
            'kode_area'       => 'FKIP',
            'kapasitas_total' => 60,
        ]);

        $fai = Area::create([
            'nama_area'       => 'Kampus 1 - Fakultas Agama Islam (FAI)',
            'kode_area'       => 'FAI',
            'kapasitas_total' => 30,
        ]);

        $fisip = Area::create([
            'nama_area'       => 'Kampus 1 - Fakultas Ilmu Sosial & Ilmu Politik (FISIP)',
            'kode_area'       => 'FISIP',
            'kapasitas_total' => 40,
        ]);

        $k1Msj = Area::create([
            'nama_area'       => 'Kampus 1 - Area Masjid Al-Hidayah',
            'kode_area'       => 'K1-MSJ',
            'kapasitas_total' => 25,
        ]);

        // ==========================================
        // 2. MASTER LAHAN PARKIR KAMPUS 2 (TAMANSARI)
        // ==========================================
        $ft = Area::create([
            'nama_area'       => 'Kampus 2 - Fakultas Teknik (FT)',
            'kode_area'       => 'FT',
            'kapasitas_total' => 150,
        ]);

        $fp = Area::create([
            'nama_area'       => 'Kampus 2 - Fakultas Pertanian (FP)',
            'kode_area'       => 'FP',
            'kapasitas_total' => 80,
        ]);

        $k2Rek = Area::create([
            'nama_area'       => 'Kampus 2 - Gedung Rektorat',
            'kode_area'       => 'K2-REK',
            'kapasitas_total' => 50,
        ]);

        $k2Msj = Area::create([
            'nama_area'       => 'Kampus 2 - Area Masjid Kampus 2',
            'kode_area'       => 'K2-MSJ',
            'kapasitas_total' => 30,
        ]);

        // ==========================================
        // 3. AKUN ADMIN
        // ==========================================
        User::create([
            'name'     => 'Admin E-Parkir UNSIL',
            'email'    => 'admin@unsil.ac.id',
            'password' => Hash::make('password123'),
            'role'     => 'ADMIN',
        ]);

        // ==========================================
        // 4. AKUN PETUGAS JUKIR (11 AREA + 2 BELUM DITEMPATKAN)
        // ==========================================
        $daftarJukir = [
            // Kampus 1
            ['name' => 'Asep Saepudin',   'email' => 'asep01k1gp@unsil.ac.id',     'area_id' => $k1Gp->id],
            ['name' => 'Budi Hermawan',   'email' => 'budi01feb@unsil.ac.id',      'area_id' => $feb->id],
            ['name' => 'Cecep Supriatna', 'email' => 'cecep01fik@unsil.ac.id',     'area_id' => $fik->id],
            ['name' => 'Dadan Ramdani',   'email' => 'dadan01fkip@unsil.ac.id',    'area_id' => $fkip->id],
            ['name' => 'Endang Suryana',  'email' => 'endang01fai@unsil.ac.id',    'area_id' => $fai->id],
            ['name' => 'Firman Maulana',  'email' => 'firman01fisip@unsil.ac.id',  'area_id' => $fisip->id],
            ['name' => 'Gilang Pratama',  'email' => 'gilang01k1msj@unsil.ac.id',  'area_id' => $k1Msj->id],

            // Kampus 2
            ['name' => 'Hendra Wijaya',   'email' => 'hendra01ft@unsil.ac.id',     'area_id' => $ft->id],
            ['name' => 'Irfan Hakim',     'email' => 'irfan01fp@unsil.ac.id',      'area_id' => $fp->id],
            ['name' => 'Jajang Nurjaman', 'email' => 'jajang01k2rek@unsil.ac.id',  'area_id' => $k2Rek->id],
            ['name' => 'Kurniawan Adi',   'email' => 'kurniawan01k2msj@unsil.ac.id','area_id' => $k2Msj->id],

            // 2 Petugas Belum Ditempatkan (area_id = null)
            ['name' => 'Lukman Nulhakim', 'email' => 'lukman01nonarea@unsil.ac.id', 'area_id' => null],
            ['name' => 'Maman Suherman',  'email' => 'maman01nonarea@unsil.ac.id',  'area_id' => null],
        ];

        foreach ($daftarJukir as $jukir) {
            User::create([
                'name'     => $jukir['name'],
                'email'    => $jukir['email'],
                'password' => Hash::make('password123'),
                'role'     => 'JUKIR',
                'area_id'  => $jukir['area_id'],
            ]);
        }

        // ==========================================
        // 5. AKUN PENGENDARA: MAHASISWA & DOSEN
        // ==========================================
        $mhsUser = User::create([
            'name'     => 'Rizky Pratama',
            'email'    => 'mahasiswa@student.unsil.ac.id',
            'password' => Hash::make('password123'),
            'role'     => 'PENGENDARA',
        ]);

        Pengendara::create([
            'user_id'         => $mhsUser->id,
            'kategori'        => 'MAHASISWA',
            'nomor_identitas' => '227006045',
            'plat_nomor'      => 'Z4521HB',
            'jenis_kendaraan' => 'MOTOR',
        ]);

        $dosenUser = User::create([
            'name'     => 'Dr. Hendra Gunawan, M.T.',
            'email'    => 'dosen@unsil.ac.id',
            'password' => Hash::make('password123'),
            'role'     => 'PENGENDARA',
        ]);

        Pengendara::create([
            'user_id'         => $dosenUser->id,
            'kategori'        => 'DOSEN',
            'nomor_identitas' => '198405122014041002',
            'plat_nomor'      => 'Z1024AA',
            'jenis_kendaraan' => 'MOBIL',
        ]);
    }
}