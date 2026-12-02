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

$result = DbSingleton::table('user')->where(['id' => 73])->delete();
var_dump($result);
var_dump(DbSingleton::getLastSql(true));
