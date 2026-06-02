<!DOCTYPE html>
<html lang="ja">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>情報入力</title>
    </head>

    <body>
        <h2>ユーザー登録（1/3）入力</h2>
        <form action="confirm.php" method="post">
            <p>
                <label for="username">お名前</label>
                <input type="text" id="username" name="name">
            </p>
            <p>
                <label for=" email">メールアドレス</label>
                <input type="email" id="email" name="email" required>
            </p>

            <p>
                <label for="age">年齢</label>
                <input type="number" id="age" name="age" required>
            </p>

            <button type="submit">確認画面へ</button>
        </form>
    </body>

</html>