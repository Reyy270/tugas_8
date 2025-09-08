<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator IF ELSE</title>
</head>
<body>
    <h2>Kalkulator IF ELSE</h2>
    <form method="post">
        <input type="number" name="a" placeholder="Angka pertama" required>
        <select name="operator">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select>
        <input type="number" name="b" placeholder="Angka kedua" required>
        <button type="submit" name="hitung">Hitung</button>
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $a = $_POST['a'];
        $b = $_POST['b'];
        $op = $_POST['operator'];
        $hasil = 0;

        if ($op == "+") {
            $hasil = $a + $b;
        } elseif ($op == "-") {
            $hasil = $a - $b;
        } elseif ($op == "*") {
            $hasil = $a * $b;
        } elseif ($op == "/") {
            $hasil = $b != 0 ? $a / $b : "Tidak bisa dibagi 0";
        }

        echo "<h3>Hasil: $hasil</h3>";
    }
    ?>
</body>
</html>
