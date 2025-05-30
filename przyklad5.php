<?php
$sciezka = ’img/logo.png’;
?>
<?php include ’dolaczane/naglowek.php’; ?>
<?php if (file_exists($sciezka)) { ?>
 <b>Nazwa:</b> <?= pathinfo($sciezka, PATHINFO_BASENAME) ?><br>
 <b>Rozmiar:</b> <?= filesize($sciezka) ?> bajtów<br>
 <b>Typ MIME:</b> <?= mime_content_type($sciezka) ?><br>
 <b>Katalog:</b> <?= pathinfo($sciezka, PATHINFO_DIRNAME) ?><br>
<?php } else { ?>
 <p>Nie ma takiego pliku.</p>
<?php } ?>
<?php include ’dolaczane/stopka.php’; ?>