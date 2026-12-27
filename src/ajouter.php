<?php 
// require_once __DIR__ . '/db.php';
require_once __DIR__ .'/affichage.php';
// require_once __DIR__ .'/index.php';
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $intitule = trim((string)($_POST['intitulé'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $categorie = trim((string)($_POST['categorie'] ?? ''));
    $formateur = trim((string)($_POST['formateur'] ?? ''));
    $niveau = trim((string)($_POST['niveau'] ?? ''));
    $duree_heures = (int)($_POST['duree'] ?? 0);
    $prix = (float)($_POST['prix'] ?? 0);
    $date_debut = trim((string)($_POST['debut'] ?? ''));
    $nombre_places = (int)($_POST['places'] ?? 0);
    $statut = trim((string)($_POST['statut'] ?? ''));
    $url = trim((string)($_POST['url'] ?? ''));
    if ($intitule ==='' || $description === '' || $formateur === ''){
        $error = 'Veuillez remplir tous les champs obligatoires.';
        echo $error;
    }elseif ($duree_heures <= 0) {
        $error = 'La durée doit être supérieure à 0.';
        echo $error;
    } elseif ($nombre_places <= 0) {
        $error = 'Le nombre de places doit être supérieur à 0.';
        echo $error;
    } elseif ($prix < 0) {
        $error = 'Le prix ne peut pas être négatif.';
        echo $error;
    }else{
        $sql = "INSERT INTO formation(
                    intitulee,descr,categorie,Nom_du_formateur,niveau,Duree,prix,date_debut,nombre_places,imag,statut,date_creation)
                VALUES(:intitulee, :descr, :categorie, :Nom_du_formateur, :niveau, :Duree, :prix, :date_debut, :nombre_places, :imag, :statut, CURDATE())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':intitulee' => $intitule,':descr' => $description,':categorie' => $categorie,':Nom_du_formateur' => $formateur,':niveau' => $niveau,':Duree' => $duree_heures,':prix' => $prix,':date_debut' => $date_debut,':nombre_places' => $nombre_places,':imag' => $url,':statut' => $statut]);
        header('Location: /index.php');
        exit;
    }
} 
?>