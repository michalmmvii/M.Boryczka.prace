<?php
$tekst = ’Suma w £: 444’;
?>
 <b>Znaki policzone funkcją <code>strlen()</code>:</b>
 <?= strlen($tekst) ?><br>
 <b>Znaki policzone funkcją <code>mb_strlen()</code>:</b>
 <?= mb_strlen($tekst) ?><br>
 <b>Pierwsze wystąpienie 444 <code>strpos()</code>:</b>
 <?= strpos($tekst, ’444’) ?><br>
 <b>Pierwsze wystąpienie 444 <code>mb_strpos()</code>:</b>
 <?= mb_strpos($tekst, ’444’) ?><br>