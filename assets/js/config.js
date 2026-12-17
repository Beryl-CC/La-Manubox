const chargement = {};

function afficherCompteurs() {
    document.querySelectorAll('li[data-id]').forEach(li => {
        const id = li.dataset.id;
        li.querySelector('[data-compteur]').textContent = chargement[id] || 0;
    });
}

async function mettreAJour() {
    afficherCompteurs();

    const lignes = Object.keys(chargement).map(id => ({
        id: Number(id),
        quantite: chargement[id]
    }));

    document.querySelector('[data-objets]').value = JSON.stringify(lignes);

    if (lignes.length === 0) {
        document.querySelector('[data-volume-total]').textContent = '0';
        document.querySelector('[data-box-nom]').textContent = '-';
        document.querySelector('[data-box-prix]').textContent = '-';
        return;
    }

    const reponse = await fetch('/index.php?page=calcul', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ lignes })
    });
    const resultat = await reponse.json();

    document.querySelector('[data-volume-total]').textContent = resultat.volume;
    document.querySelector('[data-box-nom]').textContent = resultat.box ? resultat.box.nom : 'Contactez-nous';
    document.querySelector('[data-box-prix]').textContent = resultat.box ? resultat.box.prix_mensuel : '-';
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