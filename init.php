<?php
$database = new SQLite3('songs.db');

$query = "CREATE TABLE IF NOT EXISTS songs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    artist TEXT NOT NULL,
    genre TEXT,
    duration INTEGER,
    rating INTEGER
)";

$database->exec($query);
?>