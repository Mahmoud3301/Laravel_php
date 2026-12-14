<?php

$db = new PDO("sqlite:" . __DIR__ . "/database/database.sqlite");

$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$dump = "PRAGMA foreign_keys=OFF;\nBEGIN TRANSACTION;\n\n";

$tables = $db->query("
    SELECT name, sql
    FROM sqlite_master
    WHERE type = 'table'
    AND name NOT LIKE 'sqlite_%'
")->fetchAll();

foreach ($tables as $table) {

    $name = $table['name'];

    $dump .= "DROP TABLE IF EXISTS \"$name\";\n";
    $dump .= $table['sql'] . ";\n\n";

    $rows = $db->query("SELECT * FROM \"$name\"");

    foreach ($rows as $row) {

        $values = array_map(function ($value) use ($db) {

            if ($value === null) {
                return "NULL";
            }

            return $db->quote($value);

        }, array_values($row));

        $dump .= "INSERT INTO \"$name\" VALUES ("
            . implode(", ", $values)
            . ");\n";
    }

    $dump .= "\n";
}

$dump .= "COMMIT;\n";

file_put_contents(__DIR__ . "/database_dump.sql", $dump);

echo "Database dump created successfully!\n";
echo "Location: " . __DIR__ . "/database_dump.sql";
