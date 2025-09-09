<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>JVAQUATIC</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href=" style.css" rel="stylesheet">
  <script src="asset/js/bootstrap.min.js"></script>
  <script src="jquery.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body data-bs-spy="scroll" data-bs-target="#navbar" data-bs-offset="70">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top" id="navbar">
    <div class="container">
      <a class="navbar-brand" href="#">JVAQUATIC</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
          <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
          <li class="nav-item"><a class="nav-link" href="#kontak">kontak</a></li>
          <li class="nav-item"><a class="nav-link" href="#komentar">Komentar</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="py-5 bg-light" id="home" style="scroll-margin-top: 300px;">
    <section class="vh-100 d-flex align-items-center text-white hero-bg" id="hero" style="background-image: url('asset/xiphophorus.jpg')">
      <div class="container text-center">
        <h1 class="display-4">JV AQUATIC</h1>
        <p class="lead">Live Bearers Indonesia</p>
        <a href="#galeri" class="btn btn-light mt-3">Lihat</a>
      </div>
    </section>

    <!-- Tentang -->
    <section class="py-5 bg-light" id="tentang" style="scroll-margin-top: 300px;">
      <div class="container">
        <h2 class="text-center mb-4">Tentang</h2>
        <p class="text-center">Ikan platy adalah ikan hias air tawar dari genus Xiphophorus, yang mencakup beberapa
          spesies seperti Xiphophorus maculatus (platy selatan) dan Xiphophorus variatus (platy variatus), serta
          hibridanya. Ikan ini berasal dari Amerika Tengah, dikenal karena reproduksi viviparous (melahirkan anak),
          sifatnya yang ramah, dan warna-warnanya yang indah, menjadikannya populer di dunia akuarium. </p>
        <P class="text-center">Ciri-ciri Ikan Platy
          Reproduksi Viviparous
          : Ikan platy melahirkan anak-anaknya secara langsung, bukan bertelur, karena telah mengalami fertilisasi
          internal.
          Jantan dan Betina
          : Jantan memiliki gonopodium (sirip dubur berbentuk tongkat) untuk reproduksi, sedangkan betina memiliki sirip
          dubur berbentuk kipas.
          Ukuran
          : Umumnya berukuran kecil, dengan panjang maksimal sekitar 6-7 cm tergantung spesiesnya.
          Warna
          : Banyak variasi warna yang indah seperti merah, oranye, kuning, atau kombinasi warna, yang merupakan hasil
          pembiakan silang. </p>
      </div>
    </section>

    <!-- Galeri -->
    <section class="py-5" id="galeri" style="scroll-margin-top: 300px;">
      <div class="container">
        <h2 class="text-center mb-4">Galeri</h2>
        <div class="row" id="gallery-container">
          <!-- Karya akan di-load dari PHP -->
        </div>
      </div>
    </section>
    <div class="container text-center">
      <div class="row">
        <div class="col">
          <div class="container">
            <div class="card" style="width: 18rem;">
              <img src="asset/image5.jpg" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title">Blood Red Caulyflower</h5>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="container">
            <div class="card" style="width: 18rem;">
              <img src="asset/image4.jpg" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title">Yellow Hamburg highfin</h5>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="container">
            <div class="card" style="width: 18rem;">
              <img src="asset/IMAGE6.jpg" class="card-img-top" alt="...">
              <div class="card-body">
                <h5 class="card-title">kohaku double Swordtail highfin </h5>
              </div>
            </div>
          </div>
        </div>

        <!-- Artikel -->
        <section class="py-5 bg-light" id="kontak" style="scroll-margin-top: 300px;">
          <div class="container">
            <h2 class="text-center mb-4">👇Order Here👇</h2>
            <p class="mb-1">📞 WhatsApp: <a href="https://wa.me/6282314056422"
                class="text-decoration-none">082314056422</a></p>
            <p class="mb-1">📧 emai: ferdynurihsan@gmail.com</p>

            <div class="row" id="article-container">
              <!-- Artikel akan di-load dari PHP -->
            </div>
          </div>
        </section>

        <!-- Grafik Penjualan -->
        <section class="py-5 bg-light" id="grafik" style="scroll-margin-top: 300px;">
          <div class="container">
            <h2 class="text-center mb-4">Grafik Penjualan</h2>
            <canvas id="salesChart" width="400" height="200"></canvas>
          </div>
        </section>

        <script>
  fetch('data_penjualan.php')
    .then(response => response.json())
    .then(data => {
      const labels = data.map(item => item.bulan);
      const values = data.map(item => item.jumlah);

      const ctx = document.getElementById('salesChart');
      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: labels,
          datasets: [{
            label: 'Penjualan (ekor ikan)',
            data: values,
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: {
              display: true
            }
          },
          scales: {
            y: {
              beginAtZero: true
            }
          }
        }
      });
    });
</script>



        <!-- Rating -->
        <div class="container">
          <h2 class="text-center mb-4">Beri Rating</h2>
          <form action="" method="POST">
            <div class="mb-3">
              <label for="rating" class="form-label">Pilih Rating</label>
              <select class="form-select" id="rating" name="rating" required>
                <option value="5">⭐⭐⭐⭐⭐ - Sangat Puas</option>
                <option value="4">⭐⭐⭐⭐ - Puas</option>
                <option value="3">⭐⭐⭐ - Cukup</option>
                <option value="2">⭐⭐ - Kurang</option>
                <option value="1">⭐ - Sangat Buruk</option>
              </select>
            </div>
            <button type="submit" name="submit_rating" class="btn btn-success">Kirim Rating</button>
          </form>

          <?php
  include 'db.php';

  // Simpan rating
  if (isset($_POST['submit_rating'])) {
      $rating = intval($_POST['rating']); // pastikan integer
      $sql = "INSERT INTO rating (rating) VALUES ('$rating')";
      if ($conn->query($sql) === TRUE) {
          echo "<div class='alert alert-success mt-3'>Rating berhasil disimpan!</div>";
      } else {
          echo "<div class='alert alert-danger mt-3'>Error: " . $conn->error . "</div>";
      }
  }

  // Hitung rata-rata rating
  $avgResult = $conn->query("SELECT AVG(rating) as avg_rating FROM rating");
  $avgRow = $avgResult->fetch_assoc();
  $avg = round($avgRow['avg_rating'], 1);
  echo "<h5 class='mt-4'>⭐ Rata-rata Rating: $avg / 5</h5>";

  // Ambil 3 rating terbaru
  $result = $conn->query("SELECT rating, created_at FROM rating ORDER BY created_at DESC LIMIT 3");

  echo "<div class='mt-3'>";
  if ($result->num_rows > 0) {
      echo "<h6>3 Rating Terbaru</h6>";
      while ($row = $result->fetch_assoc()) {
          $bintang = str_repeat("⭐", $row['rating']); // tampilkan bintang
          echo "<div class='card mb-2'>";
          echo "<div class='card-body'>";
          echo "<p class='card-text'>" . $bintang . "</p>";
          echo "<small class='text-muted'>" . $row['created_at'] . "</small>";
          echo "</div></div>";
      }
  } else {
      echo "<p>Belum ada rating.</p>";
  }
  echo "</div>";

  $conn->close();
  ?>
        </div>


        <!-- Komentar -->
        <section class="py-5" id="komentar" style="scroll-margin-top: 300px;">
          <div class="container">
            <h2 class="text-center mb-4">Komentar</h2>

            <!-- Form Komentar -->
            <form action="" method="POST">
              <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" class="form-control" id="name" name="name" required />
              </div>
              <div class="mb-3">
                <label for="message" class="form-label">Beri Komentar</label>
                <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
              </div>
              <button type="submit" class="btn btn-primary">Kirim</button>
            </form>
            <?php
include 'db.php'; // koneksi ke database

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil input
    $nama = trim($_POST['name'] ?? '');
    $pesan = trim($_POST['message'] ?? '');

    // Validasi agar tidak bisa kosong
    if (!empty($nama) && !empty($pesan)) {
        // Cegah SQL Injection
        $nama = $conn->real_escape_string($nama);
        $pesan = $conn->real_escape_string($pesan);

        $sql = "INSERT INTO komentar (nama, pesan) VALUES ('$nama', '$pesan')";
        if ($conn->query($sql) === TRUE) {
            echo "<div class='alert alert-success mt-3'>Komentar berhasil disimpan!</div>";
        } else {
            echo "<div class='alert alert-danger mt-3'>Error: " . $conn->error . "</div>";
        }
    } else {
        echo "<div class='alert alert-warning mt-3'>Nama dan komentar tidak boleh kosong!</div>";
    }
}

// Tampilkan hanya 3 komentar terbaru
$result = $conn->query("SELECT nama, pesan, created_at 
                        FROM komentar 
                        ORDER BY created_at DESC 
                        LIMIT 3");

echo "<div class='mt-4'>";
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='card mb-2'>";
        echo "<div class='card-body'>";
        echo "<h6 class='card-title'>" . htmlspecialchars($row['nama']) . "</h6>";
        echo "<p class='card-text'>" . nl2br(htmlspecialchars($row['pesan'])) . "</p>";
        echo "<small class='text-muted'>" . $row['created_at'] . "</small>";
        echo "</div></div>";
    }
} else {
    echo "<p>Belum ada komentar.</p>";
}
echo "</div>";

$conn->close();
  
?>
          </div>
        </section>

</body>

</html>