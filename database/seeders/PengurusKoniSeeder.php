<?php

namespace Database\Seeders;

use App\Models\PengurusKoni;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PengurusKoniSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'nama' => 'John Doe',
                'nik' => '1234567890123456',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '2000-01-01',
                'jenis_kelamin' => 'L',
                'pendidikan' => 'S1',
                'alamat' => 'Jl. Jalan',
                'jabatan' => 'Ketua',
                'nomor_hp' => '081234567890',
                'foto' => 'https://via.placeholder.com/150',
                'foto_ktp' => 'https://via.placeholder.com/150',
            ],
            [
                'nama' => 'Jahn Doe',
                'nik' => '1234567890123457',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '2000-01-02',
                'jenis_kelamin' => 'L',
                'pendidikan' => 'S2',
                'alamat' => 'Jl. Jalan2',
                'jabatan' => 'Wakil Ketua',
                'nomor_hp' => '081234567891',
                'foto' => 'https://via.placeholder.com/151',
                'foto_ktp' => 'https://via.placeholder.com/151',
            ]
        ];

        foreach($users as $user) {
            PengurusKoni::create([
                'nama' => $user['nama'],
                'nik' => $user['nik'],
                'tempat_lahir' => $user['tempat_lahir'],
                'tanggal_lahir' => $user['tanggal_lahir'],
                'jenis_kelamin' => $user['jenis_kelamin'],
                'pendidikan' => $user['pendidikan'],
                'alamat' => $user['alamat'],
                'jabatan' => $user['jabatan'],
                'nomor_hp' => $user['nomor_hp'],
                'foto' => $user['foto'],
                'foto_ktp' => $user['foto_ktp'],
            ]);
        }
    }
}
