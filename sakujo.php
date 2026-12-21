<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title>アンケート削除</title>
</head>
<body>

<?php
$id = $_POST['id'] ?? '';
$token = $_POST['csrf_token'] ?? '';
$confirmed = $_POST['confirmed'] ?? '';

$pending = $_SESSION['anketo_delete'] ?? null;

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
    unset($_SESSION['anketo_delete']);

    try {
        $dbh = new PDO('sqlite:phpkiso.db');
        $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = 'DELETE FROM anketo WHERE id=?';
        $stmt = $dbh->prepare($sql);
        $stmt->execute([$id]);

        // 実際に削除されたレコード数を確認
        if ($stmt->rowCount() === 1) {
            print 'ご意見を削除しました。';
        } else {
            print '削除対象のデータが存在しません。';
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
<a href="sakujo.html">削除画面に戻る</a>

</body>
</html>