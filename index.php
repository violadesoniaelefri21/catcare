<?php
require 'inc/fungsi.php';
require 'inc/layout.php';
kepala('Beranda', 'index');
?>
<section class="hero">
    <div>
        <h1>Kenali Gejala,<br>Jaga Kesehatan Kucing</h1>
        <p class="redup">SPDPK membantu Anda mendiagnosis penyakit kucing berdasarkan gejala yang dipilih.</p>
        <div class="aksi"><a class="btn" href="diagnosa.php">Mulai Diagnosis →</a><a class="btn garis" href="informasi.php">Pelajari Penyakit</a></div>
    </div>
    <img src="assets/kucing.png" alt="Anak kucing">
</section>
<div class="grid tengah">
    <a class="kartu" href="diagnosa.php"><h3>✚ Diagnosis Berdasarkan Gejala</h3><p class="redup">Mulai pemeriksaan kucing Anda.</p></a>
    <a class="kartu" href="informasi.php"><h3>▣ Informasi Penyakit Kucing</h3><p class="redup">Pelajari gejala dan penyakit.</p></a>
    <a class="kartu" href="riwayat.php"><h3>☷ Penjelasan Hasil Diagnosis</h3><p class="redup">Pahami hasil pemeriksaan.</p></a>
    <a class="kartu" href="informasi.php"><h3>✿ Penanganan Awal</h3><p class="redup">Panduan perawatan kucing.</p></a>
</div>
<p class="redup tengah" style="margin-top:35px">Tips: Jaga kebersihan lingkungan dan rutin periksa kesehatan kucing Anda.</p>
<?php kaki();
