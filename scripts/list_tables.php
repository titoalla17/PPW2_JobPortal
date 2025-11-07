<?php
$dbPath = __DIR__ . '/../database/database.sqlite';
if (!file_exists($dbPath)) {
    echo "SQLite DB not found: $dbPath" . PHP_EOL;
    exit(1);
}
$db = new SQLite3($dbPath);
$res = $db->query("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name");
while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
    echo $row['name'] . PHP_EOL;
}

echo '---users schema---' . PHP_EOL;
$info = $db->query("PRAGMA table_info('users')");
if (!$info) {
    echo "No users table found." . PHP_EOL;
    exit(0);
}
while ($r = $info->fetchArray(SQLITE3_ASSOC)) {
    echo implode(' | ', [
        $r['cid'],
        $r['name'],
        $r['type'],
        $r['notnull'],
        $r['dflt_value'],
        $r['pk']
    ]) . PHP_EOL;
}
