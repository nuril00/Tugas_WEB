
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home-nuril</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Hitung Kubus</h1>
    </header>
    <img src="WhatsApp Image 2025-09-19 at 16.25.33.jpeg" id="foto_home" foalt="foto saya" width="150">

    <div class="container">
       <nav>
           <h3>Menu</h3>
           <ul class="nav__bar">
             <li><a href="index.html" class="nav_link">Home</a></li>
             <li><a href="profile.html"class="nav_link">profile</a></li>
             <li><a href="sosial.html" class="nav_link">Media Sosial</a></li>
             <li><a href="kubus.php" class="nav_link"> Hitung Kubus</a></li>
           </ul>
    </nav>
<main>
    <form method="post">
        <p>Masukkan panjang sisi kubus:</p>
        <input type="number" name="sisi" placeholder="contoh: 5">
        <button type="submit">Hitung</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $sisi = $_POST['sisi'];

        if ($sisi <= 0) {
            echo "<p style='color:red;'>Masukkan sisi yang benar!</p>";
        } else {
            $volume = $sisi * $sisi * $sisi;
            echo "<p>Volume kubus dengan sisi $sisi adalah <b>$volume</b></p>";
        }
    }
    ?>
</main>
</body>
</html>