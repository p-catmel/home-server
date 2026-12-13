<?php
function getusers($where, $opt){
    static $users;
    if($users === null) {
        $users = new PDO('sqlite:db/users.db');
        $users->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $createsql = "CREATE TABLE IF NOT EXISTS users(
            userid TEXT PRIMARY KEY,
            username TEXT NOT NULL,
            roll INTEGER NOT NULL,
            userpass TEXT NOT NULL,
            upvotes INTEGER NOT NULL
        )";
        $users->exec($createsql);
    }
    if($where == 1) {
        if (!is_string($opt)) exit;
        $stmt = $users->prepare("SELECT * FROM users WHERE userid = ?");
        $stmt->execute([$opt]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user;
    }
}
function getposts($where, $opt) {
    static $posts;
    if($posts === null){
        $posts = new PDO('sqlite:db/posts.db');
        $posts->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $createsql = "CREATE TABLE IF NOT EXISTS posts(
            resid INTEGER PRIMARY KEY AUTOINCREMENT,
            threadid INTEGER NOT NULL,
            res TEXT NOT NULL,
            delkey TEXT NOT NULL,
            uv TEXT NOT NULL,
            dv TEXT NOT NULL,
            result TEXT
        )";
        $posts->exec($createsql);
    }
    if($where == 1){
        $stmt = $posts->prepare("SELECT resid,threadid,res,uv,dv,result FROM posts WHERE resid > ? AND threadid = ? ORDER BY resid ASC");
        $stmt->execute([$opt['max'],$opt['threadid']]);
        $pdposts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $pdposts;
    }
}
function getthreads($where, $opt){
    static $threadlist;
    if($threadlist === null){
        $threadlist = new PDO('sqlite:db/posts.db');
        $threadlist->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $createsql = "CREATE TABLE IF NOT EXISTS list(
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            threadtitle TEXT NOT NULL,
            firstres TEXT NOT NULL,
            delkey TEXT NOT NULL,
            firstuv TEXT NOT NULL,
            firstdv TEXT NOT NULL,
            replies INTEGER NOT NULL,
            votes INTEGER NOT NULL
        )";
        $threadlist->exec($createsql);
    }
    if ($where == 1) {
        $stmt = $threadlist->query('SELECT * FROM list');
        $list = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $list;
    }
    if($where == 2){
        $stmt = $threadlist->query('SELECT id,threadtitle,replies,votes FROM list');
        $list = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $list;
    }
    if($where == 3){
        $stmt = $threadlist->prepare('SELECT * FROM list WHERE id = ?');
        $stmt->execute([$opt['threadid']]);
        $list = $stmt->fetch(PDO::FETCH_ASSOC);
        return $list;
    }
}
function getcookies($where, $opt) {
    static $userscookie;
    if($userscookie === null){
        $userscookie = new PDO('sqlite:db/users.db');
        $userscookie->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $createsql = "CREATE TABLE IF NOT EXISTS userscookie(
            selector TEXT PRIMARY KEY NOT NULL,
            hashtoken TEXT NOT NULL,
            userid TEXT NOT NULL,
            expires INTEGER NOT NULL
        )";
        $userscookie->exec($createsql);
    }
    if($where == 1){
        if(verifycation($opt) === false) exit;
        $stmt = $userscookie->prepare('SELECT * FROM userscookie WHERE selector = ?');
        $stmt->execute([$opt['selector']]);
        $cookie = $stmt->fetch(PDO::FETCH_ASSOC);
        return $cookie;
    }
}
function setusers($process, $array) {
    static $users;
    if($users === null) {
        $users = new PDO('sqlite:db/users.db');
        $users->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $createsql = "CREATE TABLE IF NOT EXISTS users(
            userid TEXT PRIMARY KEY,
            username TEXT NOT NULL,
            roll INTEGER NOT NULL,
            userpass TEXT NOT NULL,
            upvotes INTEGER NOT NULL
        )";
        $users->exec($createsql);
    }
    if($process == 1){
        $insertsql = "INSERT INTO users (userid, username, roll, userpass, upvotes) VALUES (:userid, :username, :roll, :userpass, :upvotes)";
        $stmt = $users->prepare($insertsql);
        $stmt->execute([
            'userid' => $array['userid'],
            'username' => $array['username'],
            'roll' => 1,
            'userpass' => $array['userpass'],
            'upvotes' => 0
        ]);

    }
}
function setposts($process, $array) {
    static $posts;
    if($posts === null){
        $posts = new PDO('sqlite:db/posts.db');
        $posts->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $createsql = "CREATE TABLE IF NOT EXISTS posts(
            resid INTEGER PRIMARY KEY AUTOINCREMENT,
            threadid INTEGER NOT NULL,
            res TEXT NOT NULL,
            delkey TEXT NOT NULL,
            uv TEXT NOT NULL,
            dv TEXT NOT NULL,
            result TEXT
        )";
        $posts->exec($createsql);
    }
    if($process == 1){
        if(empty(getthreads(3,['threadid' => $array['threadid']]))) return;
        $insertsql = "INSERT INTO posts (threadid, res,delkey, uv,dv,result) VALUES (:threadid, :res,:delkey,:uv,:dv, :result)";
        $stmt = $posts->prepare($insertsql);
        $stmt->execute([
            'threadid' => $array['threadid'],
            'res' => $array['res'],
            'delkey' => $array['delkey'],
            'uv' => json_encode([]),
            'dv' => json_encode([]),
            'result' => $array['result']
        ]);
        setthreads(2,['threadid' => $array['threadid']]);
    }
}
function setthreads($process, $array) {
    static $threadlist;
    if($threadlist === null){
        $threadlist = new PDO('sqlite:db/posts.db');
        $threadlist->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $createsql = "CREATE TABLE IF NOT EXISTS list(
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            threadtitle TEXT NOT NULL,
            firstres TEXT NOT NULL,
            delkey TEXT NOT NULL,
            firstuv TEXT NOT NULL,
            firstdv TEXT NOT NULL,
            replies INTEGER NOT NULL,
            votes INTEGER NOT NULL
        )";
        $threadlist->exec($createsql);
    }
    if(verifycation($array) === false) return false;
    if($process == 1){
        $insertsql = "INSERT INTO list (threadtitle, firstres, delkey,firstuv,firstdv,replies,votes) VALUES (:threadtitle, :firstres, :delkey,:firstuv,:firstdv,:replies,:votes)";
        $stmt = $threadlist->prepare($insertsql);
        $stmt->execute([
            ':threadtitle' => $array['threadtitle'],
            ':firstres' => $array['firstres'],
            ':delkey' => $array['delkey'],
            ':firstuv' => 0,
            ':firstdv' => 0,
            ':replies' => 0,
            ':votes' => 0,
        ]);

    }
    if($process == 2){
        $updatesql = "UPDATE list SET replies = replies + 1 WHERE id = ?";
        $stmt = $threadlist->prepare($updatesql);
        $stmt->execute([$array['threadid']]);
    }
}
function setcookies($process, $array) {
    static $userscookie;
    if($userscookie === null){
        $userscookie = new PDO('sqlite:db/users.db');
        $userscookie->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $createsql = "CREATE TABLE IF NOT EXISTS userscookie(
            selector TEXT PRIMARY KEY NOT NULL,
            hashtoken TEXT NOT NULL,
            userid TEXT NOT NULL,
            expires INTEGER NOT NULL
        )";
        $userscookie->exec($createsql);
    }
    if($process == 1){
        $insertsql = "INSERT INTO userscookie (selector, hashtoken, userid, expires) VALUES (:selector, :hashtoken, :userid, :expires)";
        $stmt = $userscookie->prepare($insertsql);
        $stmt->execute([
            'selector' => $array['selector'],
            'hashtoken' => $array['hashtoken'],
            'userid' => $array['userid'],
            'expires' => $array['expires']
        ]);

    }
}
function verifycation($array){
    foreach($array as $a){
        if(!is_string($a)) exit;
        if(empty($a)) return false;
    }
}
