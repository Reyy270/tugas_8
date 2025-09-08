<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator ARRAY MAP</title>
</head>
<body>
    <h2>Kalkulator ARRAY MAP</h2>
    <form method="post">
        <input type="number" name="a" required>
        <select name="operator">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select>
        <input type="number" name="b" required>
        <button type="submit" name="hitung">Hitung</button>
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $a = $_POST['a'];
        $b = $_POST['b'];
        $op = $_POST['operator'];

        $ops = [
            "+" => fn($x, $y) => $x + $y,
            "-" => fn($x, $y) => $x - $y,
            "*" => fn($x, $y) => $x * $y,
            "/" => fn($x, $y) => $y != 0 ? $x / $y : "Tidak bisa dibagi 0"
        ];

        $hasil = $ops[$op]($a, $b);
        echo "<h3>Hasil: $hasil</h3>";
    }
    ?>
</body>
</html>
