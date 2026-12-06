<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProfileController extends AbstractController
{
    #[Route('/profil', name: 'app_profile')]
    public function index(): Response
    {
        if (!$this->getUser()) {
            $this->addFlash('warning', 'Vous devez vous connecter pour voir votre profil.');

            return $this->redirectToRoute('app_login');
        }

        return $this->render('profile/index.html.twig');
    }
}