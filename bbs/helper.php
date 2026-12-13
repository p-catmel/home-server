<?php
session_start();
if(empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
require "tools/dbget.php";
function enquirysql(){
    $threadid = $_GET['id'] ?? '';
    $max = $_GET['max'] ?? '';
    $pdposts = getposts(1,['max' => $max,'threadid' => $threadid]);
    if($pdposts === false || $pdposts === null){
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(false);
        exit;
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($pdposts);
}
function load(){
    $list = getthreads(2,0);
    echo json_encode($list);
}
function createres(){
    $csrf = $_POST['csrf'] ?? '';
    if(!is_string($csrf) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'],$csrf)) die("異常を検知しました！終了します…");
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
    setposts(1,['threadid' => $threadid,'res' => $res,'delkey' => $delkey,'result' => $result]);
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