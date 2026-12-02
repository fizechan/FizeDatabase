<?php
require_once "../vendor/autoload.php";

use Fize\Database\DbSingleton;

//设置默认连接
$config = [
    'host'     => 'localhost',
    'user'     => 'root',
    'password' => '123456',
    'dbname'   => 'gm_test'
];

new DbSingleton('mysql', $config);

$data = [
    'name'     => "!乱/七\八'糟\"的*字?符%串`一#大@堆(123",
    'add_time' => time()
];
$rst = DbSingleton::table('user')->insert($data);
var_dump($rst);  //受影响行数(1)
echo "<br/>";
$sql = DbSingleton::getLastSql(true);
print_r($sql);


$id = DbSingleton::table('user')->insertGetId($data);
var_dump($id);  //自增ID或则序列号
