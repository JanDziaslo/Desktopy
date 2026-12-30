<?php
    $polaczenie = mysqli_connect('100.110.228.126', 'root' , 'M2xjEm9f57R34Xub48xtH5cT56FLv7sq' , 'kupauto', 13306);

    $zapytanie1 = "SELECT nazwa from marki;";
    $wynik1 = mysqli_query($polaczenie, $zapytanie1);
    
    $zapytanie2 = "SELECT model, rocznik, przebieg, paliwo, cena, zdjecie from samochody WHERE id=10;";
    $wynik2 = mysqli_query($polaczenie, $zapytanie2);

    $zapytanie3 = "SELECT nazwa, model, rocznik, cena, zdjecie from samochody JOIN marki on samochody.marki_id=marki.id WHERE wyrozniony=1 LIMIT 4;";
    $wynik3 = mysqli_query($polaczenie, $zapytanie3);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komis aut</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1><em>KupAuto!</em> Internetowy Komis Samochodowy</h1>
    </header>

    <main>
        <div id="jeden">
            <!-- skrypt 1 -->
            <?php  
                while ($wiersz = mysqli_fetch_array($wynik2)) {
                    echo '<img src="pliki5/' . $wiersz['zdjecie']. '" alt="oferta dnia">';
                    echo '<h4>Oferta Dnia: Toyota ' . $wiersz['model'] . '</h4>';
                    echo '<p>Rocznik: ' . $wiersz['rocznik']. ', przebieg: '. $wiersz['przebieg'] . ', rodzaj paliwa: ' . $wiersz['paliwo'] .  '</p>';
                    echo '<h4>Cena: '. $wiersz['cena'] . '</h4>';
                }
            ?>
        </div>

        <div id="dwa">
            <h2>Oferty Wróżnione</h2>
            <!-- skrypt 2 -->
             <?php  
                while ($wiersz = mysqli_fetch_array($wynik3)) {
                    echo '<div class="oferty">';
                    
                    echo '<img src="pliki5/' . $wiersz['zdjecie'] . '" alt="' . $wiersz['model'] . '">';
                    echo '<h4>' . $wiersz['nazwa'] . ' ' . $wiersz['model'] . '</h4>';
                    echo '<p>Rocznik: ' . $wiersz['rocznik'] . '</p>';
                    echo '<h4>Cena: ' . $wiersz['cena'] . '</h4>';

                    echo "</div>";
                }
             ?>
        </div>

        <div id="trzy">
            <h2>Wybierz markę</h2>
            <form action="KupAuto.php" method="post">
                <select name="marka" id="marka">
                    <!-- skrypt 3 -->
                    <?php  
                        while ($wiersz = mysqli_fetch_array($wynik1)) {
                            echo '<option value="' . $wiersz['nazwa'] . '">' . $wiersz['nazwa'] . '</option>';
                        }
                    ?>
                </select>
                <button type="submit">Wyszukaj</button>
            </form>
            <!-- skrypt 4 -->
            <?php  
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $marka = $_POST['marka'] ?? '';
                    
                    $zapytanie4 = "SELECT model, cena, zdjecie from samochody JOIN marki on samochody.marki_id=marki.id WHERE nazwa = '$marka';";
                    $wynik4 = mysqli_query($polaczenie, $zapytanie4);
                    
                    while ($wiersz = mysqli_fetch_array($wynik4)) {
                        echo '<div class="oferty">';
                    
                        echo '<img src="pliki5/' . $wiersz['zdjecie'] . '" alt="' . $wiersz['model'] . '">';
                        echo '<h4>' . $marka . ' ' . $wiersz['model'] . '</h4>';
                        echo '<h4>Cena: ' . $wiersz['cena'] . '</h4>';

                        echo "</div>";
                    }
                }
            ?>
        </div>
    </main>

    <footer>
        <p>Stronę wykonał: Jan Dziąsło</p>
        <p><a href="http://firmy.pl/komis">Znajdź nas także</a></p>
    </footer>
</body>
</html>
<?php 
mysqli_close($polaczenie)
?>