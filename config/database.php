<?php
$host = 'localhost';
$dbname = 'sltdigitalweb_mushroom';
$username = 'sltdigitalweb_mushroom';
$password = 'xO;Sw}qzq$!S'; // must match the one you set in cPanel

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
  //  echo "✅ Database connected successfully!";
} catch (PDOException $e) {
    die("❌ Connection failed: " . $e->getMessage());
}
?>
