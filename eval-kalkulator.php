<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator EVAL</title>
</head>
<body>
    <h2>Kalkulator EVAL</h2>
    <form method="post">
        <input type="text" name="rumus" placeholder="Contoh: 5+3*2" required>
        <button type="submit" name="hitung">Hitung</button>
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $rumus = $_POST['rumus'];
        // hati-hati eval, di sini hanya contoh
        $hasil = eval("return $rumus;");
        echo "<h3>Hasil: $hasil</h3>";
    }
    ?>
</body>
</html>
