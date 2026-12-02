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

$data = [
    'name' => '梁燕萍',
    'sex'  => ['`sex` + 110']  //原样SQL语句
];
$result = DbSingleton::table('user')->where(['id' => 75])->update($data);
var_dump($result);
var_dump(DbSingleton::getLastSql(true));
