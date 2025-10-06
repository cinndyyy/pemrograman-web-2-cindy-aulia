<?php

require_once 'Mahasiswa.php';
require_once 'Dosen.php';
require_once 'Staff.php';

// Membuat objek-objek user
$mahasiswa = new Mahasiswa('Budi');
$dosen = new Dosen('Dr. Siti');
$staff = new Staff('Andi', 'Keuangan');

// Informasi awal
echo "<h3>Info User:</h3>";
echo $mahasiswa->getUsername() . " adalah seorang " . $mahasiswa->getRole() . "<br>";
echo $dosen->getUsername() . " adalah seorang " . $dosen->getRole() . "<br>";
echo $staff->getUsername() . " adalah seorang " . $staff->getRole() . " di departemen " . $staff->getDepartemen() . "<br>";

echo "<hr>";

// Fungsi Polymorphism
function tampilkanInfoUser(User $user)
{
    echo "Polymorphism: " . $user->getUsername() . " memiliki peran sebagai " . $user->getRole() . "<br>";
}

// Array berisi berbagai objek
$daftarUser = [$mahasiswa, $dosen, $staff];

// Loop array dan panggil tampilkanInfoUser()
foreach ($daftarUser as $user) {
    tampilkanInfoUser($user);

    // Jika objek mengimplementasikan Login, panggil login()
    if ($user instanceof Login) {
        $user->login($user->getUsername(), "1234");
    }
}

echo "<hr>";

// Demonstrasi Interface Notifikasi
$dosen->kirimNotifikasi("Jadwal kuliah besok dibatalkan.");

?>
