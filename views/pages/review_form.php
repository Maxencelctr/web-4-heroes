<?php
use App\Core\Form;

$form = new Form();
?>

<h1>Review Intervention</h1>

<p>
    Intervention : <?= htmlspecialchars($intervention['incident_description'] ?? '-') ?><br>
    Date ouverture : <?= htmlspecialchars($intervention['date_open'] ?? '-') ?>
</p>

<?php
echo $form
    ->debutForm('post')            // début du formulaire POST
    ->row()
    ->col('col-12')
    ->ajoutLabelFor('review_note', 'Note de review :')
    ->ajoutTextarea('review_note', '', ['rows' => 5, 'cols' => 50, 'required' => true])
    ->close()
    ->close()
    ->row()
    ->col('col-12')
    ->ajoutBouton('Clore l\'intervention', ['type' => 'submit', 'class' => 'btn btn-primary'])
    ->close()
    ->close()
    ->finForm()
    ->create();
?>
