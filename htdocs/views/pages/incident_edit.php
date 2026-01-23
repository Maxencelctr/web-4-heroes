<?php
use App\Core\Form;
use App\Repository\TypeRepository;
use App\Repository\UserRepository;
use App\Repository\VillainProfileRepository;

/** @var array $incident */

// Instancier les repositories
$typeRepo = new TypeRepository();
$userRepo = new UserRepository();
$villainRepo = new VillainProfileRepository();

// Récupérer les options
$types    = $typeRepo->findAll();
$users    = $userRepo->findAll();
$villains = $villainRepo->getAllVillains();

// Préparer array id => nom
$typeOptions = array_column($types, 'typecol', 'idtype');
$userOptions = [];
foreach ($users as $u) {
    $userOptions[$u['id']] = $u['firstname'] . ' ' . $u['lastname'];
}
$villainOptions = array_column($villains, 'alias', 'id');

$form = new Form();

// --- Formulaire ---
echo $form->debutForm('post', "/web-4-heros/incident-action/edit?id={$incident['id']}", ['class' => 'needs-validation'])

    // Description
    ->ajoutLabelFor('description', 'Description :')
    ->ajoutInput('text', 'description', [
        'value' => $incident['description'],
        'required' => true,
        'class' => 'form-control'
    ])

    // Date et heure
    ->ajoutLabelFor('date', 'Date et heure :')
    ->ajoutInput('datetime-local', 'date', [
        'value' => date('Y-m-d\TH:i', strtotime($incident['date'])),
        'required' => true,
        'class' => 'form-control'
    ])

    // Priorité
    ->ajoutLabelFor('priority', 'Priorité :')
    ->ajoutSelect('priority', [
        'Low'  => 'Low',
        'Mid'  => 'Mid',
        'High' => 'High'
    ], ['class' => 'form-control', 'required' => true], $incident['priority'])

    // Status
    ->ajoutLabelFor('status', 'Status :')
    ->ajoutSelect('status', [
        'open'     => 'Open',
        'progress' => 'Progress',
        'close'    => 'Close'
    ], ['class' => 'form-control', 'required' => true], $incident['status'])

    // SUCCESS
    ->ajoutLabelFor('success', 'Succès de l’intervention :')
    ->ajoutSelect('success', [
        'None'   => 'Non défini',
        'echoue' => 'Échoué',
        'reussi' => 'Réussi'
    ], ['class' => 'form-control', 'required' => true], $incident['success'])

    // Pays
    ->ajoutLabelFor('pays', 'Pays :')
    ->ajoutInput('text', 'pays', [
        'value' => $incident['pays'],
        'required' => true,
        'class' => 'form-control'
    ])

    // Ville
    ->ajoutLabelFor('city', 'Ville :')
    ->ajoutInput('text', 'city', [
        'value' => $incident['city'],
        'required' => true,
        'class' => 'form-control'
    ])

    // Rue
    ->ajoutLabelFor('rue', 'Rue :')
    ->ajoutInput('text', 'rue', [
        'value' => $incident['rue'],
        'required' => true,
        'class' => 'form-control'
    ])

    // Numéro de rue
    ->ajoutLabelFor('numrue', 'Numéro de rue :')
    ->ajoutInput('number', 'numrue', [
        'value' => $incident['numrue'],
        'required' => true,
        'class' => 'form-control'
    ])

    // Type
    ->ajoutLabelFor('type_idtype', 'Type :')
    ->ajoutSelect('type_idtype', $typeOptions, [
        'class' => 'form-control',
        'required' => true
    ], $incident['type_idtype'])

    // Utilisateur
    ->ajoutLabelFor('users_id', 'Utilisateur :')
    ->ajoutSelect('users_id', $userOptions, [
        'class' => 'form-control',
        'required' => true
    ], $incident['users_id'])

    // Vilain
    ->ajoutLabelFor('villain_profile_id', 'Vilain :')
    ->ajoutSelect(
        'villain_profile_id',
        $villainOptions,
        ['class' => 'form-control'],
        $incident['villain_profile_id'] ?? ''
    )

    ->ajoutBouton('Enregistrer', ['class' => 'btn btn-primary mt-3'])
    ->finForm()
    ->create();
