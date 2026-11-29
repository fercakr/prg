<?php
echo "<h1>Důkaz PHP – IT2</h1>";

echo "<b>Kód:</b> IT2-04<br>";
echo "<b>Počítač:</b> " . php_uname('n') . "<br>";
echo "<b>Uživatel:</b> " . get_current_user() . "<br>";
echo "<b>Verze PHP:</b> " . phpversion() . "<br>";
echo "<b>Čas:</b> " . date("d.m.Y H:i:s") . "<br>";
?>
