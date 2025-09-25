<?php
$host = 'localhost';
$dbname = 'db3j2fby5gzjop';
$username = 'uybgebsfyzi4d';
$password = 'urx5brsipml8';
 
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
 
// Start session
session_start();
?>
