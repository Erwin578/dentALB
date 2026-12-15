<?php

function dentalb_database(): PDO
{
    static $database = null;

    if ($database === null) {
        $dataDirectory = __DIR__ . "/data";
        if (!is_dir($dataDirectory)) {
            mkdir($dataDirectory, 0755, true);
        }

        $database = new PDO("sqlite:" . $dataDirectory . "/dentalb.sqlite", null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);

        $database->exec(
            "CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                emri TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE COLLATE NOCASE,
                telefoni TEXT NOT NULL,
                password TEXT NOT NULL,
                created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS appointments (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NOT NULL,
                shërbimi TEXT NOT NULL,
                data TEXT NOT NULL,
                ora TEXT NOT NULL,
                shënime TEXT NOT NULL DEFAULT '',
                created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                UNIQUE(data, ora)
            );"
        );
    }

    return $database;
}
