// const CHAMPS = [
//   ['intitule', 'Intitulé', 'text'],
//   ['description', 'Description', 'textarea'],
//   ['categorie', 'Catégorie', ['Développement Web', 'Design', 'Marketing Digital', 'Data', 'Management']],
//   ['formateur', 'Formateur', 'text'],
//   ['niveau', 'Niveau', ['Débutant', 'Intermédiaire', 'Avancé']],
//   ['duree', 'Durée (heures)', 'number'],
//   ['prix', 'Prix (DH)', 'number'],
//   ['date_debut', 'Date de début', 'date'],
//   ['places', 'Nombre de places', 'number'],
//   ['image', 'Image (URL)', 'url'],
//   ['statut', 'Statut', ['Disponible', 'Complet', 'Annulé']]
// ];
// const $ = id => document.getElementById(id);
// const echapper = v => String(v).replace(/[&<>"']/g, c => `&#${c.charCodeAt(0)};`);

// const exemple = [{ id: 1, intitule: 'PHP & MySQL', description: 'Créer une application web avec PHP, PDO et MySQL.', categorie: 'Développement Web', formateur: 'Salma Idrissi', niveau: 'Intermédiaire', duree: '35', prix: '2500', date_debut: '2027-01-11', places: '15', image: 'https://placehold.co/600x300', statut: 'Disponible', cree_le: '2026-12-22' }];

// let formations = exemple;
// try { formations = JSON.parse(localStorage.getItem('skillhub-v2')) || exemple; } catch (e) {}

// function sauvegarder() {
//   try { localStorage.setItem('skillhub-v2', JSON.stringify(formations)); return true; }
//   catch (e) { return false; }
// }

// function valider(d) {
//   const erreurs = [];
//   for (const [nom, label, type] of CHAMPS) {
//     if (!d[nom]) erreurs.push(`${label} : champ obligatoire.`);
//     else if (Array.isArray(type) && !type.includes(d[nom])) erreurs.push(`${label} : valeur non autorisée.`);
//   }
//   const entier = v => Number.isInteger(Number(v)) && Number(v) > 0;
//   if (d.duree && !entier(d.duree)) erreurs.push('Durée : entier strictement positif.');
//   if (d.places && !entier(d.places)) erreurs.push('Nombre de places : entier strictement positif.');
//   if (d.prix && !(Number(d.prix) >= 0)) erreurs.push('Prix : nombre positif ou nul.');
//   if (d.image && !/^https?:\/\/[^\s/]+\S*$/i.test(d.image)) erreurs.push('Image : URL HTTP ou HTTPS valide.');
//   return erreurs;
// }

// const annoncer = t => $('message').textContent = t;
// const options = i => CHAMPS.find(c => c[0] === i)[2];
// for (const n of ['categorie', 'niveau', 'statut']) {
//   $('f-' + n).innerHTML = `<option value="">${n === 'categorie' ? 'Toutes les catégories' : n === 'niveau' ? 'Tous les niveaux' : 'Tous les statuts'}</option>` + options(n).map(o => `<option>${o}</option>`).join('');
// }

// function afficher() {
//   const total = formations.length;
//   const moyenne = total ? formations.reduce((s, f) => s + Number(f.prix), 0) / total : 0;
//   $('stats').innerHTML = [
//     ['Formations', total],
//     ['Disponibles', formations.filter(f => f.statut === 'Disponible').length],
//     ['Prix moyen (DH)', Math.round(moyenne)],
//     ['Places au total', formations.reduce((s, f) => s + Number(f.places), 0)]
//   ].map(([l, v]) => `<li>${l}<b>${v}</b></li>`).join('');

//   const texte = $('recherche').value.trim().toLowerCase();
//   const tri = $('tri').value;
//   const resultat = formations.filter(f => f.intitule.toLowerCase().includes(texte) &&
//     ['categorie', 'niveau', 'statut'].every(n => !$('f-' + n).value || f[n] === $('f-' + n).value));
//   if (tri) resultat.sort((a, b) => tri === 'date_debut' ? a[tri].localeCompare(b[tri]) : a[tri] - b[tri]);

//   $('vide').hidden = resultat.length > 0;
//   $('vide').textContent = total ? 'Aucune formation ne correspond à votre recherche.' : 'Aucune formation pour le moment.';
//   $('liste').innerHTML = resultat.map(f => `<article>
//     <img src="${echapper(f.image)}" alt="">
//     <div><small>${echapper(f.categorie)} · ${echapper(f.statut)}</small>
//       <h2>${echapper(f.intitule)}</h2>
//       <p>${echapper(f.formateur)} · ${echapper(f.niveau)}<br>${echapper(f.duree)} h · <b>${echapper(f.prix)} DH</b></p>
//       <p class="actions">${['details', 'modifier', 'supprimer'].map((a, i) => `<button class="${['', 'clair', 'danger'][i]}" data-action="${a}" data-id="${f.id}">${['Détails', 'Modifier', 'Supprimer'][i]}</button>`).join('')}</p>
//     </div></article>`).join('');
// }

// function ouvrir(html) {
//   $('fiche').innerHTML = html;
//   $('fiche').showModal();
// }
// const fermer = '<button type="button" class="clair" data-action="fermer">Fermer</button>';

// function formulaire(f) {
//   ouvrir(`<h2>${f ? 'Modifier' : 'Ajouter'} une formation</h2><div id="erreurs" class="erreur" role="alert"></div>
//   <form id="formulaire" novalidate data-id="${f ? f.id : ''}">${CHAMPS.map(([n, l, t]) => {
//     const v = echapper(f ? f[n] : '');
//     const champ = Array.isArray(t) ? `<select name="${n}"><option value="">Choisir</option>${t.map(o => `<option${f && f[n] === o ? ' selected' : ''}>${o}</option>`).join('')}</select>`
//       : t === 'textarea' ? `<textarea name="${n}">${v}</textarea>`
//       : `<input name="${n}" type="${t}" value="${v}">`;
//     return `<label>${l}${champ}</label>`;
//   }).join('')}<button>Enregistrer</button> ${fermer}</form>`);
// }

// $('ajouter').onclick = () => formulaire();
// document.querySelector('.filtres').addEventListener('input', afficher);

// document.addEventListener('click', e => {
//   const b = e.target.closest('[data-action]');
//   if (!b) return;
//   const action = b.dataset.action;
//   const f = formations.find(x => x.id === Number(b.dataset.id));
//   if (action === 'fermer') return $('fiche').close();
//   annoncer('');
//   if (!f) return annoncer('Cette formation n’existe pas.');
//   if (action === 'modifier') formulaire(f);
//   if (action === 'details') ouvrir(`<h2>${echapper(f.intitule)}</h2><dl>${CHAMPS.slice(1).filter(c => c[0] !== 'image').map(([n, l]) => `<dt>${l}</dt><dd>${echapper(f[n])}</dd>`).join('')}<dt>Créée le</dt><dd>${echapper(f.cree_le)}</dd></dl>${fermer}`);
//   if (action === 'supprimer') ouvrir(`<p>Supprimer « ${echapper(f.intitule)} » ?</p><button class="danger" data-action="confirmer" data-id="${f.id}">Supprimer</button> ${fermer}`);
//   if (action === 'confirmer') {
//     formations = formations.filter(x => x !== f);
//     sauvegarder();
//     $('fiche').close();
//     afficher();
//     annoncer('Formation supprimée.');
//   }
// });

// document.addEventListener('submit', e => {
//   e.preventDefault();
//   const form = e.target;
//   const d = Object.fromEntries(CHAMPS.map(([n]) => [n, form.elements[n].value.trim()]));
//   const erreurs = valider(d);
//   $('erreurs').innerHTML = erreurs.map(echapper).join('<br>');
//   if (erreurs.length) return $('erreurs').scrollIntoView?.();
//   const id = Number(form.dataset.id);
//   if (id) Object.assign(formations.find(x => x.id === id), d);
//   else formations.push({ ...d, id: Date.now(), cree_le: new Date().toISOString().slice(0, 10) });
//   const ok = sauvegarder();
//   $('fiche').close();
//   afficher();
//   annoncer((id ? 'Formation modifiée.' : 'Formation ajoutée.') + (ok ? '' : ' Non conservée après rechargement.'));
// });

// afficher();

const btnajout = document.getElementById("btnajout")
const fiche = document.getElementById("fiche")
const cancelbtn = document.getElementById("cancelbtn")
const detail = document.getElementById("detail")
const descr = document.getElementById("descr")

let descrbool = false

cancelbtn.addEventListener("click",()=>{
  fiche.close()
})
btnajout.addEventListener("click",(e)=>{
  e.preventDefault()
  fiche.showModal()
})
detail.addEventListener("click",()=>{
  if(descrbool == false){
    descr.removeAttribute("hidden")
    descrbool = true
  }else if(descrbool == true){
    descr.setAttribute("hidden","true")
    descrbool = false
  }
})