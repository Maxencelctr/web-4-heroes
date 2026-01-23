<?php
namespace App\Controllers;

use App\Core\Form;
use App\Core\View;
use App\Repository\TypeRepository;
use App\Repository\IncidentRepository;
use App\Repository\VillainProfileRepository;

class IncidentController
{
    /* =======================
       PAGE FORMULAIRE
    ======================= */
    public function show(): string
    {
        //$tt = $this->requireLogin();

        var_dump($this->requireLogin());

        [$typeOptions, $villainOptions] = $this->loadOptions();

        return View::render('pages/incident', [
            'title' => 'Déclaration d’un incident',
            'form'  => $this->buildForm($typeOptions, $villainOptions)->create(),
        ]);
    }

    /* =======================
       SOUMISSION FORMULAIRE
    ======================= */
    public function submit(): string
    {
        $this->requireLogin();
        $userId = (int)$_SESSION['user']['id'];

        [$typeOptions, $villainOptions] = $this->loadOptions();

        $required = ['type_idtype','description','date','pays','city','rue','numrue'];
        if (!Form::validate($_POST, $required)) {
            return View::render('pages/incident', [
                'title' => 'Déclaration d’un incident',
                'form'  => $this->buildForm($typeOptions, $villainOptions)->create(),
                'error' => 'Veuillez remplir tous les champs obligatoires.'
            ]);
        }

        // Date HTML → MySQL DATETIME
        $dateSql = str_replace('T', ' ', $_POST['date']);
        if (strlen($dateSql) === 16) $dateSql .= ':00';

        // Vérifier que la date n'est pas dans le futur
        if (strtotime($dateSql) > time()) {
            return View::render('pages/incident', [
                'title' => 'Déclaration d’un incident',
                'form'  => $this->buildForm($typeOptions, $villainOptions)->create(),
                'error' => 'La date de l’incident ne peut pas être dans le futur.'
            ]);
        }

        // Vilain optionnel → ID = 1 si non choisi
        $villainId = $_POST['villain_profile_id'] ?? null;
        $villainId = ($villainId === '' || $villainId === null) ? 1 : (int)$villainId;

        // Préparer les données de l'incident
        $data = [
            'description' => $_POST['description'],
            'date' => $dateSql,
            'priority' => 'Mid',
            'status' => 'open',
            'pays' => $_POST['pays'],
            'city' => $_POST['city'],
            'rue' => $_POST['rue'],
            'numrue' => (int)$_POST['numrue'],
            'type_idtype' => (int)$_POST['type_idtype'],
            'users_id' => $userId,
            'villain_profile_id' => $villainId
        ];

        $repo = new IncidentRepository();

        // ======================
        // Vérification doublon par lieu
        // ======================
        if ($repo->isDuplicateIncident($data)) {
            return View::render('pages/incident', [
                'title' => 'Déclaration d’un incident',
                'form'  => $this->buildForm($typeOptions, $villainOptions)->create(),
                'error' => 'Un incident a déjà été déclaré par un autre citoyen à ce lieu. Merci de votre participation.'
            ]);
        }

        // Enregistrer l'incident
        if ($repo->save($data)) {
            header('Location: /web-4-heros/incident?success=1');
            exit;
        }

        return View::render('pages/incident', [
            'title' => 'Déclaration d’un incident',
            'form'  => $this->buildForm($typeOptions, $villainOptions)->create(),
            'error' => "Erreur lors de l'enregistrement."
        ]);
    }

    /* =======================
       SÉCURITÉ LOGIN
    ======================= */
    private function requireLogin(): void
    {
        echo "ici";

        if (empty($_SESSION['user']) || empty($_SESSION['user']['id'])) {
            echo "condition";
            header('Location: /web-4-heros/login');
            exit;
        }
    }

    /* =======================
       OPTIONS FORMULAIRE
    ======================= */
    private function loadOptions(): array
    {
        $typeRepo = new TypeRepository();
        $types = $typeRepo->findAll();

        $typeOptions = [];
        foreach ($types as $t) $typeOptions[$t['idtype']] = $t['typecol'];

        $villainRepo = new VillainProfileRepository();
        $villains = $villainRepo->getAllVillains();

        $villainOptions = ['' => '-- Aucun vilain --'];
        foreach ($villains as $v) $villainOptions[$v['id']] = $v['alias'];

        return [$typeOptions, $villainOptions];
    }

    /* =======================
       FORMULAIRE AVEC BOOTSTRAP
    ======================= */
    private function buildForm(array $typeOptions, array $villainOptions): Form
    {
        $form = new Form();
        $ri = $_POST;

        $form->debutForm('POST', '/web-4-heros/incident')

            // Type d'incident
            ->open('mb-3')
            ->ajoutLabelFor('type_idtype', "Type d'incident", ['class' => 'form-label'])
            ->ajoutSelect('type_idtype', $typeOptions, [
                'id' => 'type_idtype',
                'class' => 'form-select',
                'required' => true,
                'value' => $ri['type_idtype'] ?? null,
            ])
            ->close()

            // Vilain (optionnel)
            ->open('mb-3')
            ->ajoutLabelFor('villain_profile_id', "Vilain (optionnel)", ['class' => 'form-label'])
            ->ajoutSelect('villain_profile_id', $villainOptions, [
                'id' => 'villain_profile_id',
                'class' => 'form-select',
                'value' => $ri['villain_profile_id'] ?? '',
            ])
            ->close()

            // Description
            ->open('mb-3')
            ->ajoutLabelFor('description', 'Description', ['class' => 'form-label'])
            ->ajoutInput('text', 'description', [
                'id' => 'description',
                'class' => 'form-control',
                'required' => true,
                'value' => $ri['description'] ?? '',
            ])
            ->close()

            // Date
            ->open('mb-3')
            ->ajoutLabelFor('date', 'Date', ['class' => 'form-label'])
            ->ajoutInput('datetime-local', 'date', [
                'id' => 'date',
                'class' => 'form-control',
                'required' => true,
                'value' => $ri['date'] ?? '',
            ])
            ->close()

            // Adresse avec row/col
            ->row('g-3')
            ->col('col-md-4')
            ->ajoutLabelFor('pays', 'Pays', ['class' => 'form-label'])
            ->ajoutInput('text', 'pays', [
                'id' => 'pays',
                'class' => 'form-control',
                'required' => true,
                'value' => $ri['pays'] ?? ''
            ])
            ->close()
            ->col('col-md-4')
            ->ajoutLabelFor('city', 'Ville', ['class' => 'form-label'])
            ->ajoutInput('text', 'city', [
                'id' => 'city',
                'class' => 'form-control',
                'required' => true,
                'value' => $ri['city'] ?? ''
            ])
            ->close()
            ->col('col-md-4')
            ->ajoutLabelFor('numrue', 'Numéro', ['class' => 'form-label'])
            ->ajoutInput('number', 'numrue', [
                'id' => 'numrue',
                'class' => 'form-control',
                'required' => true,
                'value' => $ri['numrue'] ?? ''
            ])
            ->close()
            ->close() // ferme row

            // Rue
            ->open('mb-3')
            ->ajoutLabelFor('rue', 'Rue', ['class' => 'form-label'])
            ->ajoutInput('text', 'rue', [
                'id' => 'rue',
                'class' => 'form-control',
                'required' => true,
                'value' => $ri['rue'] ?? ''
            ])
            ->close()

            // Bouton centré
            ->open('text-center mt-4')
            ->ajoutBouton('Envoyer', ['class' => 'btn btn-primary px-4'])
            ->close()

            ->finForm();

        return $form;
    }
}
