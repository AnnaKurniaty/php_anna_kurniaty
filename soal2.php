<?php
// KONFIGURASI DATABASE
$host = "localhost";
$user = "root";
$pass = "1234";
$db   = "testdb";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Search
$keyword = "";
$search_result = [];

if (isset($_GET['cari'])) {
    $keyword = $_GET['cari'];

    $sql = "
        SELECT p.nama, p.alamat, h.hobi 
        FROM hobi h
        JOIN person p ON p.id = h.person_id
        WHERE h.hobi LIKE '%$keyword%'
    ";
    $search_result = mysqli_query($conn, $sql);
}

// Report
$query = "
    SELECT h.hobi, COUNT(DISTINCT h.person_id) AS jumlah_person
    FROM hobi h
    GROUP BY h.hobi
    ORDER BY jumlah_person DESC
";

$laporan = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Hobi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
            padding: 30px;
        }
        .card {
            border-radius: 12px;
        }
        .table > :not(caption) > * > * {
            padding: 12px;
        }
        .header-title {
            font-weight: 700;
            font-size: 26px;
            color: #2b3a55;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- Report -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <h2 class="header-title mb-3">📊 Laporan Jumlah Person per Hobi</h2>

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Hobi</th>
                        <th>Jumlah Person</th>
                    </tr>
                </thead>

                <tbody>
                <?php while ($row = mysqli_fetch_assoc($laporan)) { ?>
                    <tr>
                        <td><?= $row['hobi'] ?></td>
                        <td><span class="badge bg-primary p-2"><?= $row['jumlah_person'] ?></span></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Search -->
    <div class="card shadow">
        <div class="card-body">
            <h2 class="header-title mb-3">🔍 Cari Person Berdasarkan Hobi</h2>

            <form method="get" class="row g-3">
                <div class="col-md-6">
                    <input type="text" name="cari" class="form-control form-control-lg" placeholder="Masukkan nama hobi..."
                           value="<?= $keyword ?>">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-lg btn-primary w-100">Cari</button>
                </div>
            </form>

            <?php if ($keyword != "") { ?>
                <hr>

                <h4>Hasil Pencarian untuk: <span class="text-primary">"<?= $keyword ?>"</span></h4>

                <table class="table table-bordered table-hover mt-3">
                    <thead class="table-secondary">
                        <tr>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Hobi</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php 
                    if (mysqli_num_rows($search_result) == 0) {
                        echo "<tr><td colspan='3' class='text-center text-danger'>Tidak ada hasil</td></tr>";
                    } else {
                        while ($row = mysqli_fetch_assoc($search_result)) { ?>
                            <tr>
                                <td><?= $row['nama'] ?></td>
                                <td><?= $row['alamat'] ?></td>
                                <td><?= $row['hobi'] ?></td>
                            </tr>
                    <?php } } ?>
                    </tbody>
                </table>
            <?php } ?>

        </div>
    </div>

</div>

</body>
</html>
