<?php
$tekst = ’/obrazy/wyslane/’;
?> ... 
 <b>Usuwa ’/’ z obu stron:</b><br>
 <?= trim($tekst, ’/’) ?><br>
 <b>Usuwa ’/’ z lewej strony łańcucha:</b><br>
 <?= ltrim($tekst, ’/’) ?><br>
 <b>Usuwa ’r/’ z prawej strony łańcucha:</b><br>
 <?= rtrim($tekst, ’r/’) ?><br>
 <b>Zastępuje ’obrazy’ słowem ’obr’:</b><br>
 <?= str_replace(’obrazy’, ’obr’, $tekst) ?><br>
 <b>Jak wyżej, ale bez uwzgl. wielkości znaków:</b><br>
 <?= str_ireplace(’OBRAZY’, ’obr’, $tekst) ?><br>
 <b>Powtarzanie łańcucha:</b><br>
 <?= str_repeat($tekst, 2) ?></p>
</p>