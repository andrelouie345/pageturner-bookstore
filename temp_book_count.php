<?php

$db = new SQLite3(__DIR__ . '/database/database.sqlite');
echo $db->querySingle('select count(*) from books') . "\n";
