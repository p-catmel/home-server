<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
function firstload(){
    $threadlist = new PDO('sqlite:db/threadlist.db');
    $threadlist->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $createsql = "CREATE TABLE IF NOT EXISTS list(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        threadtitle TEXT NOT NULL,
        firstres TEXT NOT NULL,
        delkey TEXT NOT NULL
    )";
    $threadlist->exec($createsql);
    $stmt = $threadlist->query('SELECT * FROM list');
    $list = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $list;
    }
$list = firstload();
function createthread(){
    $threadtitle = $_POST['threadtitle'];
    $firstres = $_POST['firstres'];
    $delkey = $_POST['delkey'];
    if(!is_string($threadtitle) || !is_string($firstres) || !is_string($delkey)){
        return;
    }
    if(empty($threadtitle) || empty($firstres) ||empty($delkey)){
        echo "入力されていないものがあります！";
        return;
    }
    $threadlist = new PDO('sqlite:db/threadlist.db');
    $threadlist->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $createsql = "CREATE TABLE IF NOT EXISTS list(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        threadtitle TEXT NOT NULL,
        firstres TEXT NOT NULL,
        delkey TEXT NOT NULL
    )";
    $threadlist->exec($createsql);
    $insertsql = "INSERT INTO list (threadtitle, firstres, delkey) VALUES (:threadtitle, :firstres, :delkey)";
    $stmt = $threadlist->prepare($insertsql);
    $stmt->execute([
        ':threadtitle' => $threadtitle,
        ':firstres' => $firstres,
        ':delkey' => $delkey
    ]);
    }
if(isset($_POST['createbutton'])){
    createthread();
}
?>
<html>
<head>
    <meta lang="ja">
    <meta charset="UTF-8">
    <title>ホーム</title>
    <style>
        body{background-color: #e5ebee;}
    </style>
</head>
<body>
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