const chargement = {};

const recap = {
    volume: document.querySelector('[data-volume-total]'),
    boxNom: document.querySelector('[data-box-nom]'),
    boxPrix: document.querySelector('[data-box-prix]'),
    nbObjets: document.querySelector('[data-nb-objets]'),
    nbObjetsLibelle: document.querySelector('[data-nb-objets-libelle]')
};

function afficherCompteurs() {
    document.querySelectorAll('li[data-id]').forEach(li => {
        const id = li.dataset.id;
        li.querySelector('[data-compteur]').textContent = chargement[id] || 0;
    });
}

function formaterVolume(valeur) {
    return Number(valeur).toLocaleString('fr-FR', { maximumFractionDigits: 2 });
}

function afficherRecap(volume, boxNom, prix) {
    if (!recap.volume) {
        return;
    }

    const totalObjets = Object.values(chargement).reduce((total, quantite) => total + quantite, 0);

    recap.volume.textContent = formaterVolume(volume);
    recap.boxNom.textContent = boxNom;
    recap.boxPrix.textContent = prix;
    recap.nbObjets.textContent = totalObjets;
    recap.nbObjetsLibelle.textContent = totalObjets > 1 ? 'objets' : 'objet';
}

async function mettreAJour() {
    afficherCompteurs();

    const lignes = Object.keys(chargement).map(id => ({
        id: Number(id),
        quantite: chargement[id]
    }));

    document.querySelector('[data-objets]').value = JSON.stringify(lignes);

    if (lignes.length === 0) {
        afficherRecap(0, '-', '-');
        return;
    }

    const reponse = await fetch('/index.php?page=calcul', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ lignes })
    });
    const resultat = await reponse.json();

    afficherRecap(
        resultat.volume,
        resultat.box ? resultat.box.nom : 'Contactez-nous',
        resultat.box ? resultat.box.prix_mensuel : '-'
    );
}

document.querySelectorAll('li[data-id] button').forEach(bouton => {
    bouton.addEventListener('click', () => {
        const id = bouton.closest('li').dataset.id;

        if (bouton.dataset.action === 'ajouter') {
            chargement[id] = (chargement[id] || 0) + 1;
        }

        if (bouton.dataset.action === 'supprimer') {
            if (!chargement[id]) {
                return; 
            }

            chargement[id] = chargement[id] - 1;

            if (chargement[id] === 0) {
                delete chargement[id];
            }
        }

        mettreAJour();
    });
});