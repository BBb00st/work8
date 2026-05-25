<!DOCTYPE HTML>
<HTML>
<HEAD>
    <TITLE>Форма підписки</TITLE>
</HEAD>
<BODY>

    <h2>Форма для підписки на журнал СНІР</h2>

    <form action="processing_post.php" method="POST">
        Ім'я <input type="text" name="firstname"><br><br>
        Прізвище <input type="text" name="lastname"><br><br>
        E-mail <input type="text" name="email"><br><br>
        
        Виберіть форму оплати:<br>
        <input type="radio" name="pay" value="готівка" checked> готівка<br>
        <input type="radio" name="pay" value="переказ"> переказ<br>
        <input type="radio" name="pay" value="web-money"> web-money<br><br>
        
        <input type="submit" value="Відправити">
        <input type="reset" value="Скасувати">
    </form>

</BODY>
</HTML>