<?php require_once __DIR__ . './affichage.php';
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $intitule = trim((string)($_POST['titre'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $categorie = trim((string)($_POST['categorie'] ?? ''));
    $formateur = trim((string)($_POST['formateur'] ?? ''));
    $niveau = trim((string)($_POST['niveau'] ?? ''));
    $duree_heures = (int)($_POST['duree_heures'] ?? 0);
    $prix = (float)($_POST['prix_dh'] ?? 0);
    $date_debut = trim((string)($_POST['date_debut'] ?? ''));
    $nombre_places = (int)($_POST['nombre_places'] ?? 0);
    $statut = trim((string)($_POST['statut'] ?? ''));
    $url = trim((string)($_POST['url'] ?? ''));
    if ($intitule ==='' || $description === '' || $formateur === ''){
        $error = 'Veuillez remplir tous les champs obligatoires.';
    }elseif ($duree_heures <= 0) {
        $error = 'La durée doit être supérieure à 0.';
    } elseif ($nombre_places <= 0) {
        $error = 'Le nombre de places doit être supérieur à 0.';
    } elseif ($prix < 0) {
        $error = 'Le prix ne peut pas être négatif.';
    }else{
        $sql = "INSERT INTO formations(
            intitulee,descr,categorie,Nom_du_formateur,niveau,Duree,prix,date_debut,nombre_places,imag,statut)
            VALUES(:intitule, :description, :categorie, :formateur, :niveau, :duree_heures, :prix, :date_debut, :nombre_places, :statut, :image_url)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':intitule' => $intitule,':description' => $description,':categorie' => $categorie,':formateur' => $formateur,':niveau' => $niveau,':duree_heures' => $duree_heures,':prix' => $prix,':date_debut' => $date_debut,':nombre_places' => $nombre_places,':statut' => $statut,':image_url' => $url,]);
        header('Location: index.php');
        exit;
    }
} 
?>