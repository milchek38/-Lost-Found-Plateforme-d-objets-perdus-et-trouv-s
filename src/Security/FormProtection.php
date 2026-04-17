<?php

namespace App\Security;

use App\Entity\User;
use Symfony\Component\Form\FormInterface;


class FormProtection
{
    public static function protectFormFields(FormInterface $form): void
    {
        if (!$form->isSubmitted()) {
            $formData = $form->getData();
            $form->setData(self::sanitize($formData));
        }
    
   

        foreach ($form->all() as $childForm) {
            if ($childForm instanceof FormInterface) {
                self::protectFormFields($childForm);
            } else {
                $childData = $childForm->getData();
                $childForm->setData(self::sanitize($childData));
            }
        }
    }

    public static function sanitize($string): ?string
    {
        if ($string instanceof User) {
            return '';
        }
        if (!is_string($string)) {
            return '';
        }
        return htmlentities($string, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}