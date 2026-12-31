<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Repository\ExemplaireRepository;
use App\Repository\UtilisateurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BibliothequeController extends AbstractController
{
    #[Route('/bibliotheque', name: 'app_bibliotheque')]
    public function index(
        UtilisateurRepository $utilisateurRepository,
        ExemplaireRepository $exemplaireRepository,
    ): Response
    {
        // TODO : remplacer par $this->getUser() quand la connexion sera faite
        $salome = $utilisateurRepository->findOneBy(['identifiant' => 'salome']);

        $exemplaires = $exemplaireRepository->findBy(
            ['proprietaire' => $salome],
            ['titre' => 'ASC'],
        );
        return $this->render('bibliotheque/index.html.twig', [
            'exemplaires' => $exemplaires,
        ]);
    }
}
