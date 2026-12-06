<?php

declare(strict_types=1);

require_once __DIR__ . '/Guru.php';
require_once __DIR__ . '/Staf.php';
require_once __DIR__ . '/Honorer.php';
require_once __DIR__ . '/Sekolah.php';

$sekolah = new Sekolah('SDN 2 Ketapang');

$guru = new Guru('Nadya Khairina', 4000000, 24);
$staf = new Staf('Budi Santoso', 3500000, 500000);
$honorer = new Honorer('Rina Wijaya', 25000, 80);

$sekolah->tambahPegawai($guru);
$sekolah->tambahPegawai($staf);
$sekolah->tambahPegawai($honorer);

echo "=== DAFTAR PEGAWAI ({$sekolah->namaSekolah}) ===\n";
foreach ($sekolah->getDaftarPegawai() as $pegawai) {
    echo $pegawai->info() . "\n";
}

echo "\nTotal Gaji Seluruh Pegawai: Rp" . number_format($sekolah->totalGaji(), 0, ',', '.') . "\n";
