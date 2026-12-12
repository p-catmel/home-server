<?php
function enquirysql(){
    $threadid = $_GET['id'] ?? '';
    $max = $_GET['max'] ?? '';
    if(!is_string($threadid) || !is_string($max)){
        header('Content-Type: application/json; charset=utf-8');
        echo false;
        exit;
    }
    if(empty($max)){
        $max = 0;
    }
    if(empty($threadid)){
        header('Content-Type: application/json; charset=utf-8');
        echo false;
        exit;   
    }
    $posts = new PDO('sqlite:db/posts.db');
    $posts->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $createsql = "CREATE TABLE IF NOT EXISTS posts(
        resid INTEGER PRIMARY KEY AUTOINCREMENT,
        threadid INTEGER NOT NULL,
        res TEXT NOT NULL,
        result TEXT
    )";
    $posts->exec($createsql);
    $stmt = $posts->prepare("SELECT * FROM posts WHERE resid > ? AND threadid = ? ORDER BY resid ASC");
    $stmt->execute([$max,$threadid]);
    $pdposts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($pdposts);
}
function load(){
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
    echo json_encode($list);
}
function createres(){
    $threadid = $_GET['id'];
    $res = $_POST['res'];
    $act = $_POST['act'];
    $delkey = $_POST['delkey'];
    $result = null;
    if(!is_string($res) || !is_string($act) || !is_string($delkey) || !is_string($threadid)){
        return;
    }
    if(empty($threadid)){
        return;
    }
    if(empty($res)){
        return;
    }
    if($act == "acttest"){
        $result = "actの実行に成功しました〜";
    }
    $posts = new PDO('sqlite:db/posts.db');
    $posts->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $createsql = "CREATE TABLE IF NOT EXISTS posts(
        resid INTEGER PRIMARY KEY AUTOINCREMENT,
        threadid INTEGER NOT NULL,
        res TEXT NOT NULL,
        result TEXT
    )";
    $posts->exec($createsql);
    $insertsql = "INSERT INTO posts (res, threadid, result) VALUES (:res, :threadid, :result)";
    $stmt = $posts->prepare($insertsql);
    $stmt->execute([
        'res' => $res,
        'threadid' => $threadid,
        'result' => $result
    ]);
}

$execute = $_GET['exec'] ?? '';
if($execute == 'enquiry'){
    enquirysql();
}
elseif($execute == "load"){
    load();
}
elseif($execute == "sub"){
    createres();
}