<?php
// Cek apakah form pertama sudah dikirim
if(isset($_POST['step']) && $_POST['step'] == 1) {
    $rows = intval($_POST['rows']);
    $cols = intval($_POST['cols']);
    ?>
    <form method="post">
        <?php
        for($i = 1; $i <= $rows; $i++) {
            for($j = 1; $j <= $cols; $j++) {
                echo "$i.$j: <input type='text' name='data[$i][$j]' /> ";
            }
            echo "<br>";
        }
        ?>
        <input type="hidden" name="step" value="2">
        <input type="submit" value="Submit">
    </form>
    <?php
} 
// Cek apakah form kedua sudah dikirim
elseif(isset($_POST['step']) && $_POST['step'] == 2) {
    $data = $_POST['data'];
    echo "<pre>";
    foreach($data as $i => $row) {
        foreach($row as $j => $value) {
            echo "$i.$j : $value<br>";
        }
    }
    echo "</pre>";
} 
// Form awal
else {
    ?>
    <form method="post">
        Inputkan Jumlah Baris: <input type="number" name="rows" /> Contoh: 1<br>
        Inputkan Jumlah Kolom: <input type="number" name="cols" /> Contoh: 3<br>
        <input type="hidden" name="step" value="1">
        <input type="submit" value="Submit">
    </form>
    <?php
}
?>
