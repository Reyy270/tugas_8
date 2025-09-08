<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator FUNCTION</title>
</head>
<body>
    <h2>Kalkulator FUNCTION</h2>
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
    function kalkulator($a, $b, $op) {
        switch ($op) {
            case "+": return $a + $b;
            case "-": return $a - $b;
            case "*": return $a * $b;
            case "/": return $b != 0 ? $a / $b : "Tidak bisa dibagi 0";
            default: return "Operator tidak dikenal";
        }
    }

    if (isset($_POST['hitung'])) {
        $hasil = kalkulator($_POST['a'], $_POST['b'], $_POST['operator']);
        echo "<h3>Hasil: $hasil</h3>";
    }
    ?>
</body>
</html>
