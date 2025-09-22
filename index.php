<?php
include 'config.php';
$database = new Database();
$db = $database->getConnection();

// Получение всех фильмов
$query = "SELECT * FROM movies ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$movies = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог фильмов</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <div class="header-bar">
            <h1>Каталог фильмов</h1>
            <a href="add.php" class="btn-add">Добавить новый фильм</a>
        </div>

        <!-- Список фильмов -->
        <div class="movies-list">
            <h2>Список фильмов</h2>
            <?php if (count($movies) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Название</th>
                            <th>Режиссер</th>
                            <th>Жанр</th>
                            <th>Статус</th>
                            <th>Дата добавления</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movies as $movie): ?>
                            <tr class="<?= $movie['status'] === 'Просмотрено' ? 'watched' : '' ?>">
                                <td><?= htmlspecialchars($movie['title']) ?></td>
                                <td><?= htmlspecialchars($movie['director']) ?></td>
                                <td><?= htmlspecialchars($movie['genre']) ?></td>
                                <td>
                                    <form action="update_status.php" method="POST" class="status-form">
                                        <input type="hidden" name="id" value="<?= $movie['id'] ?>">
                                        <button type="submit" class="status-btn <?= $movie['status'] === 'Просмотрено' ? 'watched' : '' ?>">
                                            <?= $movie['status'] ?>
                                        </button>
                                    </form>
                                </td>
                                <td><?= date('d.m.Y H:i', strtotime($movie['created_at'])) ?></td>
                                <td class="actions">
                                    <a href="edit.php?id=<?= $movie['id'] ?>" class="btn edit">Редактировать</a>
                                    <form action="delete.php" method="POST" onsubmit="return confirm('Вы уверены?');">
                                        <input type="hidden" name="id" value="<?= $movie['id'] ?>">
                                        <button type="submit" class="btn delete">Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Фильмов пока нет. Добавьте первый!</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>