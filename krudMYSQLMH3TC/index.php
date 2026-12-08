<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taka sobie tabelka</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    

    <form method="post">
        <input type="text" name="imie" placeholder="Wpisz tu imię"><br><br>
        <input type="text" name="nazwisko" placeholder="Wpisz tu nazwisko"><br><br>
        <input type="date" name="data_uro" placeholder="Wpisz tu datę urodzenia"><br><br>
        <input type="number" name="srednia" placeholder="Wpisz tu średnią, np. 2.50" step="0.01"><br><br>
        <button type="submit" name="dodaj">Dodaj do tabeli</button>
    </form><br><br>

    <?php 
    $conn = mysqli_connect('localhost', 'root', '', 'krudczycos');
    
   

    if (isset($_POST['dodaj'])) {
        $imie = $_POST['imie'];
        $nazwisko = $_POST['nazwisko'];
        $data = $_POST['data_uro'];
        $srednia = $_POST['srednia'];

        if (!empty($imie) && !empty($nazwisko) && !empty($data) && $srednia !== '') {
            $query1 = "INSERT INTO uczniowie (Imie, Nazwisko, data_ur, srednia) VALUES ('$imie', '$nazwisko', '$data', '$srednia')";
            $results1 = mysqli_query($conn, $query1);
        }
        
    } 

    ?>

    <?php
    
    $query = ("SELECT Imie, Nazwisko, data_ur, srednia, Ucz_id FROM uczniowie");
    $results = mysqli_query($conn, $query); 
    ?>

    <table>
        <tr>
            <th>Imię</th>
            <th>Nazwisko</th>
            <th>Data urodzenia</th>
            <th>Średnia ocen</th>
            <th>Akcja:</th>
        </tr>
        <tr>
            <?php 
            while($row = mysqli_fetch_assoc($results)) {
                echo "<tr><td>" .($row['Imie']). "</td>";
                echo "<td>" .($row['Nazwisko']). "</td>";
                echo "<td>" .($row['data_ur']). "</td>";
                echo "<td>" .($row['srednia']). "</td>";
                echo "<td><a href='edit.php?id=" . $row['Ucz_id'] . "'>edytuj</a><a href='delete.php?id=" . $row['Ucz_id'] . "'>usuń</a></td>";
                echo "</tr>";
 
            }
            
            ?>
        </tr>
    </table>
    <br><br>

    
    
</body>
</html>