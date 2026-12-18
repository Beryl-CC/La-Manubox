const chargement = {};

const recap = {
    volume: document.querySelector('[data-volume-total]'),
    boxNom: document.querySelector('[data-box-nom]'),
    capacite: document.querySelector('.recap__nom [data-box-capacite]'),
    capaciteDetail: document.querySelector('[data-box-capacite-detail]'),
    reste: document.querySelector('[data-volume-reste]'),
    detail: document.querySelector('[data-recap-detail]'),
    boxPrix: document.querySelector('[data-box-prix]'),
    nbObjets: document.querySelector('[data-nb-objets]'),
    nbObjetsLibelle: document.querySelector('[data-nb-objets-libelle]'),
    cubesBloc: document.querySelector('[data-cubes-bloc]'),
    cubesGrille: document.querySelector('[data-cubes]'),
    legende: document.querySelector('[data-cubes-legende]')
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

function afficherCubes(volume, capacite) {
    const grille = recap.cubesGrille;
    const nombre = Math.ceil(capacite);
    grille.innerHTML = '';

    for (let i = 0; i < nombre; i++) {
        const cube = document.createElement('span');
        cube.className = 'cube';

        if (volume >= i + 1) {
            cube.classList.add('cube--plein');
        } else if (volume > i) {
            cube.classList.add('cube--partiel');
            const remplissage = Math.min(100, Math.round((volume - i) * 100));
            cube.style.setProperty('--remplissage', `${remplissage}%`);
        }

        grille.appendChild(cube);
    }

    recap.cubesBloc.hidden = nombre === 0;
    grille.setAttribute(
        'aria-label',
        `${formaterVolume(volume)} m³ occupés sur ${formaterVolume(capacite)} m³`
    );
}

function afficherRecap(volume, box) {
    if (!recap.volume) {
        return;
    }

    if (recap.nbObjets) {
        const totalObjets = Object.values(chargement).reduce((total, quantite) => total + quantite, 0);

        recap.nbObjets.textContent = totalObjets;
        recap.nbObjetsLibelle.textContent = totalObjets > 1 ? 'objets' : 'objet';
    }
    recap.volume.textContent = formaterVolume(volume);

    if (!box) {
        recap.boxNom.textContent = Number(volume) > 0 ? 'Contactez-nous' : '-';
        recap.capacite.textContent = '';
        recap.boxPrix.textContent = '-';
        recap.cubesBloc.hidden = true;
        recap.cubesGrille.innerHTML = '';
        recap.cubesGrille.removeAttribute('aria-label');
        recap.detail.hidden = true;
        recap.legende.hidden = true;
        recap.capaciteDetail.textContent = '—';
        recap.reste.textContent = '—';
        return;
    }

    const volumeNombre = Number(volume);
    const capacite = Number(box.capacite_m3);
    const reste = Math.max(0, capacite - volumeNombre);

    recap.boxNom.textContent = box.nom;
    recap.capacite.textContent = `· ${formaterVolume(capacite)} m³`;
    recap.boxPrix.textContent = formaterVolume(box.prix_mensuel);
    recap.capaciteDetail.textContent = formaterVolume(capacite);
    recap.reste.textContent = formaterVolume(reste);
    recap.detail.hidden = false;
    recap.legende.hidden = false;

    afficherCubes(volumeNombre, capacite);
}

async function mettreAJour() {
    afficherCompteurs();

    const lignes = Object.keys(chargement).map(id => ({
        id: Number(id),
        quantite: chargement[id]
    }));

    document.querySelector('[data-objets]').value = JSON.stringify(lignes);

    if (lignes.length === 0) {
        afficherRecap(0, null);
        return;
    }

    const reponse = await fetch('index.php?page=calcul', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ lignes })
    });
    const resultat = await reponse.json();

    afficherRecap(resultat.volume, resultat.box);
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

afficherRecap(0, null);