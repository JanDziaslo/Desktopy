<?php
    $polaczenie = mysqli_connect("100.110.228.126", "root", "M2xjEm9f57R34Xub48xtH5cT56FLv7sq", "samochody", 13306);
    $zapytanie3 = "SELECT marka, model, cena, nazwa, doplata from pojazdy join kolory on pojazdy.kolor=kolory.id WHERE model = 'alfa';";
    $wynik3 = mysqli_query($polaczenie, $zapytanie3);

    $zapytanie4 = "SELECT marka, model, cena from pojazdy ORDER BY rand() LIMIT 2;";
    $wynik4 = mysqli_query($polaczenie,$zapytanie4);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfigurator samochodów</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Serwis konfiguracji samochodów</h1>
    </header>

    <nav>
        <h2>Samochody</h2>
        <h2>Konfigurator</h2>
        <h2>Kontakt</h2>
    </nav>

    <main>
        <section id="lewa">
            <table>
                <?php 
                    while ($wiersz = mysqli_fetch_array($wynik3)) {
                        $cena_suma = $wiersz["cena"] + $wiersz["doplata"];
                        echo "<tr>";
                        echo "<td>" . $wiersz["marka"] . "</td>";
                        echo "<td>" . $wiersz["model"] . "</td>";
                        echo "<td>" . $wiersz["nazwa"] . "</td>";
                        echo "<td>" . $cena_suma . "</td>";
                        echo "</tr>";
                    }
                ?>
            </table>
        </section>

        <section id="srodek">
            <table>
                <tr>
                    <th colspan="2">konfiguracja</th>
                    <th>Cena</th>
                </tr>
                <tr>
                    <td colspan="3"><img src="a1.jpg" alt="konfiguracja 1"></td>
                </tr>
                <?php
                    $przebiegi = 1;  
                    while ($wiersz4 = mysqli_fetch_array($wynik4)) {
                        echo "<tr>";
                        echo "<td> Marka </td>"; 
                        echo "<td>" . $wiersz4["marka"] . "</td>"; 
                        echo '<td rowspan="2">' . $wiersz4['cena'] .  '</td>'; 
                        echo "</tr>";
                        echo " <tr>";
                        echo "<td> Model </td>";
                        echo "<td>" . $wiersz4["model"] . "</td";
                        echo "</tr>";
                        if ($przebiegi === 1) {
                            echo "<tr>";
                            echo '<td colspan="3"><img src="a2.jpg" alt="konfiguracja 2"></td>';
                            echo "</tr>";
                            $przebiegi = $przebiegi + 1;
                        }
                    }
                ?>
            </table>
        </section>

        <section id="prawa">
            <h3>111 222 444</h3>
            <img src="a3.png" alt="Samochód">
        </section>
    </main>

    <footer>
        <p>Stronę wykonał: Jan Dziąsło</p>
    </footer>
</body>
</html>
<?php
mysqli_close($polaczenie)
?>