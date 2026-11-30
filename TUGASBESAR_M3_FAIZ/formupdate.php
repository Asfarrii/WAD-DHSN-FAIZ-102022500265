<?php
include 'connect.php';

if (!isset($_GET['id'])) {
    header("Location: list_driver.php");
    exit;
}

$id = (int) $_GET['id'];
$query = "SELECT * FROM drivers WHERE id = $id";
$result = mysqli_query($conn, $query);
$driver = mysqli_fetch_assoc($result);

if (!$driver) {
    echo "Data driver tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Driver</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f4f6f9;
            color: #333;
            padding: 40px 20px;
        }
        .page-title {
            text-align: center;
            font-size: 24px;
            font-weight: 600;
            color: #212529;
            margin-bottom: 24px;
        }
        .card {
            max-width: 480px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            border: 1px solid #dee2e6;
            overflow: hidden;
        }
        .card-header {
            background-color: #0d6efd;
            padding: 14px 20px;
            color: #ffffff;
            font-weight: 500;
            font-size: 16px;
        }
        .card-body {
            padding: 20px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            color: #495057;
        }
        input[type="text"], select {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 14px;
            color: #212529;
        }
        input[type="text"]:focus, select:focus {
            outline: none;
            border-color: #0d6efd;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        .btn-submit {
            flex: 1;
            background-color: #0d6efd;
            color: #ffffff;
            padding: 10px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
        }
        .btn-submit:hover {
            background-color: #0b5ed7;
        }
        .btn-cancel {
            flex: 1;
            background-color: #6c757d;
            color: #ffffff;
            padding: 10px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            text-align: center;
            text-decoration: none;
        }
        .btn-cancel:hover {
            background-color: #5c636a;
        }
    </style>
</head>
<body>

    <h1 class="page-title">Manajemen Data Driver / Pengemudi</h1>

    <div class="card">
        <div class="card-header">
            Edit Data Driver
        </div>
        <div class="card-body">
            <form action="update.php" method="POST">
                <input type="hidden" name="id" value="<?= $driver['id'] ?>">

                <div class="form-group">
                    <label for="nama_driver">Nama Lengkap Driver</label>
                    <input type="text" id="nama_driver" name="nama_driver" value="<?= htmlspecialchars($driver['nama_driver']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="nomor_sim">Nomor SIM</label>
                    <input type="text" id="nomor_sim" name="nomor_sim" value="<?= htmlspecialchars($driver['nomor_sim']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="kontak">Kontak / No. HP</label>
                    <input type="text" id="kontak" name="kontak" value="<?= htmlspecialchars($driver['kontak']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="status_keaktifan">Status Keaktifan</label>
                    <select id="status_keaktifan" name="status_keaktifan" required>
                        <option value="Aktif" <?= $driver['status_keaktifan'] === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="Tidak Aktif" <?= $driver['status_keaktifan'] === 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                    </select>
                </div>

                <div class="btn-group">
                    <a href="list_driver.php" class="btn-cancel">Batal</a>
                    <button type="submit" name="update" class="btn-submit">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>