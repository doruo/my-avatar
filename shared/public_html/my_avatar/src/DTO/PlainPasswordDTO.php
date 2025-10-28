<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class PlainPasswordDTO
{
    #[Assert\NotBlank(message: 'Le mot de passe est obligatoire.')]
    #[Assert\Length(min: 8, max: 30, minMessage: 'Le mot de passe doit faire au moins 8 caractères.')]
    #[Assert\Regex(
        pattern: '#^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d\w\W]{8,30}$#',
        message: 'Format mot de passe non respecté. (Majuscule(s), miniscule(s) et chiffre(s) requis !)'
    )]
    public string $plainPassword;
}
