<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_del'])) {
    $idToDelete = $_POST['id_del'];

    foreach ($_SESSION['zapysy'] as $key => $article) {
        if ($article['id'] == $idToDelete) {
            unset($_SESSION['zapysy'][$key]);
            break; 
        }
    }
    
    header("Location: index.php");
    exit();
}
header("Location: index.php");
?>