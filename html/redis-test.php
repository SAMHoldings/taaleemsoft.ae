<?php
$redis = new Redis();
$redis->connect('127.0.0.1', 6379);

// If password enabled:
// $redis->auth('StrongPasswordHere');

$redis->set("test_key", "Redis is working!");
echo $redis->get("test_key");
