const chargement = {}; // { id: quantité }

document.querySelectorAll('li[data-id] button').forEach(bouton => {
    bouton.addEventListener('click', async () => {
        const id = bouton.closest('li').dataset.id;
        chargement[id] = (chargement[id] || 0) + 1;

        const lignes = Object.keys(chargement).map(id => ({
            id: Number(id),
            quantite: chargement[id]
        }));

        document.querySelector('[data-objets]').value = JSON.stringify(lignes);

        const reponse = await fetch('/index.php?page=calcul', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ lignes })
        });
        const resultat = await reponse.json();

        document.querySelector('[data-volume-total]').textContent = resultat.volume;
        document.querySelector('[data-box-nom]').textContent = resultat.box ? resultat.box.nom : 'Contactez-nous';
        document.querySelector('[data-box-prix]').textContent = resultat.box ? resultat.box.prix_mensuel : '-';
    });
});