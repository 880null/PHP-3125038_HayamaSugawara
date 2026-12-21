<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title>会員削除確認</title>
</head>
<body>

<?php
function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$id = $_POST['id'] ?? '';

if (!is_string($id) || filter_var($id, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]) === false) {
    print '有効なidを入力してください。<br><br>';
    print '<input type="button" onclick="history.back()" value="戻る">';
    exit;
}

try {
    $dbh = new PDO('sqlite:kadai.db');
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = 'SELECT id, name, email, address FROM member WHERE id=?';
    $stmt = $dbh->prepare($sql);
    $stmt->execute([$id]);

    $rec = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($rec == false) {
        print '該当する会員が存在しません。<br><br>';
        print '<input type="button" onclick="history.back()" value="戻る">';
    } else {
        // CSRFトークンの生成
        $token = bin2hex(random_bytes(32));

        // トークンと削除対象IDをセッションに保存
        $_SESSION['member_delete'] = [
            'token' => $token,
            'id' => (string)$rec['id']
        ];

        print '以下の会員情報を削除してよろしいですか？<br><br>';

        print 'id：'.h($rec['id']).'<br>';
        print '氏名：'.h($rec['name']).'<br>';
        print 'メールアドレス：'.h($rec['email']).'<br>';
        print '住所：'.h($rec['address']).'<br><br>';

        print '<p style="color: #c62828;">';
        print '※ 削除したデータは復元できません。';
        print '</p>';

        print '<form method="post" action="member_delete_done.php">';
        print '<input name="id" type="hidden" value="'.h($rec['id']).'">';
        print '<input name="csrf_token" type="hidden" value="'.h($token).'">';

        print '<label>';
        print '<input type="checkbox" name="confirmed" value="1" required>';
        print '削除対象を確認しました';
        print '</label><br><br>';

        print '<input type="button" onclick="history.back()" value="戻る"> ';
        print '<input type="submit" value="OK">';
        print '</form>';
    }

} catch (PDOException $e) {
    error_log($e->getMessage());

    print 'データベース処理中にエラーが発生しました。<br><br>';
    print '<input type="button" onclick="history.back()" value="戻る">';
} finally {
    $dbh = null;
}
?>

</body>
</html>