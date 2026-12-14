
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>PHP基礎</title>
</head>
<body>

<?php

// POSTデータの取得
$nickname = $_POST['nickname'] ?? '';
$email = $_POST['email'] ?? '';
$goiken = $_POST['goiken'] ?? '';

// 未入力チェック
if ($nickname === '' || $email === '' || $goiken === '') {
    exit('未入力の項目があります。');
}

// データベースに接続
$dbh = new PDO('sqlite:' . __DIR__ . '/phpkiso.db');

$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// テーブルの作成
$dbh->exec('CREATE TABLE IF NOT EXISTS anketo(
    id INTEGER PRIMARY KEY,
    nickname TEXT,
    email TEXT,
    goiken TEXT
)');

// SQL文の作成
$sql = 'INSERT INTO anketo(nickname, email, goiken)
        VALUES (?, ?, ?)';

// SQL文の実行
$stmt = $dbh->prepare($sql);
$stmt->execute([$nickname, $email, $goiken]);

// データベースとの接続を切断
$stmt = null;
$dbh = null;

// HTML特殊文字の変換
$nickname = htmlspecialchars($nickname, ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$goiken = htmlspecialchars($goiken, ENT_QUOTES, 'UTF-8');

// 完了画面
print $nickname;
print '様<br>';

print 'ご意見ありがとうございました<br>';

print '頂いたご意見「';
print $goiken;
print '」<br>';

print $email;
print '<br>';

?>

</body>
</html>
