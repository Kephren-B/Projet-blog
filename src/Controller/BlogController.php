<?php

namespace App\Controller;

use App\Entity\Post;
use App\Entity\Comment;
use App\Entity\Category;
use App\Form\CommentType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BlogController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(EntityManagerInterface $em): Response
    {
        $posts = $em->getRepository(Post::class)->findBy([], ['publishedAt' => 'DESC'], 10);
        $categories = $em->getRepository(Category::class)->findAll();

        return $this->render('blog/index.html.twig', [
            'posts' => $posts,
            'categories' => $categories,
        ]);
    }

    #[Route('/post/{id}', name: 'post_show')]
    public function show(Post $post, Request $request, EntityManagerInterface $em): Response
    {
        $comment = new Comment();
        $form = $this->createForm(CommentType::class, $comment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid() && $this->getUser()) {
            $comment->setPost($post);
            $comment->setAuthor($this->getUser());
            $comment->setStatus('en_attente');
            $comment->setCreatedAt(new \DateTimeImmutable());

            $em->persist($comment);
            $em->flush();

            $this->addFlash('success', 'Votre commentaire est en attente de validation.');
            return $this->redirectToRoute('post_show', ['id' => $post->getId()]);
        }

        // On ne récupère que les commentaires validés
        $approvedComments = $em->getRepository(Comment::class)->findBy([
            'post' => $post,
            'status' => 'validé'
        ], ['createdAt' => 'DESC']);

        return $this->render('blog/show.html.twig', [
            'post' => $post,
            'comments' => $approvedComments,
            'comment_form' => $form->createView(),
        ]);
    }

    #[Route('/category/{id}', name: 'category_show')]
    public function showCategory(Category $category, EntityManagerInterface $em): Response
    {
        // On récupère les posts de cette catégorie triés par date
        $posts = $em->getRepository(Post::class)->findBy(
            ['category' => $category], 
            ['publishedAt' => 'DESC']
        );

        return $this->render('blog/category.html.twig', [
            'category' => $category,
            'posts' => $posts,
        ]);
    }

    #[Route('/posts', name: 'post_list')]
    public function list(EntityManagerInterface $em): Response
    {
        $posts = $em->getRepository(Post::class)->findBy([], ['publishedAt' => 'DESC']);

        return $this->render('blog/list.html.twig', [
            'posts' => $posts,
        ]);
    }
}