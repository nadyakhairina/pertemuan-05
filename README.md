## Pertemuan 5: Inheritance dan Method Overriding

### Identitas Mahasiswa
- **Nama:** Nadya Khairina
- **NIM:** 24.24.032832
- **Program Studi:** Pendidikan Teknologi Informasi
- **Fakultas:** Fakultas Bahasa Ilmu Pengetahuan dan Teknologi
- **Universitas:** Universitas Muhammadiyah Palangkaraya

### Struktur Folder
```text
pertemuan-05/
├── Pegawai.php
├── Guru.php
├── Staf.php
├── Honorer.php
├── Sekolah.php
└── index.php
```

### Diagram Hierarki dan Komposisi
```text
                  +--------------------------------------+
                  |               Pegawai                |
                  +--------------------------------------+
                  | + string $nama                       |
                  | + float $gajiPokok                   |
                  +--------------------------------------+
                  | + hitungGaji(): float                |
                  | + final info(): string               |
                  +--------------------------------------+
                         /            |            \
                        /             |             \
                       v              v              v
       +-----------------------+ +---------------+ +-----------------------+
       |         Guru          | |     Staf      | |        Honorer        |
       +-----------------------+ +---------------+ +-----------------------+
       | + int $jamMengajar    \vert{} \vert{} + float       \vert{} \vert{} + float$gajiPerJam   |
       +-----------------------+ |   $tunjangan  \vert{} \vert{} + int$jamKerja       |
       | + hitungGaji(): float | +---------------+ +-----------------------+
       +-----------------------+ | + hitungGaji  | | + hitungGaji(): float |
                                 |   (): float   | +-----------------------+
                                 +---------------+

          +-------------------------------------------------------+
          |                        Sekolah                        |
          +-------------------------------------------------------+
          | - Pegawai[] $daftarPegawai                            |
          | + string $namaSekolah                                 |
          +-------------------------------------------------------+
          | + tambahPegawai(Pegawai $p): void                     |
          | + getDaftarPegawai(): array                           |
          | + totalGaji(): float                                  |
          +-------------------------------------------------------+
                                   ◇
                                   | (Komposisi: memiliki daftar Pegawai)
                                   v
                                Pegawai
```

### Ringkasan Implementasi
- **`Pegawai.php`**: Kelas induk dengan properti `$nama` dan `$gajiPokok`, method `hitungGaji(): float`, serta method `final public function info(): string` yang tidak dapat di-*override* oleh kelas turunan[span_1](start_span)[span_1](end_span).
- **`Guru.php`**: Meng-*override* `hitungGaji()` menggunakan `parent::hitungGaji() + ($this->jamMengajar * 50000)`[span_2](start_span)[span_2](end_span).
- **`Staf.php`**: Meng-*override* `hitungGaji()` menggunakan `parent::hitungGaji() + $this->tunjangan`[span_3](start_span)[span_3](end_span).
- **`Honorer.php`**: Meng-*override* `hitungGaji()` untuk menghitung gaji berdasarkan `$gajiPerJam * $jamKerja`[span_4](start_span)[span_4](end_span).
- **`Sekolah.php`**: Menerapkan komposisi dengan menampung objek `Pegawai` dan menghitung `totalGaji()` seluruh pegawai[span_5](start_span)[span_5](end_span).
- **`index.php`**: Menjalankan contoh instansiasi `Guru`, `Staf`, `Honorer`, dan perhitungan total gaji pada `Sekolah`[span_6](start_span)[span_6](end_span).

### Cara Menjalankan
Jalankan dari folder `pertemuan-05`:
```bash
php index.php
```
atau langsung dari akar repositori:
```bash
php pertemuan-05/index.php
```
