<?php
// File: interfaces.php

// --- COLLECTION ---
interface CollectionInterface {
    public function add($item): bool;
    public function remove($item): bool;
    public function contains($item): bool;
    public function size(): int;
    public function isEmpty(): bool;
    public function toArray(): array;
    public function filter(Closure $callback): CollectionInterface;
}

// --- LIST (extends Collection) ---
// Perhatikan: Hanya IteratorAggregate!
interface ListInterface extends CollectionInterface, \IteratorAggregate {
    public function get(int $index): mixed; // Tipe kembalian mixed
    public function set(int $index, $item): void; // void jika sukses
    public function indexOf($item): int|false; // PHP-style, kembalikan int atau false
}

// --- MAP ---
interface MapInterface extends \IteratorAggregate { // Map juga sebaiknya bisa di-foreach
    public function put($k, $v): void;
    public function get($k): mixed;
    public function removeKey($k): bool;
    public function containsKey($k): bool;
    public function keys(): array; // Kembali ke 'keys()' agar konsisten
    public function values(): array;
    public function size(): int; // KEMBALIKAN INI
    public function isEmpty(): bool; // KEMBALIKAN INI
}

// --- QUEUE (extends Collection) ---
interface QueueInterface extends CollectionInterface {
    public function enqueue($item): bool; // Kembalikan tipe
    public function dequeue(): mixed; // Kembalikan tipe
    public function peek(): mixed; // Kembalikan tipe
}

interface StackInterface extends CollectionInterface {
    /**
     * Menambah item ke atas tumpukan (alias untuk add).
     */
    public function push($item): bool;

    /**
     * Menghapus dan mengembalikan item teratas dari tumpukan.
     */
    public function pop(): mixed;

    /**
     * Melihat item teratas tanpa menghapusnya.
     */
    public function peek(): mixed;
}
