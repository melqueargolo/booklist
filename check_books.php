<?php
$db = new SQLite3('database/database.sqlite');
$r = $db->query('SELECT title, cover FROM books');
while ($row = $r->fetchArray()) {
    echo $row['title'] . ' => ' . $row['cover'] . PHP_EOL;
}