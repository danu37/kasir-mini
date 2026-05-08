<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Koneksi Database - Kasir Mini</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 100%;
            padding: 40px;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .status-box {
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 16px;
        }
        
        .status-success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        
        .status-error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .info-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        
        .info-table td:first-child {
            font-weight: bold;
            width: 40%;
            background: #f8f9fa;
        }
        
        .table-list {
            margin-top: 20px;
        }
        
        .table-list h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .table-list ul {
            list-style: none;
            padding-left: 0;
        }
        
        .table-list li {
            padding: 8px;
            background: #f8f9fa;
            margin-bottom: 5px;
            border-radius: 4px;
            border-left: 3px solid #667eea;
        }
        
        .icon {
            font-size: 20px;
            margin-right: 5px;
        }
        
        .button-group {
            text-align: center;
            margin-top: 30px;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin: 5px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5568d3;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Test Koneksi Database</h1>
        
        <?php
        require_once __DIR__ . '/config.php';
        
        $conn_status = true;
        $tables = [];
        $db_version = '';
        $db_size = '';
        
        // Check koneksi
        if ($conn->connect_error) {
            $conn_status = false;
            echo '<div class="status-box status-error">';
            echo '<span class="icon">❌</span> <strong>Koneksi Gagal</strong><br>';
            echo 'Error: ' . htmlspecialchars($conn->connect_error);
            echo '</div>';
        } else {
            echo '<div class="status-box status-success">';
            echo '<span class="icon">✅</span> <strong>Koneksi Berhasil!</strong><br>';
            echo 'Database: <strong>' . DB_NAME . '</strong> berhasil terhubung';
            echo '</div>';
            
            // Get MySQL Version
            $version_result = $conn->query("SELECT VERSION() as version");
            if ($version_result) {
                $version_row = $version_result->fetch_assoc();
                $db_version = $version_row['version'];
            }
            
            // Get Database Size
            $size_result = $conn->query("SELECT SUM(data_length + index_length) as size FROM information_schema.TABLES WHERE table_schema = '" . DB_NAME . "'");
            if ($size_result) {
                $size_row = $size_result->fetch_assoc();
                $size_bytes = $size_row['size'] ?? 0;
                $db_size = formatBytes($size_bytes);
            }
            
            // Get Tables
            $tables_result = $conn->query("SHOW TABLES");
            if ($tables_result) {
                while ($table = $tables_result->fetch_row()) {
                    $tables[] = $table[0];
                }
            }
        }
        
        if ($conn_status) {
            echo '<table class="info-table">';
            echo '<tr><td>Host</td><td>' . DB_HOST . '</td></tr>';
            echo '<tr><td>Username</td><td>' . DB_USER . '</td></tr>';
            echo '<tr><td>Database</td><td>' . DB_NAME . '</td></tr>';
            echo '<tr><td>MySQL Version</td><td>' . htmlspecialchars($db_version) . '</td></tr>';
            echo '<tr><td>Database Size</td><td>' . $db_size . '</td></tr>';
            echo '<tr><td>Total Tables</td><td>' . count($tables) . '</td></tr>';
            echo '</table>';
            
            if (!empty($tables)) {
                echo '<div class="table-list">';
                echo '<h3>📊 Daftar Tabel (' . count($tables) . '):</h3>';
                echo '<ul>';
                foreach ($tables as $table) {
                    // Get row count
                    $count_result = $conn->query("SELECT COUNT(*) as cnt FROM `" . $table . "`");
                    $count = 0;
                    if ($count_result) {
                        $count_row = $count_result->fetch_assoc();
                        $count = $count_row['cnt'];
                    }
                    echo '<li><strong>' . htmlspecialchars($table) . '</strong> (' . $count . ' rows)</li>';
                }
                echo '</ul>';
                echo '</div>';
            }
        }
        
        function formatBytes($bytes, $precision = 2) {
            $units = array('B', 'KB', 'MB', 'GB', 'TB');
            $bytes = max($bytes, 0);
            $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
            $pow = min($pow, count($units) - 1);
            $bytes /= (1 << (10 * $pow));
            return round($bytes, $precision) . ' ' . $units[$pow];
        }
        ?>
        
        <div class="button-group">
            <button class="btn btn-primary" onclick="location.reload()">🔄 Refresh</button>
            <a href="login.php" class="btn btn-secondary">🏠 Kembali ke Login</a>
        </div>
    </div>
</body>
</html>
