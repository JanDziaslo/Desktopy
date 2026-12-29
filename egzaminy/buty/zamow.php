<?php
    $polaczenie = mysqli_connect('100.110.228.126', 'root' , 'M2xjEm9f57R34Xub48xtH5cT56FLv7sq' , 'obuwie', 13306);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Obuwie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Obuwie meskie</h1>
    </header>
    
    <main>
        <h2>Zamówienie</h2>
        <?php 
            if ($_SERVER["REQUEST_METHOD"] === "POST") {
                $model = $_POST["model"] ?? '';
                $zapytanie3 = "SELECT buty.nazwa, cena, kolor, kod_produktu, material, nazwa_pliku from buty join produkt on buty.model=produkt.model WHERE produkt.model='$model';";
                $wynik = mysqli_query($polaczenie, $zapytanie3);
                $liczba_par = $_POST["liczba_par"] ?? '';
                $rozmiar = $_POST["rozmiar"] ?? '';

                while ($wiersz = mysqli_fetch_array($wynik)) {
                    $cena_calkowita = $wiersz["cena"] * $liczba_par;
                    echo '<img src="img/' . $wiersz["nazwa_pliku"] . '" alt="but męski">';
                    echo "<h2>" . $wiersz["nazwa"] . "</h2>";
                    echo "<p>cena za " . $liczba_par . " par: ". $cena_calkowita. " zł</p>";
                    echo "<p>Szczegóły produktu: " . $wiersz["kolor"] . ", " . $wiersz["material"] .  "</p>";
                    echo "<p>Rozmiar: ". $rozmiar .  "</p>";

                }
            } 
        ?>
         <a href="index.php">Strona Główna</a>
    </main>

    <footer>
        <p>Autor strony: Jan Dziąsło</p>
    </footer>
</body>
</html>
<?php 
    mysqli_close($polaczenie)
?>