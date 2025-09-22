<?php
include 'config.php';

$database = new Database();
$db = $database->getConnection();

// Получение данных фильма для редактирования
if (isset($_GET['id'])) {
    $query = "SELECT * FROM movies WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $_GET['id']);
    $stmt->execute();
    $movie = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Обновление данных
if ($_POST) {
    $query = "UPDATE movies SET title = :title, director = :director, genre = :genre WHERE id = :id";
    $stmt = $db->prepare($query);

    $stmt->bindParam(':title', $_POST['title']);
    $stmt->bindParam(':director', $_POST['director']);
    $stmt->bindParam(':genre', $_POST['genre']);
    $stmt->bindParam(':id', $_POST['id']);

    if ($stmt->execute()) {
        header("Location: index.php?message=Фильм обновлен");
    } else {
        header("Location: index.php?error=Ошибка при обновлении");
    }
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Редактировать фильм</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Редактировать фильм</h1>
        <form method="POST" style="background: white;">
            <input type="hidden" name="id" value="<?php echo $movie['id']; ?>">

            <div class="form-group">
                <label>Название:</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($movie['title']); ?>" required>
            </div>

            <div class="form-group">
                <label>Режиссер:</label>
                <input type="text" name="director" value="<?php echo htmlspecialchars($movie['director']); ?>" required>
            </div>

            <div class="form-group">
                <label>Жанр:</label>
                <input type="text" name="genre" value="<?php echo htmlspecialchars($movie['genre']); ?>" required>
            </div>

            <button type="submit" class="btn save">Сохранить изменения</button>
            <a href="index.php" class="btn cancel">Отмена</a>
        </form>
    </div>
</body>

</html>