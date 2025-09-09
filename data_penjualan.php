<?php
include 'db.php';

$sql = "SELECT bulan, jumlah FROM penjualan ORDER BY FIELD(bulan, 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun')";
$result = mysqli_query($conn, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>
