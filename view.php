<?php
require_once 'init.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$stmt = $database->prepare("SELECT * FROM songs WHERE id = :id");
$stmt->bindValue(':id', $id, SQLITE3_INTEGER);
$result = $stmt->execute();
$song = $result->fetchArray(SQLITE3_ASSOC);

if (!$song) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($song['title']) ?> - Детали</title>
</head>
<body>
    <div class="container">
        <h1>Детали трека</h1>
        
        <div class="song-details">
            <div class="detail">
                <span class="label">ID:</span>
                <span><?= $song['id'] ?></span>
            </div>
            
            <div class="detail">
                <span class="label">Название:</span>
                <span><?= htmlspecialchars($song['title']) ?></span>
            </div>
            
            <div class="detail">
                <span class="label">Исполнитель:</span>
                <span><?= htmlspecialchars($song['artist']) ?></span>
            </div>
            
            <div class="detail">
                <span class="label">Жанр:</span>
                <span><?= htmlspecialchars($song['genre'] ?: 'Не указан') ?></span>
            </div>
            
            <div class="detail">
                <span class="label">Длительность:</span>
                <span><?= floor($song['duration'] / 60) ?>:<?= str_pad($song['duration'] % 60, 2, '0', STR_PAD_LEFT) ?></span>
                <span style="color: #666;"> (<?= $song['duration'] ?> секунд)</span>
            </div>
            
            <div class="detail">
                <span class="label">Рейтинг:</span>
                <span class="rating"><?= str_repeat('★', $song['rating']) ?><?= str_repeat('☆', 10 - $song['rating']) ?></span>
                <span> (<?= $song['rating'] ?>/10)</span>
            </div>
        </div>
        
        <div class="actions">
            <a href="edit.php?id=<?= $song['id'] ?>" class="btn btn-edit">✏️ Редактировать</a>
            <a href="index.php" class="btn btn-back">← Назад к списку</a>
        </div>
    </div>
</body>
</html>