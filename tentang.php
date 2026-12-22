<?php
require 'inc/fungsi.php';
require 'inc/layout.php';
kepala('Tentang Sistem', 'tentang');
?>
<h1>Tentang Sistem</h1>
<div class="kartu">
    <p><b>SPDPK</b> (CatCare Expert System) adalah sistem pakar untuk diagnosis awal penyakit kucing dengan metode <b>Forward Chaining</b>.</p>
    <h3 style="margin:18px 0 8px">Cara Kerja</h3>
    <p class="redup">Gejala yang dipilih menjadi fakta. Sistem mencocokkan fakta dengan basis aturan (JIKA gejala MAKA penyakit). Aturan terpenuhi bila semua gejala premisnya dipilih. Jika beberapa aturan terpenuhi, aturan dengan gejala terbanyak diutamakan.</p>
    <p class="catatan">Sistem ini tidak menggantikan pemeriksaan dokter hewan.</p>
</div>
<?php kaki();
