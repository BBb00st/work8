<?php
    $str = "Доброго дня, " . $_REQUEST["first_name"] . " " . $_REQUEST["last_name"] . "! <br>";
    $str .= "Ви підписалися на журнал CHIP. Форма оплати - " . $_REQUEST["plata"];
    echo $str;
?>