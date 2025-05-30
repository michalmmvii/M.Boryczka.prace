<?php
$tekst = ’Domu zacny domu’;
?>
 <b>Pierwsze wystąpienie (z uwzglednienia wielkości znaków):</b>
 <?= strpos($tekst, ’do’) ?><br>
 <b>Pierwsze wystąpienie (bez uwzglednienia wielkości znaków):</b>
 <?= stripos($tekst, ’mu’, 5) ?><br>
 <b>Ostatnie wystąpienie (z uwzglednienia wielkości znaków):</b>
 <?= strrpos($tekst, ’Do’) ?><br>
 <b>Ostatnie wystąpienie (bez uwzglednienia wielkości znaków):</b>
 <?= strripos($tekst, ’Do’) ?><br>
 <b>Tekst po pierwszym wystąpieniu (z uwzglednienia wielkości 
 znaków):</b>
 <?= strstr($tekst, ’do’) ?><br>
 <b>Tekst po pierwszym wystąpieniu (bez uwzglednienia wielkości 
 znaków):</b>
 <?= stristr($tekst, ’do’) ?><br>
 <b>Tekst między dwiema pozycjami:</b>
 <?= substr($tekst, 5, 5) ?><br>
</p>