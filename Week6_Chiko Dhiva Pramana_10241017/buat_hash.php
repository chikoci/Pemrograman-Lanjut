<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Password yang ingin kita hash
$password_chiko = 'ketrin';
$password_catherine = 'chiko';

// Buat hash
$hash_chiko = password_hash($password_chiko, PASSWORD_DEFAULT);
$hash_catherine = password_hash($password_catherine, PASSWORD_DEFAULT);

echo "<h1>Hash Password Baru</h1>";
echo "<p>Salin hash ini untuk Chiko (NIM 10241017):</p>";
echo "<code>" . $hash_chiko . "</code>";

echo "<hr>";

echo "<p>Salin hash ini untuk Catherine (NIM 16241014):</p>";
echo "<code>" . $hash_catherine . "</code>";

echo "<hr>";
echo "Panjang hash Chiko: " . strlen($hash_chiko);
?>