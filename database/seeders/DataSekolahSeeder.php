<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DataSekolahSeeder extends Seeder
{
    public function run()
    {
        // 1. Seed Data Agenda (Contoh)
        DB::table('agendas')->insert([
            ['nama_kegiatan' => 'Rapat Koordinasi Guru TJKT', 'tanggal' => '2026-05-20', 'keterangan' => 'Persiapan ujian praktik kompetensi keahlian.'],
            ['nama_kegiatan' => 'Jumat Bersih Massal', 'tanggal' => '2026-05-22', 'keterangan' => 'Seluruh siswa membawa alat kebersihan masing-masing.']
        ]);

        // 2. Seed Data Jadwal Lab (Sesuai PDF Lu)
        DB::table('jadwal_labs')->insert([
            // Hari Selasa
            ['hari' => 'Selasa', 'nama_lab' => 'LAB 1', 'mapel_kelas' => 'Kamjar XI TJKT1 & ASJ XI TJKT 1', 'jam' => '07.40-13.10'],
            ['hari' => 'Selasa', 'nama_lab' => 'LAB 1', 'mapel_kelas' => 'DDK X TJKT 1', 'jam' => '07.00-15.50'],
            ['hari' => 'Selasa', 'nama_lab' => 'LAB 2', 'mapel_kelas' => 'PPJ XI TJKT 2 & PKPJ XI TJKT 2', 'jam' => '07.40-13.10'],
            ['hari' => 'Selasa', 'nama_lab' => 'LAB 2', 'mapel_kelas' => 'DDK X TJKT 2', 'jam' => '07.00-15.50'],
            ['hari' => 'Selasa', 'nama_lab' => 'LAB 3', 'mapel_kelas' => 'PKK XI TJKT 3', 'jam' => '07.00-10.40'],
            ['hari' => 'Selasa', 'nama_lab' => 'LAB 5', 'mapel_kelas' => 'PKK XI TJKT 4', 'jam' => '10.00-13.50'],
            ['hari' => 'Selasa', 'nama_lab' => 'LAB 7', 'mapel_kelas' => 'PPJ XI TJKT 3 & PKPJ XI TJKT 3', 'jam' => '10.00-15.10'],
            ['hari' => 'Selasa', 'nama_lab' => 'LAB 7', 'mapel_kelas' => 'Infor. X KUL 2', 'jam' => '11.20-14.30'],
            ['hari' => 'Selasa', 'nama_lab' => 'LAB 8', 'mapel_kelas' => 'Infor. X TKI 2 & PKPJ XI TJKT 4', 'jam' => '10.00-15.10'],
            
            // Hari Rabu
            ['hari' => 'Rabu', 'nama_lab' => 'LAB 1', 'mapel_kelas' => 'WEB MAPIL, PPJ & PKPJ XI TJKT 1', 'jam' => '07.00-15.10'],
            ['hari' => 'Rabu', 'nama_lab' => 'LAB 2', 'mapel_kelas' => 'MARKET MAPIL, KAMJAR & ASJ XI TJKT 2', 'jam' => '07.00-15.10'],
            ['hari' => 'Rabu', 'nama_lab' => 'LAB 7', 'mapel_kelas' => 'AI MAPIL & TJKN XI TJKT 3', 'jam' => '07.00-13.10'],
            ['hari' => 'Rabu', 'nama_lab' => 'LAB 8', 'mapel_kelas' => 'PC MAPIL & Infor. X TJKT 3', 'jam' => '07.00-14.30'],
        ]);

        // 3. Seed Data Jadwal Jumsih (Sesuai PDF Lu)
        DB::table('jadwal_jumsihs')->insert([
            [
                'tanggal_periode' => '2025-09-05',
                'nama_lab' => 'Lab 1',
                'daftar_nama' => 'ADAM DANU HERMAWAN, ADJENG PURNAMA SUKMA, ADRIAN IKHWAN SUGILAR, ALFINTO RIZKI ARDIYANTO, ALMA HAMIDA GHANIIY, ARIES SANDI IHA, DINARA ALIFAH ISTIQOMAH, WILDAN RAHMAT NURFADILAH'
            ],
            [
                'tanggal_periode' => '2025-09-05',
                'nama_lab' => 'Lab 2',
                'daftar_nama' => 'AGUS SANDI, ALFIANADHIF FIKRI, ALFIRA SAFARINI, ARYA PUTRA PRATAMA, AZRIYA FADHILATURROHMAN, CHEVTHYRHA SYAHARA PURNAMA SARI, DANIYA TSURAYA SALSABILA, DIRLY FAZRUL FALAH, SEFTY RAMANDYA AZZUHRA'
            ],
            [
                'tanggal_periode' => '2025-09-12',
                'nama_lab' => 'Lab 7',
                'daftar_nama' => 'FABIAN RIZKY RIDO NUGROHO, FAUZAAN NASHRULLOH, FAUZIAH NUR ISLAMI, FEBRI NUR SALAM, GIOVAN NAIJFAL MOZAKI, GISEL PERISKA AGUSTINA, HAFIZ JAELANI, HAN HAN KURNIA'
            ],
            [
                'tanggal_periode' => '2025-09-19',
                'nama_lab' => 'Lab 8',
                'daftar_nama' => 'MOCHAMAD NUR RIDHO, MOHAMAD LUTFI ARDI, MUHAMAD FAJRI, MUHAMMAD FAHAD, MUHAMMAD RIO FERDINAND PURNOΜΟ, RADIT MUHAMAD ALIF, RAFLY DERNAWAN, NAUFAL FAHRI WICAKSONO, NAGITA SLAVINA RAHAYU, RANDI RADIA'
            ]
        ]);

        // 4. Seed Data Pengumuman
        DB::table('pengumuman')->insert([
            ['judul' => 'Aturan Peminjaman Alat Lab', 'isi' => 'Diberitahukan kepada seluruh siswa, batas maksimal peminjaman alat adalah 2 barang aktif. Jika terlambat mengembalikan, akun otomatis ditangguhkan.'],
            ['judul' => 'Pelaksanaan Piket Jumsih', 'isi' => 'Siswa yang namanya tertera pada jadwal piket Jumsih diwajibkan hadir pukul 06.45 WIB di lab masing-masing untuk melakukan pembersihan berkala.']
        ]);
    }
}