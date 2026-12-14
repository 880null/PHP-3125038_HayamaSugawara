
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>会員登録</title>
</head>
<body>

<?php

$name = $_POST['name'] ?? '';
$password = $_POST['password'] ?? '';
$email = $_POST['email'] ?? '';
$address = $_POST['address'] ?? '';

$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$password = htmlspecialchars($password, ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$address = htmlspecialchars($address, ENT_QUOTES, 'UTF-8');

// 会員名のチェック
if ($name == '') {
    print '会員名が入力されていません。<br>';
} else {
    print 'ようこそ ';
    print $name;
    print ' 様';
    print '<br>';
}

// パスワードのチェック
if ($password == '') {
    print 'パスワードが入力されていません。<br>';
} else {
    print 'パスワード：';
    print $password;
    print '<br>';
}

// メールアドレスのチェック
if ($email == '') {
    print 'メールアドレスが入力されていません。<br>';
} else {
    print 'メールアドレス：';
    print $email;
    print '<br>';
}

// 住所のチェック
if ($address == '') {
    print '住所が入力されていません。<br>';
} else {
    print '住所：';
    print $address;
    print '<br>';
}

// 未入力項目がある場合
if ($name == '' || $password == '' || $email == '' || $address == '') {

    print '<form>';
    print '<input type="button" onclick="history.back()" value="戻る">';
    print '</form>';

} else {

    print '<form method="post" action="member_add_done.php">';

    print '<input name="name" type="hidden" value="'.$name.'">';
    print '<input name="password" type="hidden" value="'.$password.'">';
    print '<input name="email" type="hidden" value="'.$email.'">';
    print '<input name="address" type="hidden" value="'.$address.'">';

    print '<input type="button" onclick="history.back()" value="戻る">';
    print '<input type="submit" value="OK">';

    print '</form>';

}

?>

</body>
</html>
