<!DOCTYPE HTML>
<HTML>
<HEAD>
    <TITLE>Результат обробки форми</TITLE>
</HEAD>
<BODY>

<?php
    $fname = $_POST['firstname'];
    $lname = $_POST['lastname'];
    $pay_method = $_POST['pay'];

    // Замінили вітання на більш офіційне та красиве
    echo "Доброго дня, $fname $lname!<br>";
    echo "Ви підписалися на журнал СНІР. Форма оплати - $pay_method";
?>

</BODY>
</HTML>