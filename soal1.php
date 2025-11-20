<?php
// SOAL A1
if (!isset($_POST['step'])) {
?>
    <form method="post">
        <h3>Input Jumlah Baris & Kolom</h3>
        <label>Inputkan Jumlah Baris :</label>
        <input type="number" name="rows" required>
        Contoh: 1
        <br><br>

        <label>Inputkan Jumlah Kolom :</label>
        <input type="number" name="cols" required>
        Contoh: 3
        <br><br>

        <input type="hidden" name="step" value="2">
        <button type="submit">SUBMIT</button>
    </form>

<?php
    exit;
}

// SOAL A2
if ($_POST['step'] == 2) {

    $rows = $_POST['rows'];
    $cols = $_POST['cols'];
?>
    <form method="post">
        <h3>Input Data</h3>

        <?php
        for ($r = 1; $r <= $rows; $r++) {
            for ($c = 1; $c <= $cols; $c++) {
                echo "$r.$c : ";
                echo "<input type='text' name='data[$r][$c]' required> &nbsp;";
            }
            echo "<br><br>";
        }
        ?>

        <input type="hidden" name="rows" value="<?= $rows ?>">
        <input type="hidden" name="cols" value="<?= $cols ?>">
        <input type="hidden" name="step" value="3">
        <button type="submit">SUBMIT</button>
    </form>

<?php
    exit;
}

// SOAL A3
if ($_POST['step'] == 3) {
    $rows = $_POST['rows'];
    $cols = $_POST['cols'];
    $data = $_POST['data'];

    echo "<h3>HASIL INPUT</h3>";

    echo "<pre>";
    for ($r = 1; $r <= $rows; $r++) {
        for ($c = 1; $c <= $cols; $c++) {
            echo "$r.$c : " . htmlspecialchars($data[$r][$c]) . "\n";
        }
    }
    echo "</pre>";
}
?>
