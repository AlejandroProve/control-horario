<?php

namespace App\Form;

use App\Entity\CentroTrabajo;
use App\Entity\RegistroJornada;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RegistroJornadaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('entrada', null, [
                'widget' => 'single_text',
                'html5' => false,
                'format' => 'yyyy-MM-dd HH:mm', 
                'attr' => ['class' => 'selector-fecha'],

            ])
            ->add('salida', null, [
                'widget' => 'single_text',
                'html5' => false,
                'format' => 'yyyy-MM-dd HH:mm', 
                'required' => false,
                'attr' => ['class' => 'selector-fecha'],
            ])
            ->add('notas')
            ->add('empleado', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'email',
            ])
            ->add('centro', EntityType::class, [
                'class' => CentroTrabajo::class,
                'choice_label' => 'nombre',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => RegistroJornada::class,
        ]);
    }
}
