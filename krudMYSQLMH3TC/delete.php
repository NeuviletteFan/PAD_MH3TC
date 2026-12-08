<?php 
$conn = mysqli_connect('localhost', 'root', '', 'krudczycos');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "DELETE FROM uczniowie WHERE Ucz_id = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);

    if($stmt -> execute()) {
        $conn->close();
        header("Location: index.php");
        exit();
    }
}
?>