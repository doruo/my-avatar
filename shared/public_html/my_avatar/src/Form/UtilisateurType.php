<?php

namespace App\Form;

use App\Entity\Utilisateur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\NotNull;
use Symfony\Component\Validator\Constraints\Regex;

class UtilisateurType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('login',TextType::class,
                [
                    "required" => true,
                    'attr' => [
                        'class' => 'form-control',
                        'maxlength' => 200,
                        'minlength' => 4
                    ],
                    "constraints" => [
                        new Length(min: 4,max:200,
                            minMessage: 'Il faut au moins 4 caractères!', maxMessage:'Il faut moins de 200 caractères!'),
                    ]
                ])
            ->add('plainPassword',PasswordType::class,
                [
                    "mapped" => false,
                    "required" => true,
                    'attr' => [
                        'class' => 'form-control',
                        'maxlength' => 30,
                        'minlength' => 8
                    ],
                    "constraints" => [
                        new NotBlank(["message" => 'Le mot de passe doit être saisi']),
                        new Length(min:8, max:30, minMessage:"Il faut au moins 8 caractères!",maxMessage:"Il faut moins de 30 caractères!"),
                        new Regex(pattern : '#^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d\w\W]{8,30}$#',
                            message : 'Format non respecté'),

                    ]
                ])
            ->add('adresseEmail',EmailType::class,["required" => true,'attr' => [
                'class' => 'form-control',
            ],])
            ->add('fichierPhotoProfil', FileType::class,[
                "mapped"=> false,
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'accept' => 'image/jpg,image/jpeg,image/png'
                ],
                "constraints" => [
                    new File(maxSize:"10M",maxSizeMessage:"Taille de fichier 10Mo dépassée.",extensions:["jpg","png","jpeg"],extensionsMessage:"Format de fichier doit etre jpg,jpeg ou png."),
                ]
            ])
            ->add('inscription',SubmitType::class)
        ;
    }



    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
        ]);
    }
}
