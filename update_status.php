<?php
include 'config.php';

if ($_POST) {
    $database = new Database();
    $db = $database->getConnection();

    // Получаем текущий статус
    $query = "SELECT status FROM movies WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $_POST['id']);
    $stmt->execute();
    $current_status = $stmt->fetchColumn();

    // Меняем статус на противоположный
    $new_status = ($current_status === 'Просмотрен') ? 'Не просмотрен' : 'Просмотрен';

    $query = "UPDATE movies SET status = :status WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':status', $new_status);
    $stmt->bindParam(':id', $_POST['id']);

    $stmt->execute();
}

header("Location: index.php");
