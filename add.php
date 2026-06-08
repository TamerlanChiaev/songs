<?php
require_once 'init.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $artist = trim($_POST['artist'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $duration = intval($_POST['duration'] ?? 0);
    $rating = intval($_POST['rating'] ?? 0);
    
    if (empty($title) || empty($artist)) {
        $error = 'Название и исполнитель обязательны для заполнения';
    } elseif ($duration <= 0) {
        $error = 'Длительность должна быть положительным числом';
    } elseif ($rating < 1 || $rating > 10) {
        $error = 'Рейтинг должен быть от 1 до 10';
    } else {
        $stmt = $database->prepare("INSERT INTO songs (title, artist, genre, duration, rating) 
                                    VALUES (:title, :artist, :genre, :duration, :rating)");
        $stmt->bindValue(':title', $title, SQLITE3_TEXT);
        $stmt->bindValue(':artist', $artist, SQLITE3_TEXT);
        $stmt->bindValue(':genre', $genre, SQLITE3_TEXT);
        $stmt->bindValue(':duration', $duration, SQLITE3_INTEGER);
        $stmt->bindValue(':rating', $rating, SQLITE3_INTEGER);
        
        if ($stmt->execute()) {
            $message = 'Трек успешно добавлен!';
            header('Location: index.php');
            exit;
        } else {
            $error = 'Ошибка при добавлении трека';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить трек</title>
</head>
<body>
    <div class="container">
        <h1>Добавить новый трек</h1>
        
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if ($message): ?>
            <div class="success"><?= $message ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="title">Название трека *</label>
                <input type="text" id="title" name="title" required>
            </div>
            
            <div class="form-group">
                <label for="artist">Исполнитель *</label>
                <input type="text" id="artist" name="artist" required>
            </div>
            
            <div class="form-group">
                <label for="genre">Жанр</label>
                <input type="text" id="genre" name="genre">
            </div>
            
            <div class="form-group">
                <label for="duration">Длительность (секунды) *</label>
                <input type="number" id="duration" name="duration" min="1" required>
            </div>
            
            <div class="form-group">
                <label for="rating">Рейтинг (1-10) *</label>
                <input type="number" id="rating" name="rating" min="1" max="10" required>
            </div>
            
            <button type="submit">Сохранить трек</button>
            <a href="index.php" style="margin-left: 10px;">Отмена</a>
        </form>
    </div>
</body>
</html>