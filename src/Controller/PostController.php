<?php

namespace App\Controller;

use App\Entity\Post;
use App\Form\PostType;
use App\Repository\PostRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

#[Route('/post')]
class PostController extends AbstractController
{
    #[Route('/', name: 'post_index', methods: ['GET'])]
    public function index(PostRepository $postRepository): Response
    {
        return $this->render('home/index.html.twig', [
            'posts' => $postRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'post_new', methods: ['GET', 'POST'])]
    // Dans PostController::new()
public function new(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
{
    $post = new Post();
    $form = $this->createForm(PostType::class, $post);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        // Handle image upload
        $imageFile = $form->get('imageFile')->getData();
        
        if ($imageFile) {
            $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
            $safeFilename = $slugger->slug($originalFilename);
            $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();

            try {
                $imageFile->move(
                    $this->getParameter('posts_directory'),
                    $newFilename
                );
            } catch (FileException $e) {
                $this->addFlash('error', 'Image upload failed: ' . $e->getMessage());
            }

            $post->setImage($newFilename);
        }

        // Handle audio upload
        $audioFile = $form->get('audioFile')->getData();
        
        if ($audioFile) {
            $originalAudioName = pathinfo($audioFile->getClientOriginalName(), PATHINFO_FILENAME);
            $safeAudioName = $slugger->slug($originalAudioName);
            $newAudioName = $safeAudioName.'-'.uniqid().'.'.$audioFile->guessExtension();

            try {
                $audioFile->move(
                    $this->getParameter('audio_directory'),
                    $newAudioName
                );
                $post->setMusic($newAudioName);
            } catch (FileException $e) {
                $this->addFlash('warning', 'Audio upload failed, continuing without audio...');
                $post->setMusic('');
            }
        } else {
            $post->setMusic('');
        }

        $post->setCreatedAt(new \DateTimeImmutable());
        $post->setLikes(0);
        $post->setCommentsCount(0);
        $post->setUser($this->getUser());
        
        $entityManager->persist($post);
        $entityManager->flush();

        $this->addFlash('success', '✨ Your artwork has been published successfully!');

        return $this->redirectToRoute('profile', [], Response::HTTP_SEE_OTHER);
    }

    return $this->render('post/new.html.twig', [
        'post' => $post,
        'form' => $form->createView(),
    ]);
}

   #[Route('/{id}', name: 'post_show', methods: ['GET'])]
public function show(Post $post): Response{
        return $this->render('post/show.html.twig', [
            'post' => $post,
        ]);
    }

    #[Route('/{id}/edit', name: 'post_edit', methods: ['GET', 'POST'])]
public function edit(Request $request, Post $post, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
{
    // ✅ Convertir les tags en string pour le formulaire
    if ($post->getTags() && is_array($post->getTags())) {
        $tagsString = implode(', ', $post->getTags());
        $post->setTags($tagsString); // Temporairement en string
    }
    
    $form = $this->createForm(PostType::class, $post);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        // ✅ Reconvertir les tags en array à la soumission
        $tagsInput = $form->get('tags')->getData();
        if ($tagsInput && is_string($tagsInput)) {
            $tagsArray = array_map('trim', explode(',', $tagsInput));
            $tagsArray = array_filter($tagsArray);
            $post->setTags($tagsArray);
        }
    $form = $this->createForm(PostType::class, $post);
    $form->handleRequest($request);
    $form = $this->createForm(PostType::class, $post);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        // Handle image upload
        $imageFile = $form->get('imageFile')->getData();
        
        if ($imageFile) {
            $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
            $safeFilename = $slugger->slug($originalFilename);
            $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();

            try {
                $imageFile->move(
                    $this->getParameter('posts_directory'),
                    $newFilename
                );
                
                // Delete old file
                if ($post->getImage()) {
                    $oldFile = $this->getParameter('posts_directory').'/'.$post->getImage();
                    if (file_exists($oldFile)) {
                        unlink($oldFile);
                    }
                }
                
                $post->setImage($newFilename);
            } catch (FileException $e) {
                $this->addFlash('error', 'Image upload failed: ' . $e->getMessage());
            }
        }

        // ✅ AJOUTER LA GESTION DE L'AUDIO DANS EDIT
        $audioFile = $form->get('audioFile')->getData();
        if ($audioFile) {
            $originalAudioName = pathinfo($audioFile->getClientOriginalName(), PATHINFO_FILENAME);
            $safeAudioName = $slugger->slug($originalAudioName);
            $newAudioName = $safeAudioName.'-'.uniqid().'.'.$audioFile->guessExtension();

            try {
                $audioFile->move(
                    $this->getParameter('audio_directory'),
                    $newAudioName
                );
                
                // Delete old audio file
                if ($post->getMusic()) {
                    $oldAudioFile = $this->getParameter('audio_directory').'/'.$post->getMusic();
                    if (file_exists($oldAudioFile)) {
                        unlink($oldAudioFile);
                    }
                }
                
                $post->setMusic($newAudioName);
            } catch (FileException $e) {
                $this->addFlash('warning', 'Audio upload failed: ' . $e->getMessage());
            }
        }

        $entityManager->flush();

        $this->addFlash('success', '✨ Artwork updated successfully!');

        return $this->redirectToRoute('profile', [], Response::HTTP_SEE_OTHER);
    }

   return $this->render('post/edit.html.twig', [
        'post' => $post,
        'form' => $form->createView(),
    ]);
}
}

    #[Route('/post/{id}/delete', name: 'post_delete', methods: ['POST'])]    
public function delete(Request $request, Post $post, EntityManagerInterface $entityManager): Response
{
    // DÉBOGAGE : Voir ce qui est reçu
    dump($request->request->all());
    dump($this->isCsrfTokenValid('delete'.$post->getId(), $request->request->get('_token')));
    
    if ($this->isCsrfTokenValid('delete'.$post->getId(), $request->request->get('_token'))) {
        // Supprimer l'image
        if ($post->getImage()) {
            $file = $this->getParameter('posts_directory').'/'.$post->getImage();
            if (file_exists($file)) {
                unlink($file);
            }
        }
        
        // Supprimer l'audio si existant
        if ($post->getMusic()) {
            $audioFile = $this->getParameter('audio_directory').'/'.$post->getMusic();
            if (file_exists($audioFile)) {
                unlink($audioFile);
            }
        }
        
        $entityManager->remove($post);
        $entityManager->flush();
        
        $this->addFlash('success', 'Post deleted successfully!');
    } else {
        // DÉBOGAGE : Token invalide
        $this->addFlash('error', 'Invalid CSRF token. Please try again.');
    }

    return $this->redirectToRoute('profile', [], Response::HTTP_SEE_OTHER);
}

    #[Route('/create', name: 'post_create', methods: ['POST'])]
    public function createFromProfile(Request $request, EntityManagerInterface $entityManager, SluggerInterface $slugger): Response
    {
        $post = new Post();
        
        $post->setTitlePost($request->request->get('title_post'));
        $post->setContent($request->request->get('content'));
        $post->setTags(explode(',', $request->request->get('tags', '')));
        $post->setMusic($request->request->get('music', ''));
        $post->setStatus($request->request->get('status', 'published'));
        $post->setLikes(0);
        $post->setCommentsCount(0);
        $post->setCreatedAt(new \DateTimeImmutable());
        $post->setUser($this->getUser());

        // Handle file upload
        $imageFile = $request->files->get('imageFile');
        if ($imageFile) {
            $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
            $safeFilename = $slugger->slug($originalFilename);
            $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();

            try {
                $imageFile->move(
                    $this->getParameter('posts_directory'),
                    $newFilename
                );
                $post->setImage($newFilename);
            } catch (FileException $e) {
                // Handle exception
            }
        }

        $entityManager->persist($post);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Post created successfully!',
            'postId' => $post->getId()
        ]);
    }
    #[Route('/{id}/modal', name: 'post_modal', methods: ['GET'])]
public function modal(Post $post): Response
{
    return $this->json([
        'id' => $post->getId(),
        'titlePost' => $post->getTitlePost(),
        'content' => $post->getContent(),
        'image' => $post->getImage(),
        'likes' => $post->getLikes(),
        'commentsCount' => $post->getCommentsCount(),
        'tags' => $post->getTags(),
        'createdAt' => $post->getCreatedAt() ? $post->getCreatedAt()->format('Y-m-d H:i:s') : null,
        'user' => $post->getUser() ? [
            'id' => $post->getUser()->getId(),
            'username' => $post->getUser()->getUsername(),
        ] : null,
    ]);
}

#[Route('/{id}/like', name: 'post_like', methods: ['POST'])]
public function like(Post $post, EntityManagerInterface $entityManager): Response
{
    $post->setLikes($post->getLikes() + 1);
    $entityManager->flush();

    return $this->json([
        'success' => true,
        'likes' => $post->getLikes(),
    ]);
}
#[Route('/csrf-token/{id}', name: 'post_csrf_token', methods: ['GET'])]
public function getCsrfToken($id, CsrfTokenManagerInterface $tokenManager): Response
{
    $token = $tokenManager->getToken('delete' . $id)->getValue();
    
    return $this->json([
        'token' => $token
    ]);
}
}