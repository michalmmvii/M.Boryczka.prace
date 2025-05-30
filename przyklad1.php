<?php
$tekst = ’Nie ma jak w domu’;
?>
<?php include ’dolaczane/naglowek.php’; ?>
<p>
 <b>Małe litery:</b>
 <?= strtolower($tekst) ?><br>
 <b>Duże litery:</b>
 <?= strtoupper($tekst) ?><br>
 <b>Pierwsza litera wyrazu duża:</b>
 <?= ucwords($tekst) ?><br>
 <b>Liczba znaków:</b>
 <?= strlen($tekst) ?><br>
 <b>Liczba słów:</b>
 <?= str_word_count($tekst) ?>
</p>
<?php include ’dolaczane/stopka.php’; ?>