<?php
session_start();
require_once 'tools/autologin.php';
function signup(){
    $sid = $_POST['signupuserid'];
    $sname = $_POST['signupname'];
    $spass = $_POST['signuppassword'];
    $srepass = $_POST['signuprepassword'];
    if($spass !== $srepass){
        echo "パスワードが一致していません！";
        return;
    }
    if(empty($sid) || empty($sname) || empty($spass)){
        echo "入力していない項目があります！";
        return;
    }
    if(!is_string($sid) || !is_string($sname) || !is_string($spass)){
        die("入力値エラーです…");
    }
    $ngword = ['☆','★',' ','　','owner','admin','管理人','mod','モデレーター','\\'];
    foreach($ngword as $ng){
        if(str_contains($sid,$ng) || str_contains($sname,$ng)){
            echo "使えない語句がidか名前の中に入っています！";
            return;
        }
    }
    $hashpass = password_hash($spass,PASSWORD_DEFAULT);
    setusers(1,['userid' => $sid,'username' => $sname,'userpass' => $hashpass]);
    $_SESSION['userid'] = $sid;
    $_SESSION['username'] = $sname;
    $_SESSION['roll'] = 1;
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
    $_SESSION['logged'] = true;
}
function login(){
    $userid = $_POST['userid'];
    $password = $_POST['password'];
    if(!is_string($userid) || !is_string($password)){
        return;
    }
    $user = getusers(1,$userid);
    if(empty($user)){
        echo "入力されていない値があるか、そのようなユーザーは存在しません！";
        return;
    }
    if(!password_verify($password,$user['userpass'])){
        echo "パスワードが違います！";
        return;
    }
    $_SESSION['userid'] = $userid;
    $_SESSION['username'] = $user['username'];
    $_SESSION['roll'] = $user['roll'];
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
    $_SESSION['logged'] = true;
    if(empty($_POST['hold'])){
        header('location: user.php');
        exit;
    }
    $_SERVER['SERVER_ADDR'] === 'localhost' ? $local = true : $local = false;
    $selector = bin2hex(random_bytes(16));
    $token = bin2hex(random_bytes(24));
    $hashtoken = hash('sha256',$token);
    $expires = time() + 60 * 60 * 24 * 90;
    setcookies(1,['selector' => $selector,'hashtoken' => $hashtoken,'userid' => $userid, 'expires' => $expires]);
    setcookie('remember-me',$selector . "-" . $token,[
        'expires' => $expires,
        'path' => "/",
        'secure' => !$local,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    header('location:user.php');
    exit;
}
if(isset($_POST['loginbutton'])){
    login();
}
if(isset($_POST['signupbutton'])){
    signup();
}
?>
<html>
<head>
    <meta lang="ja">
    <meta charset="UTF-8">
    <title>ユーザー画面</title>
    <style>
        body{background-color: #e5ebee;}
        #logged{<?php echo (!empty($_SESSION['logged']) ? 'display:block' : 'display:none')?>}
        #notlog{<?php echo (!empty($_SESSION['logged']) ? 'display:none' : 'display:block')?>}
    </style>
</head>
<body>
    <div id="logged">
        <h1>ログインしてます</h1>
    </div>
    <div id="notlog">
        <h1>ログインしていません</h1>
        <h3>ログイン</h3>
        <form method="POST">
            <input type="text" name="userid" placeholder="ユーザーid">
            <input type="password" name="password" placeholder="パスワード">
            <input type="submit" value="ログイン" name="loginbutton">
            <input type="checkbox" name="hold">
            <span>ログイン状態を保持(cookieを使います)</span>
        </form>
        <h3>アカウントを持っていない方は、以下のフォームからサインアップしてください。</h3>
        <form method="POST">
            <input type="text" name="signupuserid" placeholder="ユーザーid">
            <input type="text" name="signupname" placeholder="表示名">
            <input type="password" name="signuppassword" placeholder="パスワード">
            <input type="password" name="signuprepassword" placeholder="パスワード(確認)">
            <input type="submit" value="サインアップ" name="signupbutton">
        </form>
        <h5>サインアップすることにより、UV/DVなどより多くの機能が使えるようになります。</h5>
    </div>
</body>    
</html>