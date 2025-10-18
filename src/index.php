<?php
/**
 * PHP MySQL Connection Test
 */

// Database configuration from environment variables
$host = getenv('DB_HOST') ?: 'mysql';
$port = getenv('DB_PORT') ?: '3306';
$database = getenv('DB_DATABASE') ?: 'myapp';
$username = getenv('DB_USERNAME') ?: 'root';
$password = getenv('DB_PASSWORD') ?: 'root_password';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP MySQL Connection Test</title>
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
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 800px;
            width: 100%;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        .info-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
        .info-card h2 {
            color: #667eea;
            font-size: 18px;
            margin-bottom: 15px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #555;
        }
        .value {
            color: #333;
        }
        .success {
            color: #28a745;
            font-weight: bold;
        }
        .error {
            color: #dc3545;
            font-weight: bold;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }
        .status-success {
            background: #d4edda;
            color: #155724;
        }
        .status-error {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 PHP MySQL Connection Test</h1>
        
        <div class="info-card">
            <h2>📋 PHP Information</h2>
            <div class="info-row">
                <span class="label">PHP Version:</span>
                <span class="value"><?php echo PHP_VERSION; ?></span>
            </div>
            <div class="info-row">
                <span class="label">Server Software:</span>
                <span class="value"><?php echo $_SERVER['SERVER_SOFTWARE']; ?></span>
            </div>
            <div class="info-row">
                <span class="label">PDO MySQL:</span>
                <span class="value <?php echo extension_loaded('pdo_mysql') ? 'success' : 'error'; ?>">
                    <?php echo extension_loaded('pdo_mysql') ? '✓ Enabled' : '✗ Disabled'; ?>
                </span>
            </div>
            <div class="info-row">
                <span class="label">MySQLi:</span>
                <span class="value <?php echo extension_loaded('mysqli') ? 'success' : 'error'; ?>">
                    <?php echo extension_loaded('mysqli') ? '✓ Enabled' : '✗ Disabled'; ?>
                </span>
            </div>
        </div>

        <div class="info-card">
            <h2>🔌 Database Connection (PDO)</h2>
            <?php
            try {
                $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];
                
                $pdo = new PDO($dsn, $username, $password, $options);
                
                echo '<div class="info-row">';
                echo '<span class="label">Connection Status:</span>';
                echo '<span class="status-badge status-success">✓ Connected Successfully</span>';
                echo '</div>';
                
                echo '<div class="info-row">';
                echo '<span class="label">Host:</span>';
                echo '<span class="value">' . htmlspecialchars($host) . ':' . htmlspecialchars($port) . '</span>';
                echo '</div>';
                
                echo '<div class="info-row">';
                echo '<span class="label">Database:</span>';
                echo '<span class="value">' . htmlspecialchars($database) . '</span>';
                echo '</div>';
                
                echo '<div class="info-row">';
                echo '<span class="label">Username:</span>';
                echo '<span class="value">' . htmlspecialchars($username) . '</span>';
                echo '</div>';
                
                // Get MySQL version
                $version = $pdo->query('SELECT VERSION()')->fetchColumn();
                echo '<div class="info-row">';
                echo '<span class="label">MySQL Version:</span>';
                echo '<span class="value">' . htmlspecialchars($version) . '</span>';
                echo '</div>';
                
            } catch (PDOException $e) {
                echo '<div class="info-row">';
                echo '<span class="label">Connection Status:</span>';
                echo '<span class="status-badge status-error">✗ Connection Failed</span>';
                echo '</div>';
                echo '<div class="info-row">';
                echo '<span class="label">Error:</span>';
                echo '<span class="error">' . htmlspecialchars($e->getMessage()) . '</span>';
                echo '</div>';
            }
            ?>
        </div>

        <div class="info-card">
            <h2>🔌 Database Connection (MySQLi)</h2>
            <?php
            try {
                $mysqli = new mysqli($host, $username, $password, $database, $port);
                
                if ($mysqli->connect_error) {
                    throw new Exception($mysqli->connect_error);
                }
                
                echo '<div class="info-row">';
                echo '<span class="label">Connection Status:</span>';
                echo '<span class="status-badge status-success">✓ Connected Successfully</span>';
                echo '</div>';
                
                echo '<div class="info-row">';
                echo '<span class="label">Server Info:</span>';
                echo '<span class="value">' . htmlspecialchars($mysqli->server_info) . '</span>';
                echo '</div>';
                
                echo '<div class="info-row">';
                echo '<span class="label">Protocol Version:</span>';
                echo '<span class="value">' . $mysqli->protocol_version . '</span>';
                echo '</div>';
                
                $mysqli->close();
                
            } catch (Exception $e) {
                echo '<div class="info-row">';
                echo '<span class="label">Connection Status:</span>';
                echo '<span class="status-badge status-error">✗ Connection Failed</span>';
                echo '</div>';
                echo '<div class="info-row">';
                echo '<span class="label">Error:</span>';
                echo '<span class="error">' . htmlspecialchars($e->getMessage()) . '</span>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</body>
</html>

