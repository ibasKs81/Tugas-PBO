<?php
// File: Queue.php

require_once 'interface.php'; // Pastikan nama file ini benar

// Queue (Antrian) bersifat FIFO - First-In, First-Out
class Queue implements QueueInterface {
    
    // Properti untuk menyimpan data
    private array $data = [];
    
    // (Opsional) Constructor untuk filter
    public function __construct(array $elements = []) {
        $this->data = $elements;
    }

    // --- Implementasi Metode dari QueueInterface ---

    /**
     * Menambah item ke BELAKANG antrian (alias untuk add)
     */
    public function enqueue($item): bool {
        // Panggil add() untuk konsistensi
        return $this->add($item);
    }

    /**
     * Mengambil dan menghapus item dari DEPAN antrian (FIFO)
     */
    public function dequeue(): mixed {
        if ($this->isEmpty()) {
            return null; // Antrian kosong
        }
        // array_shift() mengambil elemen pertama dari array
        return array_shift($this->data);
    }

    /**
     * Melihat item di DEPAN antrian tanpa menghapusnya
     */
    public function peek(): mixed {
        if ($this->isEmpty()) {
            return null; // Antrian kosong
        }
        // Mengembalikan elemen di index 0
        return $this->data[0];
    }

    // --- Implementasi Metode dari CollectionInterface (WAJIB ADA) ---

    /**
     * Menambah item ke BELAKANG antrian
     */
    public function add($item): bool {
        $this->data[] = $item; // Menambah ke akhir array
        return true;
    }

    /**
     * Menghapus item SPESIFIK dari antrian (perilaku Collection)
     */
    public function remove($item): bool {
        $key = array_search($item, $this->data, true);
        if ($key === false) {
            return false; // Item tidak ditemukan
        }
        
        unset($this->data[$key]);
        // Perbaiki index array
        $this->data = array_values($this->data);
        return true;
    }

    public function contains($item): bool {
        return in_array($item, $this->data, true);
    }

    public function size(): int {
        return count($this->data);
    }

    public function isEmpty(): bool {
        return empty($this->data);
    }

    public function toArray(): array {
        return $this->data;
    }

    public function filter(Closure $callback): CollectionInterface {
        $filteredArray = array_filter($this->data, $callback);
        // Kembalikan sebagai Queue baru
        return new Queue(array_values($filteredArray));
    }
}
