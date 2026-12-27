<?php
require_once __DIR__ .'/affichage.php';
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $id = (int)($_POST['delete_id']) ?? -1;
    if($id < 0){
        header('Location: /index.php');
        $error = 'invalid id input';
        echo $error;
        exit;
    }else{
        $sql = "DELETE FROM formation WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt -> execute([':id'=> $id]);
        header('Location: /index.php');
        exit;
    }
};