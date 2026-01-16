<?php // à instensier pour le user
namespace App\Controllers;

use App\Core\Form;
use App\Core\View;
use App\Repository\TypeRepository;
use App\Repository\IncidentRepository;

class IncidentController
{
    public function show(): string
    {
        $typeRepo = new TypeRepository();
        $types = $typeRepo->findAll();

        $typeOptions = [];
        foreach ($types as $t) {
            $typeOptions[$t['idtype']] = $t['typecol'];
        }

        // Traitement POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // validation minimale
            $required = ['type_idtype','description','date','pays','city','rue','numrue'];
            if (!Form::validate($_POST, $required)) {
                return View::render('pages/incident', [
                    'title' => 'Déclaration d’un incident',
                    'form'  => $this->buildForm($typeOptions)->create(),
                    'error' => 'Veuillez remplir tous les champs.'
                ]);
            }

            // Exemple: valeurs par défaut (à adapter)
            $data = [
                'description' => $_POST['description'],
                'date' => $_POST['date'],
                'priority' => 'normal',     // ou $_POST['priority'] si tu ajoutes un champ
                'status' => 'open',         // ou 'pending'
                'pays' => $_POST['pays'],
                'city' => $_POST['city'],
                'rue' => $_POST['rue'],
                'numrue' => (int)$_POST['numrue'],
                'type_idtype' => (int)$_POST['type_idtype'],
                'users_id' => (int)($_SESSION['user_id'] ?? 1), // idéalement depuis session
                'villain_profile_id' => 0,  // adapte si tu as un champ / logique
            ];

            $incidentRepo = new IncidentRepository();
            $ok = $incidentRepo->save($data);

            if ($ok) {
                // redirection (recommandé) pour éviter double submit
                header('Location: /web-4-heros/incident?success=1');
                exit;
            }

            return View::render('pages/incident', [
                'title' => 'Déclaration d’un incident',
                'form'  => $this->buildForm($typeOptions)->create(),
                'error' => "Erreur lors de l'enregistrement."
            ]);
        }

        // GET : affichage
        $form = $this->buildForm($typeOptions);

        return View::render('pages/incident', [
            'title' => 'Déclaration d’un incident',
            'form'  => $form->create(),
        ]);
    }

    private function buildForm(array $typeOptions): Form
    {
        $form = new Form();

        $form->debutForm('POST', '/web-4-heros/incident')

            // Type (select)
            ->open('mb-3')
            ->ajoutLabelFor('type_idtype', "Type d'incident", ['class' => 'form-label'])
            ->ajoutSelect('type_idtype', $typeOptions, [
                'id' => 'type_idtype',
                'class' => 'form-select',
                'required' => true,
            ])
            ->close()

            // Description
            ->open('mb-3')
            ->ajoutLabelFor('description', 'Description', ['class' => 'form-label'])
            ->ajoutInput('text', 'description', [
                'id' => 'description',
                'class' => 'form-control',
                'required' => true,
            ])
            ->close()

            // Date
            ->open('mb-3')
            ->ajoutLabelFor('date', 'Date', ['class' => 'form-label'])
            ->ajoutInput('datetime-local', 'date', [
                'id' => 'date',
                'class' => 'form-control',
                'required' => true,
            ])
            ->close()

            // Adresse (grille)
            ->row('g-3')
            ->col('col-md-4')
            ->ajoutLabelFor('pays', 'Pays', ['class' => 'form-label'])
            ->ajoutInput('text', 'pays', [
                'id' => 'pays',
                'class' => 'form-control',
                'required' => true,
            ])
            ->close()
            ->col('col-md-4')
            ->ajoutLabelFor('city', 'Ville', ['class' => 'form-label'])
            ->ajoutInput('text', 'city', [
                'id' => 'city',
                'class' => 'form-control',
                'required' => true,
            ])
            ->close()
            ->col('col-md-4')
            ->ajoutLabelFor('numrue', 'Numéro', ['class' => 'form-label'])
            ->ajoutInput('number', 'numrue', [
                'id' => 'numrue',
                'class' => 'form-control',
                'required' => true,
            ])
            ->close()
            ->close()

            ->open('mt-3')
            ->ajoutLabelFor('rue', 'Rue', ['class' => 'form-label'])
            ->ajoutInput('text', 'rue', [
                'id' => 'rue',
                'class' => 'form-control',
                'required' => true,
            ])
            ->close()

            ->open('text-center mt-4')
            ->ajoutBouton('Envoyer', ['class' => 'btn btn-primary px-4'])
            ->close()

            ->finForm();

        return $form;
    }
}
