<?php
declare(strict_types=1);

// LAB 4 — Static, const, fitur PHP 8

class Mahasiswa
{
    public const BATAS_SKS = 24;

    private static int $jumlah = 0;

    public function __construct(
        public readonly string $nim,
        public string $nama
    ) {
        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }
}

class Produk
{
    public function __construct(
        public string $nama,
        public int $harga,
        public int $stok
    ) {
    }

    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }
}

enum Semester: string
{
    case Ganjil = 'ganjil';
    case Genap = 'genap';

    public function label(): string
    {
        return match ($this) {
            self::Ganjil => 'Semester Ganjil',
            self::Genap => 'Semester Genap',
        };
    }
}

enum Predikat
{
    case Cumlaude;
    case SangatMemuaskan;
    case Memuaskan;

    public function label(): string
    {
        return match ($this) {
            self::Cumlaude => 'Cumlaude',
            self::SangatMemuaskan => 'Sangat Memuaskan',
            self::Memuaskan => 'Memuaskan',
        };
    }
}

// Membuat object Mahasiswa
$mahasiswa1 = new Mahasiswa('230101001', 'Andi');
$mahasiswa2 = new Mahasiswa('230101002', 'Siti');
$mahasiswa3 = new Mahasiswa('230101003', 'Budi');

// 1. Menguji konstanta
echo "BATAS SKS: " . Mahasiswa::BATAS_SKS . "\n";

// 2. Menguji readonly
echo "NIM: " . $mahasiswa1->nim . "\n";

// 3. Menguji jumlah object
echo "Jumlah Mahasiswa: " . Mahasiswa::getJumlah() . "\n";

// 4. Menguji enum Semester
$semester = Semester::from('ganjil');
echo "Semester: " . $semester->label() . " (" . $semester->value . ")\n";

// 5. Menguji enum Predikat
$predikat = Predikat::Cumlaude;
echo "Predikat: " . $predikat->label() . "\n";

// Menguji perubahan readonly (diharapkan melempar Error)
try {
    $mahasiswa1->nim = '230101099';
} catch (Error $e) {
    echo "Error: NIM tidak dapat diubah karena readonly. (" . $e->getMessage() . ")\n";
}

// Menguji Produk
$produk = new Produk('Laptop', 7500000, 5);
echo "Total Nilai Produk: Rp" . $produk->totalNilai() . "\n";