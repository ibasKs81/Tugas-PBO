<?php
require_once 'stack.php';

echo "--- Stack ---\n\n";
$a=new Stack ();
$a->add("ikan");
$a->add("sayur");
$a->push("nasi");
print_r($tumpukan->toArray());
echo "MBG hari ini: " . $tumpukan->size() . "\n";
echo "Item paling atas adalah: $itemTeratas\n"; 
echo "Ukuran tumpukan setelah 'peek': " . $tumpukan->size();
$itemDiambil = $tumpukan->pop();
echo "Item yang diambil (pop): $itemDiambil\n"; 
print_r($tumpukan->toArray());"\n";
echo "--- stack selesai ---\n\n";

require_once 'queue.php';
$b=new queue;
$b->add ("Costumer1");
$b->add ("Costumer2");
$b->add ("Costumer3");
print_r($tumpukan->toArray());
echo "antrian kasir 1: " . $tumpukan->size() . "\n";