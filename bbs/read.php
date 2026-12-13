<?php
require_once 'tools/autologin.php';
session_start();
if(empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
function firstload(){
    $threadid = filter_input(INPUT_GET,'threadid',FILTER_VALIDATE_INT);
    if(!$threadid){
        header('location: noexist.html');
        exit;
    }
    $threadoption = getthreads(3,['threadid' => $threadid]);
    if(empty($threadoption)) die('何らかのエラーが発生した模様です！安全のため終了します…');
    return $threadoption;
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
            <input type="text" placeholder="本文" name="res" id="res">
            <input type="text" placeholder="act" name="act" id="act">
            <input type="password" placeholder="削除キー" name="delkey" id="delkey">
            <input type="submit" placeholder="投稿!" name="submitbutton" id="submitbutton">
            <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['csrf'])?>">
        </form>
    </div>
    <div ><ul id="place"></ul></div>
    <script src='read.js?threadid=<?php echo $threadid?>'></script>
</body>
</html>