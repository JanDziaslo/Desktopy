<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stylizacja paznokci</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <aside>
        <img src="img/manicure.jpg" alt="Stylizacja paznokci">
    </aside>

    <main>
        <header>
            <h1>Twoje wymarzone paznokcie</h1>
        </header>

        <nav>
            <button onmouseover="bloki(0)" type="button" id="btn_pierwszy">Kolor</button>
            <button onmouseover="bloki(1)" type="button" id="btn_drugi">Kształt</button>
            <button onmouseover="bloki(2)" type="button" id="btn_trzeci">Wzór</button>
        </nav>

        <section id="jeden">
            <h2>Kolor</h2>
            <img src="img/kolory.png" alt="Kolory paznokci"><br>
            <input type="color" name="wybor_koloru" id="wybor_koloru" value="#FF0000">
            
        </section>

        <section id="dwa">
            <h2>Kształt</h2>
            <img src="img/ksztalt.png" alt="Kształty paznokci"><br>
            <select name="wybor_ksztaltu" id="wybor_ksztaltu">
                <option value="migdał">migdał</option>
                <option value="zaokrąglony">zaokrąglony</option>
                <option value="kwadratowy">kwadratowy</option>
                <option value="balerina">balerina</option>
                <option value="zaokrąglony kształt">zaokrąglony kształt</option>
            </select>
        </section>

        <section id="trzy">
            <h2>Wzór</h2>
            <!-- <img src="img/1.jpg" alt="oap" class="wzory" title="1.jpg"> -->

            <?php
                $zdjecia = 1;
                while ($zdjecia < 11) {
                    echo '<img src="img/' . $zdjecia . '.jpg" alt="" class="wzory" title="' . $zdjecia . '">';
                    $zdjecia = $zdjecia+1;
                }
            ?><br>
             <input type="number" name="wybor_wzoru" id="wybor_wzoru" min="1" max="10" step="1">
        </section>
    </main>

    <footer>
        <p>Autor strony: <em>Jan Dziąsło</em></p>
    </footer>

    <script>
        function bloki(ktory) {
            var blok1 = document.getElementById("jeden")
            var blok2 = document.getElementById("dwa")
            var blok3 = document.getElementById("trzy")

            var btn1 = document.getElementById("btn_pierwszy")
            var btn2 = document.getElementById("btn_drugi")
            var btn3 = document.getElementById("btn_trzeci")

            if (ktory === 0) {
                blok1.style.display = "block"
                btn1.style.backgroundColor = "salmon"
                
                blok2.style.display = "none"
                btn2.style.backgroundColor = "crimson"

                blok3.style.display = "none"
                btn3.style.backgroundColor = "crimson"
            }
            else if (ktory === 1) {
                blok2.style.display = "block"
                btn2.style.backgroundColor = "salmon"
                
                blok1.style.display = "none"
                btn1.style.backgroundColor = "crimson"

                blok3.style.display = "none"
                btn3.style.backgroundColor = "crimson"
            }
            else if (ktory === 2) {
                blok3.style.display = "block"
                btn3.style.backgroundColor = "salmon"
                
                blok1.style.display = "none"
                btn1.style.backgroundColor = "crimson"

                blok2.style.display = "none"
                btn2.style.backgroundColor = "crimson"
            }
        }
    </script>
</body>
</html>