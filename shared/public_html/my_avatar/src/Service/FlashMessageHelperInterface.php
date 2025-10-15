<?php

namespace App\Service;

use Symfony\Component\Form\FormInterface;

interface FlashMessageHelperInterface
{    
    public function addFlash(string $type, string $message) : void;
    public function addFormErrorsAsFlash(FormInterface $form) : void;
}