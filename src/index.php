

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SkillHub - Gestion des formations</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <strong>SkillHub</strong>
  <!-- <button id="ajouter">+ Ajouter une formation</button> -->
  <form action="index.php">
    <input type="hidden" name="id">
    <button id="btnajout" type="submit" >+ Ajouter une formation</button>
  </form>
</header>
<main>
  <h1>Catalogue des formations</h1>
  <ul id="stats"></ul>
  <div class="filtres">
    <input id="recherche" type="search" placeholder="Rechercher un intitulé" aria-label="Rechercher">
    <select id="f-categorie" aria-label="Catégorie"></select>
    <select id="f-niveau" aria-label="Niveau"></select>
    <select id="f-statut" aria-label="Statut"></select>
    <select id="tri" aria-label="Trier par"><option value="">Trier par</option><option value="prix">Prix</option><option value="duree">Durée</option><option value="date_debut">Date de début</option></select>
  </div>
  <p id="message" role="status"></p>
  <p id="vide" hidden></p>
  <div id="liste">
    <?php require_once "./affichage.php";
    foreach($formations as $f):
    ?>
    <article class="card">
    <img src="<?= htmlspecialchars($f['imag']) ?>">

    <div class="card-body">
        <p class="meta"><?= htmlspecialchars($f['categorie']) ?> · <?= htmlspecialchars($f['statut']) ?></p>

        <h2><?= htmlspecialchars($f['intitulee']) ?></h2>

        <p class="infos">
            <?= htmlspecialchars($f['Nom_du_formateur']) ?> · <?= htmlspecialchars($f['niveau']) ?><br>
            <?= htmlspecialchars($f['Duree']) ?> h ·
            <strong><?= number_format((float) $f['prix'], 0, ',', ' ') ?> DH</strong>
        </p>

        <p id="descr" class="infos" hidden><?= htmlspecialchars($f['descr']) ?></p>

        <div class="actions">
            <a id="detail" class="btn btn-details">Détails</a>
            <a class="btn btn-edit" href="modifier.php?id=<?= (int) $f['id'] ?>">Modifier</a>

            <form action="supprimer.php" method="post">
                <input type="hidden" name="id" value="<?= (int) $f['id'] ?>">
                <button name="delete_id" class="btn btn-delete" type="submit" value="<?= htmlspecialchars($f['id']) ?>">Supprimer</button>
            </form>
        </div>
    </div>
</article>
<?php endforeach; ?>
  </div>
</main>
<dialog id="fiche">
    <h2 id="addTitle">Ajouter une formation</h2>

    <form action="./ajouter.php" method="POST">
        <div class="fields">
            <label class="full">Intitulé
                <input type="text" name="intitulé">
            </label>
            <label class="full">Description
                <textarea rows="3" name="description"></textarea>
            </label>
            <label>Catégorie
                <input type="text" name="categorie">
            </label>
            <label>Nom du formateur
                <input type="text" name="formateur">
            </label>
            <label>Niveau
                <select name="niveau">
                    <option value="">Choisir…</option>
                    <option value="Debutant">Débutant</option>
                    <option value="Intermediaire">Intermédiaire</option>
                    <option value="Avance">Avancé</option>
                </select>
            </label>
            <label>Durée (heures)
                <input name="duree" type="number" min="1">
            </label>
            <label>Prix (DH)
                <input name="prix" type="number" min="0" step="0.01">
            </label>
            <label>Date de début
                <input name="debut" type="date">
            </label>
            <label>Nombre de places
                <input name="places" type="number" min="1">
            </label>
            <label>Statut
                <select name="statut">
                    <option value="Disponible">Disponible</option>
                    <option value="Complet">Complet</option>
                </select>
            </label>
            <label class="full">URL de l’image
                <input name="url" type="url">
            </label>
        </div>

        <div class="actions">
            <button id="cancelbtn" type="button" class="btn btn-edit">Annuler</button>
            <button type="submit" class="btn btn-details">Ajouter</button>
        </div>
    </form>
</dialog>
<script type="module" src="script.js"></script>
</body>
</html>
