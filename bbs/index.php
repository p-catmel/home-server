<?php
require_once 'tools/autologin.php';
autologin();
session_start();
if(empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
function firstload(){
    return getthreads(1,0);
}
$list = firstload();
function createthread(){
    $csrf = $_POST['csrf'] ?? '';
    if(!is_string($csrf) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'],$csrf)) die("異常を検知しました！終了します…");
    $threadtitle = $_POST['threadtitle'] ?? null;
    $firstres = $_POST['firstres'] ?? null;
    $delkey = $_POST['delkey'] ?? null;
    if(setthreads(1,['threadtitle' => $threadtitle, 'firstres' => $firstres, 'delkey' => $delkey]) === false) echo "入力されていない値があります！";
    }
if(isset($_POST['createbutton'])){
    createthread();
}
?>
<html>
<head>
    <meta lang="ja">
    <meta charset="UTF-8">
    <title>スレッド一覧</title>
    <style>
        body{background-color: #e5ebee;}
    </style>
</head>
<body>
    <a href="user.php">ログイン、ユーザー登録はこちらから</a>
    <div>
        <form method="post" id="postform">
            <input type="text" placeholder="スレタイ" name="threadtitle">
            <input type="text" placeholder="本文" name="firstres">
            <input type="password" placeholder="削除キー" name="delkey" id="delkey">
            <input type="submit" value="投稿!" name="createbutton">
            <input type="button" value="リロード" onclick="load()">
            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['csrf'])?>">
        </form>
    </div>
    <div id="place"></div>
    <script src="threadlist.js"></script>
</body>
</html>