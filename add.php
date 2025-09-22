<?php
include 'config.php';
$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $director = trim($_POST['director']);
    $genre = trim($_POST['genre']);

    $query = "INSERT INTO movies (title, director, genre) VALUES (:title, :director, :genre)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':director', $director);
    $stmt->bindParam(':genre', $genre);

    if ($stmt->execute()) {
        header("Location: index.php?message=Фильм добавлен");
        exit;
    } else {
        $error = "Ошибка при добавлении фильма";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить фильм</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 450px;
            margin: 80px auto;
            padding: 30px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h1 {
            font-size: 24px;
            margin-bottom: 25px;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        input {
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            transition: all 0.2s ease-in-out;
        }

        input:focus {
            border-color: #4a90e2;
            box-shadow: 0 0 6px rgba(74, 144, 226, 0.3);
        }

        .btn-add {
            padding: 12px;
            font-size: 16px;
            font-weight: bold;
            background: #4a90e2;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-add:hover {
            background: #357ab8;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            color: #4a90e2;
            text-decoration: none;
            transition: 0.3s;
        }

        a:hover {
            text-decoration: underline;
        }

        p {
            margin-top: 10px;
            font-size: 14px;
        }

        p[style] {
            color: #e74c3c !important;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Добавить новый фильм</h1>

        <?php if (!empty($error)): ?>
            <p><?= $error ?></p>
        <?php endif; ?>

        <form action="add.php" method="POST">
            <input type="text" name="title" placeholder="Название фильма" required>
            <input type="text" name="director" placeholder="Режиссер" required>
            <input type="text" name="genre" placeholder="Жанр" required>
            <button type="submit" class="btn-add">Сохранить</button>
        </form>

        <a href="index.php">← Назад к списку</a>
    </div>
</body>

</html>