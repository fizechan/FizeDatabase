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

$map2 = [
    'name' => ['LIKE', '陈峰展%']
];
$list = DbSingleton::table('user')->where($map2)->limit(2)->select();
echo DbSingleton::getLastSql();
echo "<br/>";
var_dump($list);
