<?php
require_once 'init.php';

$artistFilter = isset($_GET['artist']) ? $_GET['artist'] : '';
$artistSongs = [];
if ($artistFilter) {
    $stmt = $database->prepare("SELECT * FROM songs WHERE artist = :artist ORDER BY title");
    $stmt->bindValue(':artist', $artistFilter, SQLITE3_TEXT);
    $result = $stmt->execute();
    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        $artistSongs[] = $row;
    }
}

$longestSong = null;
$result = $database->query("SELECT * FROM songs ORDER BY duration DESC LIMIT 1");
if ($song = $result->fetchArray(SQLITE3_ASSOC)) {
    $longestSong = $song;
}

$artists = [];
$result = $database->query("SELECT DISTINCT artist FROM songs ORDER BY artist");
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $artists[] = $row['artist'];
}

$allSongs = [];
$result = $database->query("SELECT * FROM songs ORDER BY id DESC");
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $allSongs[] = $row;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Музыкальная библиотека</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Музыкальная библиотека</h1>
        
        <a href="add.php" class="btn btn-add">Добавить новый трек</a>
        

        <div class="filter-box">
            <h3>Запрос 1: Треки выбранного исполнителя</h3>
            <form method="GET" action="">
                <select name="artist">
                    <option value="">Выберите исполнителя</option>
                    <?php foreach ($artists as $artist): ?>
                        <option value="<?= htmlspecialchars($artist) ?>" <?= $artistFilter == $artist ? 'selected' : '' ?>>
                            <?= htmlspecialchars($artist) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Показать треки</button>
            </form>
            
            <?php if ($artistFilter && !empty($artistSongs)): ?>
                <h4>Треки исполнителя "<?= htmlspecialchars($artistFilter) ?>":</h4>
                <ul>
                    <?php foreach ($artistSongs as $song): ?>
                        <li><?= htmlspecialchars($song['title']) ?> (<?= $song['duration'] ?> сек, рейтинг: <?= $song['rating'] ?>)</li>
                    <?php endforeach; ?>
                </ul>
            <?php elseif ($artistFilter): ?>
                <p>У этого исполнителя нет треков.</p>
            <?php endif; ?>
        </div>
        

        <div class="query-results">
            <h3>Запрос 2: Самый длинный трек</h3>
            <?php if ($longestSong): ?>
                <p>
                    <strong><?= htmlspecialchars($longestSong['title']) ?></strong><br>
                    Исполнитель: <?= htmlspecialchars($longestSong['artist']) ?><br>
                    Длительность: <?= $longestSong['duration'] ?> секунд 
                    (<?= floor($longestSong['duration'] / 60) ?>:<?= str_pad($longestSong['duration'] % 60, 2, '0', STR_PAD_LEFT) ?>)<br>
                    Жанр: <?= htmlspecialchars($longestSong['genre']) ?><br>
                    Рейтинг: <?= $longestSong['rating'] ?>/10
                </p>
            <?php else: ?>
                <p>Нет треков в библиотеке.</p>
            <?php endif; ?>
        </div>
        

        <h2>Все треки</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Исполнитель</th>
                    <th>Жанр</th>
                    <th>Длительность</th>
                    <th>Рейтинг</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($allSongs)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">Нет треков. Добавьте первый трек!</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($allSongs as $song): ?>
                        <tr>
                            <td><?= $song['id'] ?></td>
                            <td><?= htmlspecialchars($song['title']) ?></td>
                            <td><?= htmlspecialchars($song['artist']) ?></td>
                            <td><?= htmlspecialchars($song['genre']) ?></td>
                            <td><?= floor($song['duration'] / 60) ?>:<?= str_pad($song['duration'] % 60, 2, '0', STR_PAD_LEFT) ?></td>
                            <td><?= $song['rating'] ?>/10</td>
                            <td>
                                <a href="view.php?id=<?= $song['id'] ?>" class="btn btn-view">Просмотр</a>
                                <a href="edit.php?id=<?= $song['id'] ?>" class="btn btn-edit">Редактировать</a>
                                <a href="delete.php?id=<?= $song['id'] ?>" class="btn btn-delete" onclick="return confirm('Вы уверены?')">Удалить</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>