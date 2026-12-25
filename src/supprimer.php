<dialog id="addDialog" aria-labelledby="addTitle" open>
    <h2 id="addTitle">Ajouter une formation</h2>

    <form>
        <div class="fields">
            <label class="full" name="intitulé">Intitulé
                <input type="text">
            </label>
            <label class="full" name="description">Description
                <textarea rows="3"></textarea>
            </label>
            <label name="categorie">Catégorie
                <input type="text">
            </label>
            <label name="formateur">Nom du formateur
                <input ype="text">
            </label>
            <label name="niveau">Niveau
                <select>
                    <option value="">Choisir…</option>
                    <option value="Debutant">Débutant</option>
                    <option value="Intermédiaire">Intermédiaire</option>
                    <option value="Avancé">Avancé</option>
                </select>
            </label>
            <label name="duree">Durée (heures)
                <input type="number" min="1">
            </label>
            <label name="prix">Prix (DH)
                <input type="number" min="0" step="0.01">
            </label>
            <label name="debut">Date de début
                <input type="date">
            </label>
            <label name="places">Nombre de places
                <input type="number" min="1">
            </label>
            <label name="statut">Statut
                <select>
                    <option>Disponible</option>
                    <option>Complet</option>
                </select>
            </label>
            <label class="full" name="url">URL de l’image
                <input type="url">
            </label>
        </div>

        <div class="actions">
            <button type="button" class="btn btn-edit">Annuler</button>
            <button type="button" class="btn btn-details">Ajouter</button>
        </div>
    </form>
</dialog>