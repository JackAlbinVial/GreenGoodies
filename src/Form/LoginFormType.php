<?php
namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Formulaire de connexion.
 *
 * Il n'est pas traité par un contrôleur mais par le pare-feu (form_login de security.yaml),
 * qui attend les champs _username et _password : les noms des champs sont donc imposés.
 */
class LoginFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('_username', EmailType::class, [
                'label' => 'Adresse email',
                'attr'  => ['autocomplete' => 'email'],
            ])
            ->add('_password', PasswordType::class, [
                'label' => 'Mot de passe',
                'attr'  => ['autocomplete' => 'current-password'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Le jeton CSRF est vérifié par le pare-feu (enable_csrf: true) :
            // on le garde dans le template, sous le nom attendu par le pare-feu.
            'csrf_protection' => false,
        ]);
    }

    /**
     * Pas de préfixe : les champs s'appellent "_username" et non "login_form[_username]".
     */
    public function getBlockPrefix(): string
    {
        return '';
    }
}
