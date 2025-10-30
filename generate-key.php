<?php
/**
 * Laravel APP_KEY Generator untuk cPanel
 *
 * File ini digunakan untuk generate APP_KEY jika tidak ada akses SSH
 * Upload file ini ke hosting dan jalankan melalui browser
 * Setelah mendapat key, hapus file ini untuk keamanan
 *
 * CARA PENGGUNAAN:
 * 1. Upload file ini ke public_html
 * 2. Akses: https://yourdomain.com/generate-key.php
 * 3. Copy APP_KEY yang dihasilkan
 * 4. Paste ke file .env
 * 5. HAPUS file ini setelah selesai
 */

// Security check - hanya bisa diakses jika belum ada .env atau APP_KEY kosong
$envPath = __DIR__ . '/../laravel_app/.env';
$envExists = file_exists($envPath);
$hasAppKey = false;

if ($envExists) {
    $envContent = file_get_contents($envPath);
    $hasAppKey = preg_match('/APP_KEY=base64:[A-Za-z0-9+\/]+=*/', $envContent);
}

// Jika sudah ada APP_KEY yang valid, tampilkan peringatan
if ($hasAppKey) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>APP_KEY Already Set</title>
        <style>
            body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
            .warning { background: #fff3cd; border: 1px solid #ffeaa7; color: #856404; padding: 20px; border-radius: 5px; }
        </style>
    </head>
    <body>
        <div class="warning">
            <h2>⚠️ APP_KEY Sudah Ada</h2>
            <p>File .env sudah memiliki APP_KEY yang valid.</p>
            <p><strong>HAPUS file generate-key.php ini untuk keamanan!</strong></p>
            <p>Jika ingin generate key baru, hapus APP_KEY di .env terlebih dahulu.</p>
        </div>
    </body>
    </html>
    <?php
    exit;
}

function generateRandomKey($length = 32) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    
    return $randomString;
}

$key = base64_encode(generateRandomKey(32));

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel APP_KEY Generator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .key-box {
            background: #f8f9fa;
            border: 2px solid #007bff;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
            font-family: monospace;
            font-size: 14px;
            word-break: break-all;
        }
        .warning {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .btn {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background: #0056b3;
        }
        .steps {
            background: #e9ecef;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .steps ol {
            margin: 0;
            padding-left: 20px;
        }
        .steps li {
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔑 Laravel APP_KEY Generator</h1>
        
        <div class="success">
            <strong>✅ APP_KEY berhasil di-generate!</strong>
        </div>
        
        <h3>Generated APP_KEY:</h3>
        <div class="key-box">
            APP_KEY=base64:<?php echo $key; ?>
        </div>
        
        <div class="steps">
            <h3>📋 Langkah Selanjutnya:</h3>
            <ol>
                <li>Copy APP_KEY di atas</li>
                <li>Buka file <code>.env</code> di folder Laravel</li>
                <li>Ganti baris <code>APP_KEY=</code> dengan key yang baru</li>
                <li>Simpan file <code>.env</code></li>
                <li><strong>Hapus file ini (generate-key.php) untuk keamanan</strong></li>
            </ol>
        </div>
        
        <div class="warning">
            <strong>⚠️ PENTING:</strong><br>
            - Simpan APP_KEY ini dengan aman<br>
            - Jangan share APP_KEY ke orang lain<br>
            - Hapus file ini setelah selesai menggunakan<br>
            - APP_KEY digunakan untuk enkripsi data aplikasi
        </div>
        
        <h3>📝 Contoh File .env:</h3>
        <div class="key-box">
APP_NAME="Peminjaman Test Drive"<br>
APP_ENV=production<br>
APP_KEY=base64:<?php echo $key; ?><br>
APP_DEBUG=false<br>
APP_URL=https://yourdomain.com<br>
<br>
DB_CONNECTION=mysql<br>
DB_HOST=localhost<br>
DB_PORT=3306<br>
DB_DATABASE=your_database_name<br>
DB_USERNAME=your_database_username<br>
DB_PASSWORD=your_database_password
        </div>
        
        <div class="success">
            <strong>🎉 Setelah setup selesai, aplikasi siap digunakan!</strong><br>
            Login dengan: <strong>admin@company.com</strong> / <strong>password</strong>
        </div>
        
        <a href="#" onclick="location.reload()" class="btn">🔄 Generate Key Baru</a>
        
        <div style="margin-top: 30px; text-align: center; color: #6c757d; font-size: 12px;">
            Laravel APP_KEY Generator v1.0 | Peminjaman Test Drive System
        </div>
    </div>
</body>
</html>
