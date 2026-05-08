<?php
// ==========================================
// Konfigurasi Database
// ==========================================

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'kasir_mini');
define('DB_PORT', 3306);

// Application Configuration
define('APP_NAME', 'Kasir Mini');
define('APP_VERSION', '1.0.0');
define('APP_TIMEZONE', 'Asia/Jakarta');

// Set Timezone
date_default_timezone_set(APP_TIMEZONE);

// Create Connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// Check Connection
if ($conn->connect_error) {
    die(json_encode([
        'status' => false,
        'message' => 'Koneksi database gagal: ' . $conn->connect_error
    ]));
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Set timezone for MySQL
$conn->query("SET time_zone = '+07:00'");

/**
 * Function untuk menjalankan query SELECT
 * @param string $query
 * @return mysqli_result|false
 */
function executeQuery($query) {
    global $conn;
    $result = $conn->query($query);
    
    if (!$result && $conn->errno != 0) {
        error_log("Database Error: " . $conn->error);
        return false;
    }
    
    return $result;
}

/**
 * Function untuk menjalankan query INSERT/UPDATE/DELETE
 * @param string $query
 * @return bool
 */
function executeStatement($query) {
    global $conn;
    
    if ($conn->query($query) === true) {
        return true;
    } else {
        error_log("Database Error: " . $conn->error);
        return false;
    }
}

/**
 * Function untuk mengamankan input dari SQL Injection
 * @param string $input
 * @return string
 */
function sanitize($input) {
    global $conn;
    return $conn->real_escape_string(htmlspecialchars($input, ENT_QUOTES, 'UTF-8'));
}

/**
 * Function untuk mendapatkan satu baris hasil query
 * @param string $query
 * @return array|null
 */
function fetchOne($query) {
    $result = executeQuery($query);
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

/**
 * Function untuk mendapatkan semua hasil query
 * @param string $query
 * @return array
 */
function fetchAll($query) {
    $result = executeQuery($query);
    $data = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    
    return $data;
}

/**
 * Function untuk mendapatkan ID terakhir yang di-insert
 * @return int
 */
function getLastInsertId() {
    global $conn;
    return $conn->insert_id;
}

/**
 * Function untuk menghitung jumlah baris
 * @param string $query
 * @return int
 */
function countRows($query) {
    $result = executeQuery($query);
    return $result ? $result->num_rows : 0;
}

/**
 * Function untuk mendapatkan pesan error terakhir
 * @return string
 */
function getLastError() {
    global $conn;
    return $conn->error;
}

?>
