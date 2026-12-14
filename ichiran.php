
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>PHP基礎</title>
</head>
<body>

<?php

// データベースに接続
$dbh = new PDO('sqlite:phpkiso.db');

$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// テーブルの作成
$dbh->exec('CREATE TABLE IF NOT EXISTS anketo(
    id INTEGER PRIMARY KEY,
    nickname TEXT,
    email TEXT,
    goiken TEXT
)');

// SQL文の作成
$sql = 'SELECT * FROM anketo';

// SQL文の実行
$stmt = $dbh->prepare($sql);
$stmt->execute();

// データを1件ずつ取得
while (1) {

    $rec = $stmt->fetch(PDO::FETCH_ASSOC);

    // データがなくなったら繰り返しを終了
    if ($rec == false) {
        break;
    }

    print $rec['id'];
    print '　';

    print htmlspecialchars($rec['nickname'], ENT_QUOTES, 'UTF-8');
    print '　';

    print htmlspecialchars($rec['email'], ENT_QUOTES, 'UTF-8');
    print '　';

    print htmlspecialchars($rec['goiken'], ENT_QUOTES, 'UTF-8');
    print '<br><br>';

}

// データベースとの接続を切断
$stmt = null;
$dbh = null;

?>

<br>
<a href="index.php">メニューに戻る</a>

</body>
</html>
