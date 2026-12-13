<?php
require_once 'tools/autologin.php';
autologin();
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
function firstload(){
    return getthreads(1,0);
}
$list = firstload();
function createthread(){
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
        <form method="post">
            <input type="text" placeholder="スレタイ" name="threadtitle">
            <input type="text" placeholder="本文" name="firstres">
            <input type="password" placeholder="削除キー" name="delkey">
            <input type="submit" value="投稿!" name="createbutton">
            <input type="button" value="リロード" onclick="load()">
        </form>
    </div>
    <div id="place"></div>
    <script src="threadlist.js"></script>
</body>
</html>