<?php
include 'config.php';

if ($_POST) {
    $database = new Database();
    $db = $database->getConnection();

    $query = "DELETE FROM movies WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $_POST['id']);

    if ($stmt->execute()) {
        header("Location: index.php?message=Фильм удален");
    } else {
        header("Location: index.php?error=Ошибка при удалении");
    }
}
