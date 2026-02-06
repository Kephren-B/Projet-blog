<?php
#[Route('/admin/comment', name: 'admin_comment_')]
class CommentAdminController extends AbstractController
{
    #[Route('/{id}/approve', name: 'approve', methods: ['GET'])]
    public function approve(Comment $comment, EntityManagerInterface $em): Response
    {
        $comment->setIsApproved(true);
        $em->flush();

        $this->addFlash('success', 'Le commentaire a été approuvé et est maintenant en ligne.');
        return $this->redirectToRoute('admin_dashboard');
    }

    #[Route('/{id}/reject', name: 'reject', methods: ['GET', 'POST'])]
    public function reject(Comment $comment, EntityManagerInterface $em): Response
    {
        // Option 1 : On supprime carrément
        $em->remove($comment);
        $em->flush();

        $this->addFlash('danger', 'Le commentaire a été rejeté et supprimé.');
        return $this->redirectToRoute('admin_dashboard');
    }
}