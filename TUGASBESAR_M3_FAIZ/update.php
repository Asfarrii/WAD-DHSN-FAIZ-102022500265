<?php
include 'connect.php';[cite: 38]

if (isset($_POST['update'])) {[cite: 38]
    $id = $_POST['id'];[cite: 39]
    $nama_driver = $_POST['nama_driver'];[cite: 39]
    $nomor_sim = $_POST['nomor_sim'];[cite: 39]
    $kontak = $_POST['kontak'];[cite: 39]
    $status_keaktifan = $_POST['status_keaktifan'];[cite: 39]

    $query = "UPDATE drivers SET 
                nama_driver='$nama_driver', 
                nomor_sim='$nomor_sim', 
                kontak='$kontak', 
                status_keaktifan='$status_keaktifan' 
              WHERE id=$id";[cite: 39]

    mysqli_query($conn, $query);[cite: 40]

    if (mysqli_affected_rows($conn) > 0) {[cite: 40]
        header("Location: list_driver.php");[cite: 40]
    } else {
        echo "<script>
                alert('Gagal mengupdate driver!');
                window.location='list_driver.php';
              </script>";[cite: 40]
        exit;[cite: 40]
    }
}
?>