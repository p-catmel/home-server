<?php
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
    $threadid = filter_input(INPUT_GET,'threadid',FILTER_VALIDATE_INT);
    if(!$threadid){
        header('location: noexist.html');
        exit;
    }
    foreach($list as $l){
        if($l['id'] == $threadid){
            return($l);
        }
    }
    die('何らかのエラーが発生した模様です！安全のため終了します…');
};
$threadoption = firstload();
$title = $threadoption['threadtitle'];
$threadid = $threadoption['id'];
?>
<html>
<head>
    <meta lang="ja">
    <meta charset="UTF-8">
    <title><?php echo $title?></title>
    <style>
        body{background-color: #e5ebee;}
    </style>
</head>
<body>
    <div>
        <form method="post" id="postform">
            <input type="text" placeholder="本文" name="res">
            <input type="text" placeholder="act" name="act">
            <input type="password" placeholder="削除キー" name="delkey">
            <input type="submit" placeholder="投稿!" name="submitbutton" id="submitbutton">
        </form>
    </div>
    <div ><ul id="place"></ul></div>
    <script src='read.js?threadid=<?php echo $threadid?>'></script>
</body>
</html>