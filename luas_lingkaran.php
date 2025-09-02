<?php
function luasLingkaran($jariJari) {
    return pi() * pow($jariJari, 2);
}

// Contoh penggunaan
echo "Luas Lingkaran: " . luasLingkaran(7) . " cm²";
?>