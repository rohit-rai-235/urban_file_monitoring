<?php
function getDB(){
    $dir = __DIR__ . '/../data';
    if(!is_dir($dir)) mkdir($dir, 0777, true);
    $dbfile = $dir . '/app.db';
    $init = !file_exists($dbfile);
    $pdo = new PDO('sqlite:'.$dbfile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    if($init) initDB($pdo);
    return $pdo;
}

function initDB($pdo){
    $pdo->exec("CREATE TABLE users(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE,
        password TEXT,
        designation TEXT,
        full_name TEXT
    );");
    $pdo->exec("CREATE TABLE applications(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        filename TEXT,
        description TEXT,
        ulb TEXT,
        created_by INTEGER,
        assigned_to INTEGER,
        status TEXT,
        created_at TEXT
    );");
    // insert default users
    $users = [
        ['dataentry','pass123','Data Entry','Data Entry User'],
        ['director','pass123','Director','Director User'],
        ['officer','pass123','Officer','Officer User'],
        ['add_director','pass123','Additional Director','Add Director'],
        ['asst_director','pass123','Assistant Director','Asst Director'],
        ['finance','pass123','Finance Officer','Finance User'],
    ];
    $stmt = $pdo->prepare('INSERT INTO users(username,password,designation,full_name) VALUES(?,?,?,?)');
    foreach($users as $u){
        $stmt->execute([$u[0], password_hash($u[1], PASSWORD_DEFAULT), $u[2], $u[3]]);
    }
}

function getUserByUsername($pdo, $username){
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function requireLogin(){
    session_start();
    if(empty($_SESSION['user'])) {
        header('Location: index.php'); exit;
    }
    return $_SESSION['user'];
}

function getULBs(){
    // static list
    return ['Almora','Dehradun','Nainital','Roorkee','Haridwar'];
}
