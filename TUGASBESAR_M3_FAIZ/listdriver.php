<?php
include 'connect.php';

// Menangkap kata kunci pencarian
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Query mengambil data driver
$query = "SELECT * FROM drivers WHERE nama_driver LIKE '%$search%' OR nomor_sim LIKE '%$search%' ORDER BY id DESC";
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Data Driver / Pengemudi</title>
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
            padding: 30px 20px;
        }
        .page-title {
            text-align: center;
            font-size: 26px;
            font-weight: 600;
            color: #212529;
            margin-bottom: 30px;
        }
        .main-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 850px) {
            .main-wrapper {
                grid-template-columns: 1fr;
            }
        }
        /* Card Styling */
        .card {
            background: #ffffff;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            border: 1px solid #dee2e6;
            overflow: hidden;
        }
        .card-header {
            padding: 14px 20px;
            color: #ffffff;
            font-weight: 500;
            font-size: 16px;
        }
        .header-blue {
            background-color: #0d6efd;
        }
        .header-dark {
            background-color: #212529;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .card-body {
            padding: 20px;
        }
        /* Form Styling */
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
            background-color: #fff;
            transition: border-color 0.2s;
        }
        input[type="text"]:focus, select:focus {
            outline: none;
            border-color: #0d6efd;
        }
        .btn-submit {
            width: 100%;
            background-color: #0d6efd;
            color: #ffffff;
            padding: 10px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            margin-top: 6px;
            transition: background-color 0.2s;
        }
        .btn-submit:hover {
            background-color: #0b5ed7;
        }
        /* Search Bar inside Card Header / Body */
        .search-form {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
        }
        .search-form input[type="text"] {
            flex: 1;
        }
        .btn-search {
            background-color: #212529;
            color: #fff;
            border: none;
            padding: 9px 16px;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
        }
        .btn-search:hover {
            background-color: #343a40;
        }
        .btn-reset {
            background-color: #6c757d;
            color: #fff;
            text-decoration: none;
            padding: 9px 14px;
            border-radius: 4px;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
        }
        /* Table Styling */
        .table-responsive {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        thead tr {
            background-color: #e9ecef;
            color: #212529;
        }
        th, td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        th {
            font-weight: 600;
        }
        tbody tr:hover {
            background-color: #f8f9fa;
        }
        /* Badges & Action Buttons */
        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }
        .badge-aktif {
            background-color: #d1e7dd;
            color: #0f5132;
        }
        .badge-nonaktif {
            background-color: #f8d7da;
            color: #842029;
        }
        .btn-action {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            color: #fff;
            margin-right: 4px;
        }
        .btn-edit {
            background-color: #ffc107;
            color: #212529;
        }
        .btn-edit:hover {
            background-color: #e0a800;
        }
        .btn-delete {
            background-color: #dc3545;
        }
        .btn-delete:hover {
            background-color: #bb2d3b;
        }
    </style>
</head>
<body>

    <h1 class="page-title">Manajemen Data Driver / Pengemudi</h1>

    <div class="main-wrapper">
        <!-- Kartu Kiri: Form Tambah Driver -->
        <div class="card">
            <div class="card-header header-blue">
                Tambah Driver
            </div>
            <div class="card-body">
                <form action="create.php" method="POST">
                    <div class="form-group">
                        <label for="nama_driver">Nama Lengkap Driver</label>
                        <input type="text" id="nama_driver" name="nama_driver" placeholder="Masukkan nama driver" required>
                    </div>
                    <div class="form-group">
                        <label for="nomor_sim">Nomor SIM</label>
                        <input type="text" id="nomor_sim" name="nomor_sim" placeholder="Masukkan nomor SIM aktif" required>
                    </div>
                    <div class="form-group">
                        <label for="kontak">Kontak / No. HP</label>
                        <input type="text" id="kontak" name="kontak" placeholder="Contoh: 08123456789" required>
                    </div>
                    <div class="form-group">
                        <label for="status_keaktifan">Status Keaktifan</label>
                        <select id="status_keaktifan" name="status_keaktifan" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Tidak Aktif">Tidak Aktif</option>
                        </select>
                    </div>
                    <button type="submit" name="create" class="btn-submit">Simpan Data</button>
                </form>
            </div>
        </div>

        <!-- Kartu Kanan: Daftar Driver -->
        <div class="card">
            <div class="card-header header-dark">
                <span>Daftar Driver / Pengemudi</span>
            </div>
            <div class="card-body">
                <!-- Form Pencarian -->
                <form action="listdriver.php" method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Cari nama driver atau nomor SIM..." value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" class="btn-search">Cari</button>
                    <?php if ($search !== ''): ?>
                        <a href="listdriver.php" class="btn-reset">Reset</a>
                    <?php endif; ?>
                </form>

                <!-- Tabel Data -->
                <div class="table-responsive">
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
                            <?php if (count($drivers) === 0): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; color: #6c757d; padding: 20px;">
                                        Belum ada data driver yang tersimpan.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($drivers as $i => $driver): ?>
                                    <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td><?= htmlspecialchars($driver['nama_driver']) ?></td>
                                        <td><?= htmlspecialchars($driver['nomor_sim']) ?></td>
                                        <td><?= htmlspecialchars($driver['kontak']) ?></td>
                                        <td>
                                            <?php if ($driver['status_keaktifan'] === 'Aktif'): ?>
                                                <span class="badge badge-aktif">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge badge-nonaktif">Tidak Aktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="form_update.php?id=<?= $driver['id'] ?>" class="btn-action btn-edit">Edit</a>
                                            <a href="delete.php?id=<?= $driver['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Yakin ingin menghapus data driver ini?')">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>