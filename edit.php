<?php
require_once 'db.php';

$id = $_GET['id'] ?? null;
$articleToEdit = null;
$keyToEdit = null;

if ($id) {
    foreach ($_SESSION['zapysy'] as $key => $article) {
        if ($article['id'] == $id) {
            $articleToEdit = $article;
            $keyToEdit = $key;
            break;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    foreach ($_SESSION['zapysy'] as $key => $val) {
        if ($val['id'] == $id) {
            $_SESSION['zapysy'][$key]['title'] = $_POST['title'];
            $_SESSION['zapysy'][$key]['text'] = $_POST['text'];
            break;
        }
    }
    header("Location: index.php");
    exit();
}

if (!$articleToEdit) { echo "Запис не знайдено!"; exit(); }
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <title>Редагування</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; }
        button { background: green; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        a { color: #666; margin-left: 15px; text-decoration: none; }
    </style>
</head>
<body>
    <h1>Редагувати запис <?= $articleToEdit['id'] ?></h1>
    
    <form method="POST">
        <input type="hidden" name="id" value="<?= $articleToEdit['id'] ?>">
        
        <label>Назва:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($articleToEdit['title']) ?>">
        
        <label>Текст:</label>
        <textarea name="text" rows="5"><?= htmlspecialchars($articleToEdit['text']) ?></textarea>
        
        <button type="submit">Зберегти зміни</button>
        <a href="index.php">Скасувати</a>
    </form>
</body>
</html>