<?php

class Database{
public static function connect(){
$db = new PDO('mysql:host=localhost;dbname=online_store;charset=utf8','root','');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
return $db;
}
}