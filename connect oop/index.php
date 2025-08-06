<?php

include("classes/DB.php");
include("classes/Users.php"); // pastikan kamu punya file ini

$db = new DB("localhost", "root", "", "bloggram");
$conn = $db->connect();

$user = new Users($conn); // buat objek dari class User, bukan dari variable

// ambil semua data user
var_dump($user->getAll());

// ambil user berdasarkan id
var_dump($user->getById(3));

?>
