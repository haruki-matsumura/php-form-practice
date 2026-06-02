<!DOCTYPE html>
<html lang="ja">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>

    <body>
        <h2>ユーザ登録(3/3）完了</h2>
        <p>
            <?php echo htmlspecialchars($_POST["name"]) ?>さん、登録が完了しました！
        </p>
        <p>
            確認メールを<?php echo htmlspecialchars($_POST["email"]) ?>に送信しました。
        </p>

        <form action="input.php" method="get">
            <button type="submit">最初に戻る</button>
        </form>
    </body>

</html>