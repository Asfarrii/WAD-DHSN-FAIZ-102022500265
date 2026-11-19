<?php
include 'connect.php';

// Menangkap kata kunci pencarian
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Query mengambil data driver
$query = "SELECT * FROM drivers WHERE nama_driver LIKE '%$search%' OR nomor_sim LIKE '%$search%'";
$result = mysqli_query($conn, $query);

$drivers = [];
while ($row = mysqli_fetch_assoc($result)) {
    $drivers[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Modul Driver - Rental Mobil</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f9f9f9; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border: 1px solid #ddd; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], select { width: 100%; padding: 8px; box-sizing: border-box; }
        button { background-color: #2c3e50; color: white; padding: 10px 15px; border: none; cursor: pointer; }
        button:hover { background-color: #1a252f; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 10px; text-align: left; }
        th { background-color: #2c3e50; color: white; }
    </style>
</head>
<body>

<div class="container">
    <h1>Modul Driver / Pengemudi</h1>
    <p>Pengelolaan profil driver profesional, nomor SIM, status, dan kontak.</p>

    <hr>

    <!-- Form Tambah Driver -->
    <h2>Tambah Driver Baru</h2>
    <form action="create.php" method="POST">
        <div class="form-group">
            <label for="nama_driver">Nama Lengkap Driver:</label>
            <input type="text" id="nama_driver" name="nama_driver" required>
        </div>
        <div class="form-group">
            <label for="nomor_sim">Nomor SIM Aktif:</label>
            <input type="text" id="nomor_sim" name="nomor_sim" required>
        </div>
        <div class="form-group">
            <label for="kontak">Nomor HP / Kontak:</label>
            <input type="text" id="kontak" name="kontak" required>
        </div>
        <div class="form-group">
            <label for="status_keaktifan">Status Keaktifan:</label>
            <select id="status_keaktifan" name="status_keaktifan" required>
                <option value="Aktif">Aktif</option>
                <option value="Tidak Aktif">Tidak Aktif</option>
            </select>
        </div>
        <button type="submit" name="create">Simpan Data Driver</button>
    </form>

    <br><hr><br>

    <!-- Form Pencarian -->
    <h2>Daftar Driver Professional</h2>
    <form action="list_driver.php" method="GET">
        <input type="text" name="search" placeholder="Cari nama atau SIM..." value="<?= htmlspecialchars($search) ?>" style="width: 70%; display: inline-block;">
        <button type="submit">Cari</button>
    </form>

    <!-- Tabel Data Driver -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Driver</th>
                <th>Nomor SIM</th>
                <th>Kontak</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($drivers) == 0): ?>
                <tr>
                    <td colspan="6" style="text-align:center;">Tidak ada data driver.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($drivers as $i => $driver): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($driver['nama_driver']) ?></td>
                    <td><?= htmlspecialchars($driver['nomor_sim']) ?></td>
                    <td><?= htmlspecialchars($driver['kontak']) ?></td>
                    <td><?= htmlspecialchars($driver['status_keaktifan']) ?></td>
                    <td>
                        <a href="form_update.php?id=<?= $driver['id'] ?>">Edit</a> | 
                        <a href="delete.php?id=<?= $driver['id'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>