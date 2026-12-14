<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;


class EmpleadoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $esEdicion = $options['es_edicion'];

        $restricciones = $esEdicion ? [] : [
            new NotBlank(message: 'La contraseña es obligatoria.'),
            new Length(min: 6, minMessage: 'La contraseña debe tener al menos {{ limit }} caracteres.'),
        ];

        $builder
            ->add('email', EmailType::class, [
                'label' => 'Correo electrónico',
            ])
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'required' => !$esEdicion,
                'first_options' => [
                    'label' => 'Contraseña',
                    'constraints' => $restricciones,
                ],
                'second_options' => [
                    'label' => 'Repetir contraseña',
                    'constraints' => $restricciones,
                ],
                'invalid_message' => 'Las contraseñas no coinciden.',
            ])
            ->add('esAdmin', CheckboxType::class, [
                'label' => 'Es administrador',
                'mapped' => false,
                'required' => false,
                'data' => in_array('ROLE_ADMIN', $options['roles_actuales'], true),
            ])
            ->add('activo', CheckboxType::class, [
                'label' => 'Empleado activo',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'es_edicion' => false,
            'roles_actuales' => [],
        ]);
    }
}
