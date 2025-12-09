<?php
require_once 'db.php';

if (isset($_GET['reset'])) {
    unset($_SESSION['zapysy']);
    header("Location: index.php");
    exit();
}

$articles = $_SESSION['zapysy'];

$search = $_GET['search'] ?? '';
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Панель керування</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; max-width: 900px; margin: 20px auto; background: #f9f9f9; }
        .controls { background: white; padding: 20px; border-radius: 8px; display: flex; gap: 10px; margin-bottom: 20px;}
        input[type="text"] { flex-grow: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
        button { padding: 10px 20px; cursor: pointer; border: none; border-radius: 4px; color: white; }
        .btn-search { background: #007bff; }
        .reset-btn { background: #6c757d; text-decoration: none; padding: 10px 20px; color: white; border-radius: 4px; display: inline-block; }
        
        .grid { display: grid; grid-template-columns: 1fr; gap: 15px; }
        .card { background: white; padding: 20px; }
        .card h3 { margin-top: 0; color: #333; display: flex; justify-content: space-between; }
        .meta { font-size: 0.9em; color: #666; margin-bottom: 10px; }
        .cat { background: #eee; padding: 2px 6px; border-radius: 4px; font-size: 0.8em; }
        .highlight { background-color: #ffeeba; }
        
        .actions { margin-top: 15px; display: flex; gap: 10px; }
        .btn-edit { background: #ffc107; color: #333; text-decoration: none; padding: 5px 15px; border-radius: 4px; font-size: 0.9em; }
        .btn-del { background: #dc3545; color: white; padding: 8px 15px; font-size: 0.9em; }
        .btn-del:hover { background: #c82333; }
    </style>
</head>
<body>

    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>Записи</h1>
        <a href="index.php?reset=1" class="reset-btn">Відновити всі записи</a>
    </div>

    <div class="controls">
        <form method="GET" style="display:flex; width:100%; gap:10px;">
            <input type="text" name="search" placeholder="Пошук..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn-search">Знайти</button>
        </form>
    </div>

    <div class="grid">
        <?php foreach ($articles as $index => $item): ?>
            <?php 
                if ($search && stripos($item['title'], $search) === false && stripos($item['text'], $search) === false) {
                    continue;
                }

                $displayTitle = ucfirst($item['title']);
                $displayCat = strtoupper($item['cat']);
                $displayDate = date('d.m.Y', strtotime($item['date']));
                
                $displayText = $item['text'];
                if ($search) {
                    $displayTitle = str_ireplace($search, '<span class="highlight">'.$search.'</span>', $displayTitle);
                    $displayText = str_ireplace($search, '<span class="highlight">'.$search.'</span>', $displayText);
                }
            ?>

            <div class="card">
                <div class="meta">
                    <span class="cat"><?= $displayCat ?></span> | <?= $displayDate ?>
                </div>
                
                <h3>
                    <?= $displayTitle ?>
                    <small style="font-weight:normal; font-size:0.6em; color:#999;">ID: <?= $item['id'] ?></small>
                </h3>
                
                <p><?= $displayText ?></p>

                <div class="actions">
                    <a href="edit.php?id=<?= $item['id'] ?>" class="btn-edit">Редагувати</a>

                    <form action="delete.php" method="POST">
                        <input type="hidden" name="id_del" value="<?= $item['id'] ?>">
                        <button type="submit" class="btn-del" onclick="return confirm('Видалити запис?');">
                            Видалити
                        </button>
                    </form>
                </div>
            </div>

        <?php endforeach; ?>
        
        <?php if (empty($articles)): ?>
            <p style="text-align:center; color: #777;">Список порожній. Натисніть "Відновити всі записи".</p>
        <?php endif; ?>
    </div>

</body>
</html>