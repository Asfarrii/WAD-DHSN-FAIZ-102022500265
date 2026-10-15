<?php
include 'connect.php';[cite: 36]

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;[cite: 36]
$query = "SELECT * FROM drivers WHERE id = $id";[cite: 36]
$result = mysqli_query($conn, $query);[cite: 36]
$driver = mysqli_fetch_assoc($result);[cite: 36]

if (!$driver) {
    echo "Data driver tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Driver</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f9f9f9; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border: 1px solid #ddd; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], select { width: 100%; padding: 8px; box-sizing: border-box; }
        button { background-color: #2c3e50; color: white; padding: 10px 15px; border: none; cursor: pointer; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Data Driver</h2>
    <form action="update.php" method="POST">[cite: 37]
        <input type="hidden" name="id" value="<?= $driver['id'] ?>">[cite: 37]

        <div class="form-group">
            <label for="nama_driver">Nama Lengkap Driver:</label>
            <input type="text" id="nama_driver" name="nama_driver" value="<?= htmlspecialchars($driver['nama_driver']) ?>" required>[cite: 35]
        </div>

        <div class="form-group">
            <label for="nomor_sim">Nomor SIM Aktif:</label>
            <input type="text" id="nomor_sim" name="nomor_sim" value="<?= htmlspecialchars($driver['nomor_sim']) ?>" required>
        </div>

        <div class="form-group">
            <label for="kontak">Nomor HP / Kontak:</label>
            <input type="text" id="kontak" name="kontak" value="<?= htmlspecialchars($driver['kontak']) ?>" required>[cite: 35]
        </div>

        <div class="form-group">
            <label for="status_keaktifan">Status Keaktifan:</label>
            <select id="status_keaktifan" name="status_keaktifan" required>
                <option value="Aktif" <?= $driver['status_keaktifan'] == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="Tidak Aktif" <?= $driver['status_keaktifan'] == 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
            </select>
        </div>

        <button type="submit" name="update">Simpan Perubahan</button>
        <a href="list_driver.php">Batal</a>
    </form>
</div>

</body>
</html>