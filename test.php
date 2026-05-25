<!DOCTYPE HTML>
<HTML>
<HEAD>
    <TITLE>Визначення типу клієнтської програми</TITLE>
</HEAD>
<BODY>

<?php
    $br = getenv("HTTP_USER_AGENT");

    if (strpos($br, "MSIE") !== false) {
?>
        <b>Ви чомусь використовуєте Internet Explorer :-(</b>
<?php
    } else {
?>
        <center><b>Ви правильно вчинили, що відмовились від Internet Explorer</b></center>
<?php
    }
?>

</BODY>
</HTML>