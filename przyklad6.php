<?php
$zalogowany = true;
if ($zalogowany == false) {
 header(’Location: login.php’);
 exit;
}
?>
<?php include ’dolaczane/naglowek.php’; ?>
 <h1>Strefa dla członków</h1>
 <p>Witamy w strefie dla członków</p>
<?php include ’dolaczane/stopka.php’; ?>