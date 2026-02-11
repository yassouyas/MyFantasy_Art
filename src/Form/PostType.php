<?php

namespace App\Form;

use App\Entity\Post;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;

class PostType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title_post', TextType::class, [
                'label' => '🎨 Artwork Title',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Enter a captivating title for your artwork',
                    'class' => 'form-control-lg'
                ]
            ])
            ->add('content', TextareaType::class, [
                'label' => '📖 Description',
                'required' => true,
                'attr' => [
                    'placeholder' => 'Describe your artwork, inspiration, techniques used...',
                    'rows' => 8
                ]
            ])
            ->add('imageFile', FileType::class, [
                'label' => '🖼️ Featured Image',
                'required' => true,
                'mapped' => false,
                'attr' => [
                    'accept' => 'image/*'
                ]
            ])
            ->add('audioFile', FileType::class, [
                'label' => '🎵 Background Music (Optional)',
                'required' => false,
                'mapped' => false,
                'attr' => [
                    'accept' => 'audio/*'
                ]
            ])
            ->add('tags', TextType::class, [
                'label' => '🏷️ Tags',
                'required' => false,
                'attr' => [
                    'placeholder' => 'fantasy, digital-art, dragon, landscape (comma separated)'
                ]
            ])
            ->add('status', ChoiceType::class, [
                'label' => '📢 Visibility',
                'choices' => [
                    '🌐 Published (Visible to everyone)' => 'published',
                    '📝 Draft (Only visible to you)' => 'draft',
                ],
                'required' => true,
                'attr' => [
                    'class' => 'form-select-lg'
                ]
            ]);

        // Gestion des tags
        $builder->addEventListener(FormEvents::SUBMIT, function (FormEvent $event) {
            $post = $event->getData();
            $form = $event->getForm();
            
            // Gestion des tags
            $tagsInput = $form->get('tags')->getData();
            if ($tagsInput && is_string($tagsInput)) {
                $tagsArray = array_map('trim', explode(',', $tagsInput));
                $tagsArray = array_filter($tagsArray);
                $post->setTags($tagsArray);
            } else {
                $post->setTags([]);
            }
        });
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Post::class,
        ]);
    }
}