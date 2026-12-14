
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

print '下記内容で登録しました。<br><br>';

print '氏名：';
print $name;
print '<br>';

print 'パスワード：';
print $password;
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
