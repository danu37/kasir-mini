<?php
/**
 * File Koneksi Database Kasir Mini
 * Include file konfigurasi yang sudah diperbarui
 */

require_once __DIR__ . '/config.php';

// Verifikasi koneksi
if (!$conn) {
    die(json_encode([
        'status' => false,
        'message' => 'Koneksi database gagal'
    ]));
}