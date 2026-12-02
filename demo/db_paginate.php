<?php
require_once "../vendor/autoload.php";

use Fize\Database\DbSingleton;

$config = [
    'host'     => 'localhost',
    'user'     => 'root',
    'password' => '123456',
    'dbname'   => 'gm_test'
];

new DbSingleton('mysql', $config);

//使用 paginate() 方法取得分页所需的所有参数

list($count, $rows, $page) = DbSingleton::table('user')->where(['sex' => 1])->field(['id', 'name'])->paginate(2, 3);
var_dump($count);
var_dump($page);
var_dump($rows);
var_dump(DbSingleton::getLastSql(true));
