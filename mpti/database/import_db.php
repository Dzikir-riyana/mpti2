<?php
// Script untuk import database
include 'koneksi.php';

// Baca file SQL
$sql = file_get_contents(__DIR__ . '/db_desa_pripih.sql');

// Split SQL file menjadi perintah-perintah terpisah
$queries = array_filter(array_map('trim', explode(';', $sql)));

$success = 0;
$errors = 0;

foreach ($queries as $query) {
    if (!empty($query)) {
        if (mysqli_query($conn, $query)) {
            $success++;
        } else {
            $errors++;
            echo "Error executing query: " . mysqli_error($conn) . "<br>";
        }
    }
}

echo "<div style='font-family: Arial, sans-serif; padding: 20px;'>";
echo "<h2>Database Import Results</h2>";
echo "<p>Queries executed successfully: <strong>$success</strong></p>";
echo "<p>Errors: <strong>$errors</strong></p>";

if ($errors == 0) {
    echo "<p style='color: green;'><strong>✅ Database imported successfully!</strong></p>";
    echo "<p><a href='index.php'>Go to Website</a> | <a href='login.php'>Go to Admin Login</a></p>";
} else {
    echo "<p style='color: red;'><strong>❌ Some errors occurred during import.</strong></p>";
}

echo "</div>";

// Tutup koneksi
mysqli_close($conn);
?>
