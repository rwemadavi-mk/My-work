<?php
$conn = mysqli_connect("localhost", "root", "", "our_works");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM sensor_data WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        echo "Amakuru yasibwe!";
    } else {
        echo "Ikibazo mu gusiba: " . mysqli_error($conn);
    }
}
mysqli_close($conn);
?>