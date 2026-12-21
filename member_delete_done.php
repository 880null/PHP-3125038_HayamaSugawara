<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title>会員管理</title>
</head>
<body>

<?php
$id = $_POST['id'] ?? '';
$token = $_POST['csrf_token'] ?? '';
$confirmed = $_POST['confirmed'] ?? '';

$pending = $_SESSION['member_delete'] ?? null;

// リクエストの正当性を確認
if (
    $_SERVER['REQUEST_METHOD'] !== 'POST' ||
    !is_string($id) ||
    !is_string($token) ||
    $confirmed !== '1' ||
    !is_array($pending) ||
    !is_string($pending['token'] ?? null) ||
    ($pending['id'] ?? null) !== $id ||
    !hash_equals($pending['token'], $token)
) {
    print '不正なリクエスト、または確認されていない削除操作です。<br>';
} else {
    // 使用済みトークンを無効化
    unset($_SESSION['member_delete']);

    try {
        $dbh = new PDO('sqlite:kadai.db');
        $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = 'DELETE FROM member WHERE id=?';
        $stmt = $dbh->prepare($sql);
        $stmt->execute([$id]);

        // 実際に削除されたレコード数を確認
        if ($stmt->rowCount() === 1) {
            print '会員情報を削除しました。';
        } else {
            print '削除対象の会員が存在しません。';
        }

    } catch (PDOException $e) {
        error_log($e->getMessage());

        print '削除処理中にエラーが発生しました。';
    } finally {
        $dbh = null;
    }
}
?>

<br><br>
<a href="member_delete.html">削除画面に戻る</a>

</body>
</html>