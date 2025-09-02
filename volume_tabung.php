<?php
function volumeTabung($jariJari, $tinggi) {
    return pi() * pow($jariJari, 2) * $tinggi;
}

echo "Volume Tabung: " . volumeTabung(7, 15) . " cm³";
?>
