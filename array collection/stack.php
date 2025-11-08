<?php
require_once 'interface.php';
class Stack implements CollectionInterface {
    private $data = [];

    public function push($item): bool {
        return $this->add($item);
    }
    public function pop(): mixed {
        if ($this->isEmpty()) {
            return null;
        }
        return array_pop($this->data);
    }
    public function peek(): mixed {
        if ($this->isEmpty()) {
            return null;
        }
        return end($this->data);
    }
    public function add($item): bool {
        // array_push mengembalikan jumlah item baru (int)
        // Kita ubah jadi true untuk memenuhi kontrak bool
        array_push($this->data, $item);
        return true;
    }

    public function remove($item): bool {
        // Ini adalah perilaku 'Collection'
        // Mencari item dan menghapusnya (BUKAN pop)
        $key = array_search($item, $this->data, true);

        if ($key === false) {
            return false; // Item tidak ditemukan
        }

        unset($this->data[$key]);
        // Perbaiki index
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
        // Kembalikan sebagai Stack baru
        return new Stack(array_values($filteredArray));
    }
    
    // (Opsional) Constructor untuk filter
    public function __construct(array $elements = []) {
        $this->data = $elements;
    }
}

