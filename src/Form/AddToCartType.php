<?php
namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotNull;
use Symfony\Component\Validator\Constraints\Range;

class AddToCartType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('quantity', IntegerType::class, [
            'label'           => 'Quantité',
            'invalid_message' => 'Veuillez saisir un nombre entier.',
            'attr'            => ['min' => 0, 'max' => 99],
            'constraints'     => [
                new NotNull(message: 'Veuillez indiquer une quantité.'),
                new Range(
                    min: 0,
                    max: 99,
                    notInRangeMessage: 'La quantité doit être comprise entre {{ min }} et {{ max }}.',
                ),
            ],
        ]);
    }
}
