<?php
$username = $_POST["name"];
$safe_username = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');

$email = $_POST['email'];
$safe_email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');

$age = $_POST['age'];
$safe_age = htmlspecialchars($age, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="ja">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>

    <body>
        <h2>ユーザ登録(2/3)確認</h2>
        <p>以下の内容で登録します。よろしいですか？</p>
        <p>お名前:
            <?php echo $safe_username . "様" ?>
        </p>
        <p>メールアドレス:
            <?php echo $safe_email ?>
        </p>
        <p>年齢:
            <?php echo $safe_age . '歳' ?>
        </p>

        <form action="input.php" method="POST">
            <input type="hidden" name="name" value="<?php htmlspecialchars($safe_username) ?>">
            <input type="submit" value="戻る">
        </form>

        <form action="complete.php" method="post">
            <input type="hidden" name="name"
                value="<?php echo htmlspecialchars($safe_username, ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="email" value="<?php echo htmlspecialchars($safe_email, ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="age" value="<?php echo htmlspecialchars($safe_age, ENT_QUOTES, 'UTF-8'); ?>">
            <input type="submit" value="送信">
        </form>
    </body>

</html>