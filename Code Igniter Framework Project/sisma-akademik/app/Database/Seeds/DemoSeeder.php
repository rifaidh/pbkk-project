<?php

namespace App\Database\Seeds;

use App\Models\DosenModel;
use App\Models\MahasiswaModel;
use App\Models\MataKuliahModel;
use App\Models\UserModel;
use CodeIgniter\Database\Seeder;
use RuntimeException;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (ENVIRONMENT !== 'development') {
            throw new RuntimeException('DemoSeeder hanya dapat dijalankan di lingkungan development.');
        }

        $this->db->transException(true)->transStart();

        $users = new UserModel($this->db);
        foreach ([
            ['Admin Akademik', 'admin@sisma.test', 'AdminSisma!2026', 'admin'],
            ['Staf Akademik', 'staf@sisma.test', 'StafSisma!2026', 'staf'],
        ] as [$nama, $email, $password, $role]) {
            if ($users->where('email', $email)->first() === null) {
                $users->insert(['nama' => $nama, 'email' => $email, 'password_hash' => password_hash($password, PASSWORD_DEFAULT), 'role' => $role]);
            }
        }

        $students = new MahasiswaModel($this->db);
        foreach ([
            ['5025241001', 'Aditya Pratama', 'aditya', 'Teknik Informatika', 2024],
            ['5025241002', 'Keisya Anindita', 'keisya', 'Teknik Informatika', 2024],
            ['5025241003', 'Muhammad Rafi', 'rafi', 'Teknik Informatika', 2024],
            ['5025231004', 'Nadia Ramadhani', 'nadia', 'Sistem Informasi', 2023],
            ['5025251005', 'Alif Maulana', 'alif', 'Sistem Informasi', 2025],
            ['5025241006', 'Dinda Maharani', 'dinda', 'Teknik Informatika', 2024],
            ['5025251007', 'Fajar Wicaksono', 'fajar', 'Teknologi Informasi', 2025],
            ['5025251008', 'Salsabila Putri', 'salsabila', 'Teknik Informatika', 2025],
        ] as [$nim, $nama, $email, $prodi, $angkatan]) {
            if ($students->where('nim', $nim)->first() === null) {
                $students->insert([
                    'nim' => $nim, 'nama' => $nama, 'email' => $email . '@mhs.sisma.test',
                    'prodi' => $prodi, 'angkatan' => $angkatan,
                ]);
            }
        }

        $lecturers = new DosenModel($this->db);
        $lecturerIds = [];
        foreach ([
            ['0011018001', 'Dr. Arif Santoso', 'arif', 'Teknik Informatika'],
            ['0015028202', 'Dr. Maya Lestari', 'maya', 'Sistem Informasi'],
            ['0020038503', 'Rendra Wijaya, M.Kom.', 'rendra', 'Teknik Informatika'],
            ['0025058704', 'Citra Permata, M.T.', 'citra', 'Teknologi Informasi'],
            ['0016088105', 'Dr. Dian Puspita', 'dian', 'Teknik Informatika'],
        ] as [$nidn, $nama, $email, $prodi]) {
            $existing = $lecturers->where('nidn', $nidn)->first();
            $lecturerIds[$nidn] = $existing['id'] ?? $lecturers->insert([
                'nidn' => $nidn, 'nama' => $nama, 'email' => $email . '@sisma.test', 'prodi' => $prodi,
            ]);
        }

        $courses = new MataKuliahModel($this->db);
        foreach ([
            ['IF101', 'Dasar Pemrograman', 4, 1, '0011018001'],
            ['IF204', 'Struktur Data', 3, 2, '0011018001'],
            ['IF301', 'Basis Data', 3, 3, '0016088105'],
            ['IF305', 'Jaringan Komputer', 3, 3, '0025058704'],
            ['IF410', 'Rekayasa Perangkat Lunak', 3, 4, '0020038503'],
            ['SI401', 'Pemodelan Proses Bisnis', 3, 4, '0015028202'],
            ['IF502', 'Pemrograman Berbasis Kerangka Kerja', 3, 5, '0020038503'],
        ] as [$kode, $nama, $sks, $semester, $nidn]) {
            if ($courses->where('kode', $kode)->first() === null) {
                $courses->insert([
                    'kode' => $kode, 'nama' => $nama, 'sks' => $sks,
                    'semester' => $semester, 'dosen_id' => $lecturerIds[$nidn],
                ]);
            }
        }

        $this->db->transComplete();
    }
}
