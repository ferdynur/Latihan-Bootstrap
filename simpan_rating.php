<?php
include 'db.php'; // koneksi

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rating = $_POST['rating'];

    $sql = "INSERT INTO rating (rating) VALUES ('$rating')";
    if ($conn->query($sql) === TRUE) {
        echo "Rating berhasil disimpan!";
        echo "<br><a href='index.php'>Kembali</a>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>
