<?php
// File: MyArrayCollection.php

// Kita butuh ini agar bisa menggunakan "Closure" di interface
require_once 'interface.php';

class MyArrayCollection implements CollectionInterface {
    
    // Properti private untuk "membungkus" array-nya
    // Ini disebut Enkapsulasi
    private array $elements = [];

    // Constructor untuk membuat koleksi dengan data awal
    public function __construct(array $initialElements = []) {
        $this->elements = $initialElements;
    }

    // --- Implementasi Metode Interface ---

    public function add($item): bool {
        $this->elements[] = $item;
        return true;
    }

    public function remove($item): bool {
        $key = array_search($item, $this->elements, true);

        if ($key === false) {
            return false; // Item tidak ditemukan
        }

        unset($this->elements[$key]);
        
        $this->elements = array_values($this->elements);
        return true;
    }

    public function contains($item): bool {
        // Jauh lebih mudah dibaca!
        return in_array($item, $this->elements, true);
    }

    public function size(): int {
        return count($this->elements);
    }

    public function isEmpty(): bool {
        return empty($this->elements);
    }

    public function toArray(): array {
        return $this->elements;
    }
    
    // --- Metode Canggih (Bonus) ---
    
    public function filter(Closure $callback): CollectionInterface {
        // Gunakan fungsi array_filter bawaan PHP
        $filteredArray = array_filter($this->elements, $callback);
        
        // Kembalikan sebagai KOLEKSI BARU, bukan array
        // Ini memungkinkan "method chaining"
        return new MyArrayCollection($filteredArray);
    }
}