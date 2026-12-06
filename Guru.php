<?php

declare(strict_types=1);

require_once __DIR__ . '/Pegawai.php';

class Guru extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPokok,
        public int $jamMengajar
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() + ($this->jamMengajar * 50000);
    }
}

// Contoh error jika mencoba override method final info() pada Pegawai:
// class GuruError extends Pegawai
// {
//     public function info(): string
//     {
//         return 'Override info';
//     }
// }
// Fatal error: Cannot override final method Pegawai::info()
