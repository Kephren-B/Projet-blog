<?php

namespace App\Controller;

use App\Entity\Post;
use App\Entity\User;
use App\Entity\Comment;
use App\Entity\Category;
use App\Form\PostType;
use App\Form\AdminUserType;
use App\Form\CategoryType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    #[Route('/', name: 'admin_dashboard')]
    public function dashboard(EntityManagerInterface $em): Response
    {
        $posts = $em->getRepository(Post::class)->findAll();
        $users = $em->getRepository(User::class)->findAll();
        $comments = $em->getRepository(Comment::class)->findBy(['status' => 'en_attente']);

        return $this->render('admin/dashboard.html.twig', [
            'posts' => $posts,
            'users' => $users,
            'pending_comments' => $comments,
        ]);
    }

    // --- GESTION DES ARTICLES ---

    #[Route('/post/new', name: 'admin_post_new')]
    public function newPost(Request $request, EntityManagerInterface $em): Response
    {
        $post = new Post();
        $form = $this->createForm(PostType::class, $post);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $post->setAuthor($this->getUser());
            $em->persist($post);
            $em->flush();

            $this->addFlash('success', 'Article publié !');
            return $this->redirectToRoute('admin_dashboard');
        }

        return $this->render('admin/post/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/post/{id}/edit', name: 'admin_post_edit')]
    public function editPost(Post $post, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(PostType::class, $post);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Article modifié avec succès !');
            return $this->redirectToRoute('admin_dashboard');
        }

        return $this->render('admin/post/edit.html.twig', [
            'form' => $form->createView(),
            'post' => $post,
        ]);
    }

    #[Route('/post/{id}/delete', name: 'admin_post_delete', methods: ['POST'])]
    public function deletePost(Post $post, EntityManagerInterface $em): Response
    {
        $em->remove($post);
        $em->flush();

        $this->addFlash('success', 'Article supprimé avec succès !');
        return $this->redirectToRoute('admin_dashboard');
    }

    // --- GESTION DES UTILISATEURS ---

    #[Route('/users', name: 'admin_users')]
    public function listUsers(EntityManagerInterface $em): Response
    {
        return $this->render('admin/user/list.html.twig', [
            'users' => $em->getRepository(User::class)->findAll(),
        ]);
    }

    /**
     * Active ou désactive un compte utilisateur (Route manquante résolue)
     */
    #[Route('/user/{id}/toggle-active', name: 'admin_user_toggle')]
    public function toggleUserActive(User $user, EntityManagerInterface $em): Response
    {
        if ($user === $this->getUser()) {
            $this->addFlash('danger', 'Vous ne pouvez pas désactiver votre propre compte.');
            return $this->redirectToRoute('admin_users');
        }

        $user->setIsActive(!$user->isActive());
        $em->flush();

        $status = $user->isActive() ? 'activé' : 'désactivé';
        $this->addFlash('success', "Le compte de {$user->getEmail()} a été {$status}.");
        
        return $this->redirectToRoute('admin_users');
    }

    #[Route('/user/{id}/toggle-role', name: 'admin_user_toggle_role')]
    public function toggleUserRole(User $user, EntityManagerInterface $em): Response
    {
        if ($user === $this->getUser()) {
            $this->addFlash('danger', 'Vous ne pouvez pas modifier votre propre rôle.');
            return $this->redirectToRoute('admin_users');
        }

        $roles = $user->getRoles();
        if (in_array('ROLE_ADMIN', $roles)) {
            $user->setRoles(['ROLE_USER']);
            $this->addFlash('warning', "Droits administrateur retirés à {$user->getEmail()}.");
        } else {
            $user->setRoles(['ROLE_ADMIN']);
            $this->addFlash('success', "{$user->getEmail()} est maintenant administrateur.");
        }

        $em->flush();
        return $this->redirectToRoute('admin_users');
    }

    #[Route('/user/{id}/delete', name: 'admin_user_delete', methods: ['POST'])]
    public function deleteUser(User $user, Request $request, EntityManagerInterface $em): Response
    {
        if ($user === $this->getUser()) {
            $this->addFlash('danger', 'Suppression impossible : vous êtes connecté avec ce compte.');
            return $this->redirectToRoute('admin_users');
        }

        if ($this->isCsrfTokenValid('delete'.$user->getId(), $request->request->get('_token'))) {
            $em->remove($user);
            $em->flush();
            $this->addFlash('success', 'Utilisateur supprimé définitivement.');
        }

        return $this->redirectToRoute('admin_users');
    }

    // --- GESTION DES COMMENTAIRES ---

    #[Route('/comment/{id}/approve', name: 'admin_comment_approve')]
    public function approveComment(Comment $comment, EntityManagerInterface $em): Response
    {
        $comment->setStatus('validé');
        $em->flush();

        $this->addFlash('success', 'Commentaire approuvé !');
        return $this->redirectToRoute('admin_dashboard');
    }

    #[Route('/comment/{id}/reject', name: 'admin_comment_reject')]
    public function rejectComment(Comment $comment, EntityManagerInterface $em): Response
    {
        $comment->setStatus('supprimé');
        $em->flush();

        $this->addFlash('success', 'Commentaire rejeté !');
        return $this->redirectToRoute('admin_dashboard');
    }

    // --- GESTION DES CATÉGORIES ---

    #[Route('/category/new', name: 'admin_category_new')]
    public function newCategory(Request $request, EntityManagerInterface $em): Response
    {
        $category = new Category();
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($category);
            $em->flush();

            $this->addFlash('success', 'Catégorie créée avec succès !');
            return $this->redirectToRoute('admin_dashboard');
        }

        return $this->render('admin/category/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/user/new', name: 'admin_user_new')]
    public function createUser(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher): Response
    {
        $newUser = new User();
        $form = $this->createForm(AdminUserType::class, $newUser);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Hachage du mot de passe saisi par l'admin
            $password = $form->get('plainPassword')->getData();
            $newUser->setPassword($hasher->hashPassword($newUser, $password));
            
            $newUser->setIsActive(true); // Créé par l'admin, donc actif par défaut
            $newUser->setCreatedAt(new \DateTimeImmutable());

            $em->persist($newUser);
            $em->flush();

            $this->addFlash('success', "Le compte pour {$newUser->getEmail()} a été créé.");
            return $this->redirectToRoute('admin_users');
        }

        return $this->render('admin/user/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}