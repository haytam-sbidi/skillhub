<?php
require_once "./db.php";

$stm = $pdo->query("SELECT * FROM formation;");

$formations = $stm->fetchAll(PDO::FETCH_ASSOC);
?>