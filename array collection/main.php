<?php
// File: main_collection.php

// Muat kelas dan interface yang kita butuhkan
require_once 'interface.php';
require_once 'arraycollection.php';


// Inisialisasi keranjang
$keranjang = new MyArrayCollection();

// 1. Menambah item (Jauh lebih rapi!)
$keranjang->add("Mangga");
$keranjang->add("Jeruk");
$keranjang->add("Roti");
$keranjang->add("Susu");

echo "Isi keranjang setelah ditambah:\n";
print_r($keranjang->toArray());

// 2. Mengecek apakah item ada (Jauh lebih mudah dibaca!)
$itemDicari = "Roti";
$adaRoti = $keranjang->contains($itemDicari);
echo "\nApakah ada '$itemDicari' di keranjang? " . ($adaRoti ? "Ya" : "Tidak") . "\n";

// 3. Menghapus item
$itemDihapus = "Jeruk";
$keranjang->remove($itemDihapus);

// 4. Index dijamin SELALU rapi
// Kita tidak perlu pusing memikirkan array_values()
echo "\nIsi keranjang setelah 'Jeruk' dihapus (Index otomatis rapi):\n";
print_r($keranjang->toArray());

// 5. Menghitung jumlah item
echo "\nJumlah item sekarang: " . $keranjang->size() . "\n";

// 6. Memfilter (Jauh lebih elegan!)
$hasilFilter = $keranjang->filter(function ($item) {
    // Hanya item yang lebih dari 4 huruf
    return strlen($item) > 4;
});

echo "\nItem yang lebih dari 3 huruf:\n";
print_r($hasilFilter->toArray());
echo "--- Array  selesai ---\n\n";

require_once 'hashmap.php';

echo "--- HashMap ---\n\n";

// 1. Buat objek HashMap baru
$daftarNilai = new HashMap();

// 2. Gunakan put() untuk menambah data (key-value)
$daftarNilai->put('Budi', 85);
$daftarNilai->put('Ani', 90);
$daftarNilai->put('Rudi', 78);

echo "Ukuran map: " . $daftarNilai->size() . "\n"; // Output: 3

// 3. Gunakan get() untuk mengambil data
$nilaiAni = $daftarNilai->get('Ani');
echo "Nilai Ani: " . $nilaiAni . "\n"; // Output: 90

// 4. Gunakan containsKey() untuk mengecek
if ($daftarNilai->containsKey('Sita')) {
    echo "Nilai Sita ada.\n";
} else {
    echo "Nilai Sita tidak ditemukan.\n"; // Output ini
}

// 5. Gunakan removeKey() untuk menghapus
$daftarNilai->removeKey('Rudi');
echo "Ukuran map setelah Rudi dihapus: " . $daftarNilai->size() . "\n"; // Output: 2

// 6. Tampilkan semua keys dan values
echo "\nDaftar Siswa (Keys):\n";
print_r($daftarNilai->keys());

echo "\nDaftar Nilai (Values):\n";
print_r($daftarNilai->values());

echo "\n--- Cetak Laporan Nilai (via foreach) ---\n";
foreach ($daftarNilai as $nama => $nilai) {
    echo "Nama: $nama, Nilai: $nilai\n";
}
echo "--- HashMap selesai ---\n\n";

require_once 'stack.php';

echo "--- Stack ---\n\n";
$a=new Stack();
$a->add("ikan");
$a->add("sayur");
$a->push("nasi");
print_r($a->toArray());
echo "MBG hari ini: " . $a->size() ." item". "\n";
$itemTeratas = $a->peek();
echo "Item paling atas adalah: $itemTeratas\n"; 
$itemDiambil = $a->pop();
echo "Item yang diambil (pop): $itemDiambil\n"; 
print_r($a->toArray());"\n";
echo "--- stack selesai ---\n\n";

require_once 'queue.php';
$b=new queue;
$b->add ("Costumer1");
$b->add ("Costumer2");
$b->add ("Costumer3");
print_r($b->toArray());
echo "antrian kasir 1: " . $b->size() . "\n";

?>