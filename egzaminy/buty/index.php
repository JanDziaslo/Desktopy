<?php
    $polaczenie = mysqli_connect('100.110.228.126', 'root' , 'M2xjEm9f57R34Xub48xtH5cT56FLv7sq' , 'obuwie', 13306);
    $zapytanie1 = "SELECT model from produkt;";
    $wynik1 = mysqli_query($polaczenie, $zapytanie1);

    $zapytanie2 = "SELECT buty.model, nazwa, cena, nazwa_pliku FROM buty JOIN produkt on buty.model=produkt.model;";
    $wynik2 = mysqli_query($polaczenie, $zapytanie2);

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
        <form action="zamow.php" method="post">
            <label for="model">Model: </label>
            <select name="model" id="model" class="kontrolki">
                <?php 
                    while ($wiersz = mysqli_fetch_array($wynik1)) {
                        echo '<option value="' . $wiersz["model"] . '">' . $wiersz["model"] . '</option>';
                    }
                ?>
            </select>

            <label for="rozmiar">Rozmiar: </label>
            <select name="rozmiar" id="rozmiar" class="kontrolki">
                <option value="40">40</option>
                <option value="41">41</option>
                <option value="42">42</option>
                <option value="43">43</option>
            </select>

            <label for="liczba_par">Liczba par: </label>
            <input type="number" name="liczba_par" id="liczba_par" class="kontrolki">

            <button type="submit" class="kontrolki">Zamów</button>
        </form>
        <?php 
            while ($wiersz = mysqli_fetch_array($wynik2)) {
                echo '<div class="buty">';
                echo '<img src="img/' . $wiersz["nazwa_pliku"] . '" alt="but męski">';
                echo "<h2>" . $wiersz["nazwa"] . "</h2>";
                echo "<h5>Model: " . $wiersz["model"] . "</h5>";
                echo "<h4>Cena: " . $wiersz["cena"] . "</h4>";
                echo "</div>";
            }
        
        ?>
    </main>
    
    <footer>
        <p>Autor strony: Jan Dziąsło</p>
    </footer>
</body>
</html>
<?php 
    mysqli_close($polaczenie)
?>