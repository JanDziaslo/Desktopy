<?php
$polaczenie = mysqli_connect('100.110.228.126', 'root' , 'M2xjEm9f57R34Xub48xtH5cT56FLv7sq' , 'smoki', 13306);
$zapytanie2 = "SELECT DISTINCT pochodzenie from smok ORDER BY pochodzenie ASC;";
$wynik2 = mysqli_query($polaczenie,$zapytanie2);
?>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smoki</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h2>Poznaj smoki!</h2>
    </header>

    <nav>
        <div id="blok1" onclick="baza()">
            Baza
        </div>
        
        <div id="blok2" onclick="opisy()">
            Opisy
        </div>

        <div id="blok3" onclick="galeria()">
            Galeria
        </div>
    </nav>

    <main>
        <section id="sec1">
            <h3>Baza smoków</h3>
            <form action="smoki.php" method="post">
                <select name="kraje" id="kraje">
                    <?php
                        while($wiersz2 = mysqli_fetch_array($wynik2)) {
                            echo '<option value="' . $wiersz2['pochodzenie']. '">'. $wiersz2['pochodzenie']. '</option>';
                        }
                    ?>
                </select>
                <button type="submit">Szukaj</button>
            
            </form>
            <table>
                <tr>
                    <th>Nazwa</th>
                    <th>Długość</th>
                    <th>Szerokość</th>
                </tr>
                    <?php
                        if ($_SERVER['REQUEST_METHOD'] === 'POST' ) {
                            $kraj = $_POST['kraje'] ?? '';
                            $zapytanie1 = "SELECT nazwa, dlugosc, szerokosc from smok WHERE pochodzenie='$kraj';";
                            $wynik1 = mysqli_query($polaczenie, $zapytanie1);

                            while ($wiersz1 = mysqli_fetch_array($wynik1)) {
                                echo "<tr>";
                                echo "<td>" . $wiersz1['nazwa']. "</td>";
                                echo "<td>" . $wiersz1['dlugosc']. "</td>";
                                echo "<td>" . $wiersz1['szerokosc']. "</td>";
                                echo "</tr>";
                            }
                        }

                    ?>
            </table>
        </section>

        <section id="sec2">
            <h3>Opisy smoków</h3>

            <dl>
                <dt>Smok czerwony</dt>
                <dd>Pochodzi z Chin. Ma 1000 lat. Żywi się mniejszymi zwierzętami. Posiada łuski cenne na rynkach wschodnich do wyrabiania lekarstw. Jest dziki i groźny.</dd>
                
                <dt>Smok zielony</dt>
                <dd>Pochodzi z Bułgarii. Ma 10000 lat. Żywi się mniejszymi zwierzętami, ale tylko w kolorze zielonym. Jest kosmaty. Z sierści zgubionej przez niego, tka się najdroższe materiały.</dd>
                
                <dt>Smok niebieski</dt>
                <dd>Pochodzi z Francji. Ma 100 lat. Żywi się owocami morza. Jest natchnieniem dla najlepszych malarzy. Często im pozuje. Smok ten jest przyjacielem ludzi i czasami im pomaga. Jest jednak próżny i nie lubi się przepracowywać.</dd>
            
            </dl>
        </section>

        <section id="sec3">
            <h3>Galeria</h3>
            <img src="pliki7/smok1.JPG" alt="Smok czerwony">
            <img src="pliki7/smok2.JPG" alt="Smok wielki">
            <img src="pliki7/smok3.JPG" alt="Skrzydlaty łacisty">
        </section>
    </main>

    <footer>
        <p>Strone opracował: Jan Dziąsło</p>
    </footer>
</body>
<script>
     function opisy() {
        var blok2 = document.getElementById("blok2")
        var blok1 = document.getElementById("blok1")
        var blok3 = document.getElementById("blok3")
        var sec1 = document.getElementById("sec1")
        var sec2 = document.getElementById("sec2")
        var sec3 = document.getElementById("sec3")
        sec1.style.display = "none"
        sec2.style.display = "block"
        sec3.style.display = "none"
        blok1.style.backgroundColor = "#FFAEA5"
        blok2.style.backgroundColor = "MistyRose"
        blok3.style.backgroundColor = "#FFAEA5"
     }

     function baza() {
        var blok2 = document.getElementById("blok2")
        var blok1 = document.getElementById("blok1")
        var blok3 = document.getElementById("blok3")
        var sec1 = document.getElementById("sec1")
        var sec2 = document.getElementById("sec2")
        var sec3 = document.getElementById("sec3")
        sec2.style.display = "none"
        sec1.style.display = "block"
        sec3.style.display = "none"
        blok2.style.backgroundColor = "#FFAEA5"
        blok1.style.backgroundColor = "MistyRose"
        blok3.style.backgroundColor = "#FFAEA5"
     }

     function galeria() {
        var blok2 = document.getElementById("blok2")
        var blok1 = document.getElementById("blok1")
        var blok3 = document.getElementById("blok3")
        var sec1 = document.getElementById("sec1")
        var sec2 = document.getElementById("sec2")
        var sec3 = document.getElementById("sec3")
        sec2.style.display = "none"
        sec3.style.display = "block"
        sec1.style.display = "none"
        blok2.style.backgroundColor = "#FFAEA5"
        blok3.style.backgroundColor = "MistyRose"
        blok1.style.backgroundColor = "#FFAEA5"
     }


</script>
</html>
<?php 
mysqli_close($polaczenie);
?>