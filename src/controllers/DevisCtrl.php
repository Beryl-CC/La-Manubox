<?php

namespace Box\controllers;

use Box\Models\Devis;
use Box\Utils\ViewsUtil;

class DevisCtrl
{
    private Devis $devisModel;

    public function __construct()
    {
        $this->devisModel = new Devis();
    }

    public function devisConfirmCtrl()
    {
        if (!isset($_POST['csrf']) || !isset($_SESSION['csrf'])) {
            http_response_code(403);
            die('Requête invalide.');
        }

        if (!hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
            http_response_code(403);
            die('Requête invalide.');
        }

        $nom = '';
        if (isset($_POST['nom'])) {
            $nom = trim($_POST['nom']);
        }

        $email = '';
        if (isset($_POST['email'])) {
            $email = trim($_POST['email']);
        }

        $telephone = '';
        if (isset($_POST['telephone'])) {
            $telephone = trim($_POST['telephone']);
        }

        $dateDebut = '';
        if (isset($_POST['date_debut'])) {
            $dateDebut = $_POST['date_debut'];
        }

        $dureeMois = '';
        if (isset($_POST['duree_mois'])) {
            $dureeMois = $_POST['duree_mois'];
        }

        $objetsJson = '[]';
        if (isset($_POST['objets'])) {
            $objetsJson = $_POST['objets'];
        }

        if ($nom === '') {
            die('Le nom est obligatoire.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            die("L'email n'est pas valide.");
        }

        if ($dateDebut < date('Y-m-d')) {
            die('La date de début est invalide ou dans le passé.');
        }

        if ($dureeMois < 1 || $dureeMois > 60) {
            die('La durée doit être comprise entre 1 et 60 mois.');
        }

        $lignes = json_decode($objetsJson, true);

        if (!is_array($lignes) || count($lignes) === 0) {
            die('Ajoutez au moins un objet.');
        }

        $client = [
            'nom'        => $nom,
            'email'      => $email,
            'telephone'  => $telephone,
            'date_debut' => $dateDebut,
            'duree_mois' => (int) $dureeMois,
        ];

        $devisId = $this->devisModel->creerDevis($client, $lignes);

        header('Location: index.php?page=merci&id=' . $devisId);
        exit;
    }

    public function merciCtrl()
    {
        if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
            http_response_code(400);
            die('Identifiant de devis invalide.');
        }

        $id = (int) $_GET['id'];

        $devis = $this->devisModel->getDevisId($id);
        $lignes = $this->devisModel->getLignesDevis($id);

        ViewsUtil::renderView('devis/merci', compact('devis', 'lignes'));
    }
}