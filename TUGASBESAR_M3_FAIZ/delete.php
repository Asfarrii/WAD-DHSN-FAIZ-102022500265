<?php
include 'connect.php';[cite: 42]

if (isset($_GET['id'])) {[cite: 42]
    $id = $_GET['id'];[cite: 42]

    $delete_query = "DELETE FROM drivers WHERE id=$id";[cite: 43]
    mysqli_query($conn, $delete_query);

    if (mysqli_affected_rows($conn) > 0) {[cite: 43]
        header("Location: list_driver.php");[cite: 43]
    } else {
        echo "<script>
                alert('Gagal menghapus driver!');
                window.location='list_driver.php';
              </script>";[cite: 43]
        exit;[cite: 43]
    }
}

mysqli_close($conn);[cite: 44]
?>