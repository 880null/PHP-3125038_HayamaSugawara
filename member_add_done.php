
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>会員登録</title>
</head>
<body>

<?php

// POSTデータの取得
$name = $_POST['name'] ?? '';
$pass = $_POST['pass'] ?? '';
$email = $_POST['email'] ?? '';
$address = $_POST['address'] ?? '';

// 未入力チェック
if ($name === '' || $pass === '' || $email === '' || $address === '') {
    exit('未入力の項目があります。');
}

// データベースに接続
$dbh = new PDO('sqlite:' . __DIR__ . '/kadai.db');

$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// テーブルの作成
$dbh->exec('CREATE TABLE IF NOT EXISTS member(
    id INTEGER PRIMARY KEY,
    name TEXT,
    pass TEXT,
    email TEXT,
    address TEXT
)');

// SQL文の作成
$sql = 'INSERT INTO member(name, pass, email, address)
        VALUES (?, ?, ?, ?)';

// SQL文の実行
$stmt = $dbh->prepare($sql);
$stmt->execute([$name, $pass, $email, $address]);

// データベースとの接続を切断
$stmt = null;
$dbh = null;

// HTML特殊文字の変換
$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$pass = htmlspecialchars($pass, ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$address = htmlspecialchars($address, ENT_QUOTES, 'UTF-8');

// 登録完了画面
print '下記内容で登録しました。<br><br>';

print '氏名：';
print $name;
print '<br>';

print 'パスワード：';
print $pass;
print '<br>';

print 'メールアドレス：';
print $email;
print '<br>';

print '住所：';
print $address;
print '<br>';

?>

</body>
</html>