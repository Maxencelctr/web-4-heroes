<?php
namespace App\Core;

class Form
{
    private string $formCode = "";

    public function create(): string
    {
        return $this->formCode;
    }

    public static function validate(array $form, array $fields): bool
    {
        foreach ($fields as $field) {
            if (!isset($form[$field]) || empty($form[$field])) {
                return false;
            }
        }
        return true;
    }

    private function ajoutAttributs(array $attributs): string
    {
        $str = '';
        $courts = [
            'checked', 'disabled', 'readonly', 'multiple', 'required',
            'autofocus', 'novalidate', 'formnovalidate'
        ];

        foreach ($attributs as $attribut => $valeur) {
            if ($valeur === null || $valeur === false) continue;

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

    public function debutForm(string $methode = 'post', string $action = '#', array $attributs = []): self
    {
        $methode = htmlspecialchars($methode, ENT_QUOTES, 'UTF-8');
        $action  = htmlspecialchars($action, ENT_QUOTES, 'UTF-8');

        $this->formCode .= "<form action='{$action}' method='{$methode}'";
        $this->formCode .= $attributs ? $this->ajoutAttributs($attributs) . '>' : '>';

        return $this;
    }

    public function finForm(): self
    {
        $this->formCode .= '</form>';
        return $this;
    }

    public function ajoutLabelFor(string $for, string $texte, array $attributs = []): self
    {
        $forEsc = htmlspecialchars($for, ENT_QUOTES, 'UTF-8');
        $this->formCode .= "<label for='{$forEsc}'";
        $this->formCode .= $attributs ? $this->ajoutAttributs($attributs) : '';
        $this->formCode .= '>' . htmlspecialchars($texte, ENT_QUOTES, 'UTF-8') . '</label>';
        return $this;
    }

    public function ajoutInput(string $type, string $nom, array $attributs = []): self
    {
        $typeEsc = htmlspecialchars($type, ENT_QUOTES, 'UTF-8');
        $nomEsc  = htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');

        $this->formCode .= "<input type='{$typeEsc}' name='{$nomEsc}'";
        $this->formCode .= $attributs ? $this->ajoutAttributs($attributs) . '>' : '>';
        return $this;
    }

    public function ajoutTextarea(string $nom, string $valeur = '', array $attributs = []): self
    {
        $nomEsc = htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');
        $this->formCode .= "<textarea name='{$nomEsc}'";
        $this->formCode .= $attributs ? $this->ajoutAttributs($attributs) : '';
        $this->formCode .= '>' . htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8') . '</textarea>';
        return $this;
    }

    /**
     * Liste déroulante avec support de la valeur sélectionnée
     * Rétrocompatible : si 'selected' dans $attributs, cette option sera sélectionnée
     */
    public function ajoutSelect(string $nom, array $options, array $attributs = []): self
    {
        $selectedValue = $attributs['selected'] ?? null;
        unset($attributs['selected']); // retire pour ne pas ajouter comme attribut HTML

        $nomEsc = htmlspecialchars($nom, ENT_QUOTES, 'UTF-8');
        $this->formCode .= "<select name='{$nomEsc}'";
        $this->formCode .= $attributs ? $this->ajoutAttributs($attributs) . '>' : '>';

        foreach ($options as $valeur => $texte) {
            $valEsc   = htmlspecialchars((string)$valeur, ENT_QUOTES, 'UTF-8');
            $texteEsc = htmlspecialchars((string)$texte, ENT_QUOTES, 'UTF-8');
            $selected = ((string)$valeur === (string)$selectedValue) ? ' selected' : '';
            $this->formCode .= "<option value='{$valEsc}'{$selected}>{$texteEsc}</option>";
        }

        $this->formCode .= '</select>';
        return $this;
    }

    public function ajoutBouton(string $texte, array $attributs = []): self
    {
        $this->formCode .= '<button';
        $this->formCode .= $attributs ? $this->ajoutAttributs($attributs) : '';
        $this->formCode .= '>' . htmlspecialchars($texte, ENT_QUOTES, 'UTF-8') . '</button>';
        return $this;
    }

    public function open(string $class = '', array $attributs = []): self
    {
        if ($class !== '') {
            $attributs['class'] = trim(($attributs['class'] ?? '') . ' ' . $class);
        }
        $this->formCode .= '<div' . ($attributs ? $this->ajoutAttributs($attributs) : '') . '>';
        return $this;
    }

    public function close(): self
    {
        $this->formCode .= '</div>';
        return $this;
    }

    public function row(string $class = 'g-3'): self
    {
        return $this->open('row ' . $class);
    }

    public function col(string $class): self
    {
        return $this->open($class);
    }
}
