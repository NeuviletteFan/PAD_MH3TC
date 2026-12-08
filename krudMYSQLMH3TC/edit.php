<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edytuj rekord</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
    $conn = mysqli_connect('localhost', 'root', '', 'krudczycos');

    if (isset($_POST['imie_ed']) && isset($_POST['nazwisko_ed']) && isset($_POST['data_uro_ed']) && isset($_POST['srednia_ed']) && isset($_POST['id_ed'])) {
        $id = $_POST['id_ed'];
        $imie_nowe = $_POST['imie_ed'];
        $nazwisko_nowe = $_POST['nazwisko_ed'];
        $data_nowa = $_POST['data_uro_ed'];
        $srednia_nowa = $_POST['srednia_ed'];

        $query = "UPDATE uczniowie SET Imie = ?, Nazwisko = ?, data_ur = ?, srednia = ? WHERE Ucz_id = ?";
        $stmt = $conn->prepare($query);
        $stmt -> bind_param("sssdi", $imie_nowe, $nazwisko_nowe, $data_nowa ,$srednia_nowa, $id);

        if ($stmt -> execute()) {
            header("Location: index.php");
            exit();
        }

    }

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql = "SELECT * FROM uczniowie WHERE Ucz_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt-> bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        while($row = mysqli_fetch_assoc($result)) {
            $imie_ed = $row['Imie'];
            $nazwisko_ed = $row["Nazwisko"];
            $data_uro_ed = $row['data_ur'];
            $srednia_ed = $row['srednia'];
            $id_ed = $row['Ucz_id'];
        } 
    }
    ?>

    <h2>Edycja rekordu</h2>
    <form action="edit.php" method="post">
        <input type="hidden" name="id_ed" value="<?php echo $id; ?>">
        <input type="text" name="imie_ed" value="<?php echo $imie_ed; ?>"><br><br>
        <input type="text" name="nazwisko_ed" value="<?php echo $nazwisko_ed; ?>"><br><br>
        <input type="date" name="data_uro_ed" value="<?php echo $data_uro_ed; ?>"><br><br>
        <input type="number" name="srednia_ed" value="<?php echo $srednia_ed; ?>" step="0.01"><br><br>
        <input type="submit" value="Zaktualizuj"><br><br>
    </form>

    

    
</body>
</html>