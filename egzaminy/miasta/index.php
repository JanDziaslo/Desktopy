<?php
    $polaczenie = mysqli_connect('100.110.228.126', 'root' , 'M2xjEm9f57R34Xub48xtH5cT56FLv7sq' , 'wykaz', 13306);

?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wyszukiwarka miast</title>
    <link rel="stylesheet" href="style.css">
    <link rel="shortcut icon" href="fav.png" type="image/x-icon">
</head>
<body>
    <main>
        <header>
            <img src="baner.jpg" alt="Polska">
        </header>
    </main>
    <section id="lewy1">
        <h4>Podaj początek nazwy miasta</h4>
        <form action="index.php" method="post">
            <input type="text" name="miasto" id="miasto">
            <button type="submit">Szukaj</button>
        </form>
    </section>
    <section id="prawy">
        <h1>Wyniki wyszukiwania miast z uwzględnieniem filtra:</h1>
        <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if(isset($_POST['miasto'])) {
                    $miasto = $_POST['miasto'];
                    echo '<p id="filtr">' . $miasto . "</p>";
                    $zapytanie = "SELECT miasta.nazwa, wojewodztwa.nazwa as 'woj' from miasta join wojewodztwa on wojewodztwa.id=miasta.id_wojewodztwa WHERE miasta.nazwa LIKE '$miasto%' ORDER by miasta.nazwa ASC;";
                    $wynik = mysqli_query($polaczenie, $zapytanie);
                    echo "<table>";
                    echo "<tr>" . "<th>Miasto</th>" . "<th>Województwo</th>" . "</tr>";
                    while ($wiersz = mysqli_fetch_array($wynik)) {
                        echo "<tr>";

                        echo "<td>". $wiersz['nazwa'] ."</td>";
                        echo "<td>" . $wiersz['woj'] . "</td>";

                        echo "</tr>";
                    }
                    echo "</table>";
                }
            }
        ?>
    </section>

    <section id="lewy2">
        <p>Egzamin INF.03</p>
        <p>Autor: Jan Dziąsło</p>
    </section>


    
</body>
</html>
<?php 
mysqli_close($polaczenie)
?>