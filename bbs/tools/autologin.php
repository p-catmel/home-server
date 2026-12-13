<?php
session_start();
require('dbget.php');
function autologin(){
    if(!isset($_COOKIE['remember-me'])){
        return;
    }
    $remembercookie = explode('-',$_COOKIE['remember-me']);
    $cookiedata = getcookies(1,['selector' => $remembercookie[0]]);
    if(empty($cookiedata)) return;
    if(!hash_equals($cookiedata['hashtoken'],hash('sha256',$remembercookie[1])) || $cookiedata['expires'] < time()){
        return;
    }
    session_regenerate_id(true);
    $userid = $cookiedata['userid'];
    $userdata = getusers(1,$userid);
    $_SESSION['userid'] = $userid;
    $_SESSION['username'] = $userdata['username'];
    $_SESSION['roll'] = $userdata['roll'];
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
    $_SESSION['logged'] = true;
}
?>