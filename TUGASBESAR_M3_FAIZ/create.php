<?php
include 'connect.php';[cite: 18]

if (isset($_POST['create'])) {[cite: 18]
    $nama_driver = $_POST['nama_driver'];[cite: 19]
    $nomor_sim = $_POST['nomor_sim'];[cite: 19]
    $kontak = $_POST['kontak'];[cite: 19]
    $status_keaktifan = $_POST['status_keaktifan'];[cite: 19]

    $query = "INSERT INTO drivers (nama_driver, nomor_sim, kontak, status_keaktifan) 
              VALUES ('$nama_driver', '$nomor_sim', '$kontak', '$status_keaktifan')";[cite: 19]

    mysqli_query($conn, $query);

    if (mysqli_affected_rows($conn) > 0) {[cite: 20]
        header("Location: list_driver.php");[cite: 20]
    } else {
        echo "<script>
                alert('Gagal menambahkan driver!');
                window.location='list_driver.php';
              </script>";[cite: 20]
        exit;[cite: 20]
    }
}
?>