<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator SWITCH</title>
</head>
<body>
    <h2>Kalkulator SWITCH</h2>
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

        switch ($op) {
            case "+": $hasil = $a + $b; break;
            case "-": $hasil = $a - $b; break;
            case "*": $hasil = $a * $b; break;
            case "/": $hasil = $b != 0 ? $a / $b : "Tidak bisa dibagi 0"; break;
            default: $hasil = "Operator tidak dikenal";
        }

        echo "<h3>Hasil: $hasil</h3>";
    }
    ?>
</body>
</html>
