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

$error = '';
$message = '';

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
        $stmt = $database->prepare("UPDATE songs 
                                    SET title = :title, artist = :artist, genre = :genre, 
                                        duration = :duration, rating = :rating 
                                    WHERE id = :id");
        $stmt->bindValue(':title', $title, SQLITE3_TEXT);
        $stmt->bindValue(':artist', $artist, SQLITE3_TEXT);
        $stmt->bindValue(':genre', $genre, SQLITE3_TEXT);
        $stmt->bindValue(':duration', $duration, SQLITE3_INTEGER);
        $stmt->bindValue(':rating', $rating, SQLITE3_INTEGER);
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        
        if ($stmt->execute()) {
            $message = 'Трек успешно обновлён!';
            header('Location: view.php?id=' . $id);
            exit;
        } else {
            $error = 'Ошибка при обновлении трека';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать трек</title>
    
</head>
<body>
    <div class="container">
        <h1>Редактировать трек</h1>
        
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if ($message): ?>
            <div class="success"><?= $message ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="title">Название трека *</label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars($song['title']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="artist">Исполнитель *</label>
                <input type="text" id="artist" name="artist" value="<?= htmlspecialchars($song['artist']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="genre">Жанр</label>
                <input type="text" id="genre" name="genre" value="<?= htmlspecialchars($song['genre']) ?>">
            </div>
            
            <div class="form-group">
                <label for="duration">Длительность (секунды) *</label>
                <input type="number" id="duration" name="duration" value="<?= $song['duration'] ?>" min="1" required>
            </div>
            
            <div class="form-group">
                <label for="rating">Рейтинг (1-10) *</label>
                <input type="number" id="rating" name="rating" value="<?= $song['rating'] ?>" min="1" max="10" required>
            </div>
            
            <button type="submit">Сохранить изменения</button>
            <a href="view.php?id=<?= $song['id'] ?>" style="margin-left: 10px;">Отмена</a>
        </form>
    </div>
</body>
</html>