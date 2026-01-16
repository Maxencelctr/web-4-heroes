<?php
namespace App\Core;

class Form
{
    private string $formCode = "";

    /**
     * Générer le formulaire HTML
     */
    public function create(): string
    {
        return $this->formCode;
    }

    /**
     * Valide si tous les champs proposés sont remplis
     * @param array $form Tableau contenant les champs à vérifier (en général issu de $_POST ou $_GET)
     * @param array $fields Tableau listant les champs à vérifier
     */
    public static function validate(array $form, array $fields): bool
    {
        foreach ($fields as $field) {
            if (!isset($form[$field]) || empty($form[$field])) {
                return false;
            }
        }
        return true;
    }

    /**
     * Ajoute les attributs envoyés à la balise
     * @param array $attributs Tableau associatif ['class' => 'form-control', 'required' => true]
     */
    private function ajoutAttributs(array $attributs): string
    {
        $str = '';
        $courts = [
            'checked', 'disabled', 'readonly', 'multiple', 'required',
            'autofocus', 'novalidate', 'formnovalidate'
        ];

        foreach ($attributs as $attribut => $valeur) {
            if ($valeur === null || $valeur === false) {
                continue;
            }

            // attributs "courts"
            if (in_array($attribut, $courts, true) && $valeur === true) {
                $str .= ' ' . htmlspecialchars((string)$attribut, ENT_QUOTES, 'UTF-8');
                continue;
            }

            $attr = htmlspecialchars((string)$attribut, ENT_QUOTES, 'UTF-8');
            $val  = htmlspecialchars((string)$valeur, ENT_QUOTES, 'UTF-8');
            $str .= " {$attr}='{$val}'";
        }

        return $str;
    }

    /**
     * Balise d'ouverture du formulaire
     */
    public function debutForm(string $methode = 'post', string $action = '#', array $attributs = []): self
    {
        $methode = htmlspecialchars($methode, ENT_QUOTES, 'UTF-8');
        $action  = htmlspecialchars($action, ENT_QUOTES, 'UTF-8');

        $this->formCode .= "<form action='{$action}' method='{$methode}'";
        $this->formCode .= $attributs ? $this->ajoutAttributs($attributs) . '>' : '>';

        return $this;
    }

    /**
     * Balise de fermeture du formulaire
     */
    public function finForm(): self
    {
        $this->formCode .= '</form>';
        return $this;
    }

    /**
     * Ajout d'un label
     */
    public function ajoutLabelFor(string $for, string $texte, array $attributs = []): self
    {
        $forEsc = htmlspecialchars($for, ENT_QUOTES, 'UTF-8');

        $this->formCode .= "<label for='{$forEsc}'";
        $this->formCode .= $attributs ? $this->ajoutAttributs($attributs) : '';
        $this->formCode .= '>' . htmlspecialchars($texte, ENT_QUOTES, 'UTF-8') . '</label>';

        return $this;
    }

    /**
     * Ajout d'un champ input
     * Signature: ajoutInput(string $type, string $nom, array $attributs = [])
     */
    public function ajoutInput(string $type, string $nom, array $attributs = []): self
    {
        $typeEsc = htmlspecialchars($type, ENT_QUOTES, 'UTF-8');
        $nomEsc  = htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');

        $this->formCode .= "<input type='{$typeEsc}' name='{$nomEsc}'";
        $this->formCode .= $attributs ? $this->ajoutAttributs($attributs) . '>' : '>';

        return $this;
    }

    /**
     * Ajoute un champ textarea
     */
    public function ajoutTextarea(string $nom, string $valeur = '', array $attributs = []): self
    {
        $nomEsc = htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');

        $this->formCode .= "<textarea name='{$nomEsc}'";
        $this->formCode .= $attributs ? $this->ajoutAttributs($attributs) : '';
        $this->formCode .= '>' . htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8') . '</textarea>';

        return $this;
    }

    /**
     * Liste déroulante
     */
    public function ajoutSelect(string $nom, array $options, array $attributs = []): self
    {
        $nomEsc = htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');

        $this->formCode .= "<select name='{$nomEsc}'";
        $this->formCode .= $attributs ? $this->ajoutAttributs($attributs) . '>' : '>';

        foreach ($options as $valeur => $texte) {
            $valEsc   = htmlspecialchars((string)$valeur, ENT_QUOTES, 'UTF-8');
            $texteEsc = htmlspecialchars((string)$texte, ENT_QUOTES, 'UTF-8');
            $this->formCode .= "<option value='{$valEsc}'>{$texteEsc}</option>";
        }

        $this->formCode .= '</select>';

        return $this;
    }

    /**
     * Ajoute un bouton
     */
    public function ajoutBouton(string $texte, array $attributs = []): self
    {
        $this->formCode .= '<button';
        $this->formCode .= $attributs ? $this->ajoutAttributs($attributs) : '';
        $this->formCode .= '>' . htmlspecialchars($texte, ENT_QUOTES, 'UTF-8') . '</button>';

        return $this;
    }

    /* =========================================================
        Ajouts "propres" pour Bootstrap (positionnement)
       ========================================================= */

    /**
     * Ouvre un conteneur <div> (row/col/bootstrap wrappers)
     */
    public function open(string $class = '', array $attributs = []): self
    {
        if ($class !== '') {
            $attributs['class'] = trim(($attributs['class'] ?? '') . ' ' . $class);
        }

        $this->formCode .= '<div' . ($attributs ? $this->ajoutAttributs($attributs) : '') . '>';
        return $this;
    }

    /**
     * Ferme le dernier conteneur <div>
     */
    public function close(): self
    {
        $this->formCode .= '</div>';
        return $this;
    }

    /**
     * Helper Bootstrap : ouvre une row
     */
    public function row(string $class = 'g-3'): self
    {
        return $this->open('row ' . $class);
    }

    /**
     * Helper Bootstrap : ouvre une colonne
     */
    public function col(string $class): self
    {
        return $this->open($class);
    }
}
