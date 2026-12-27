<?php
namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Page d'accueil du site, accessible à tous.
 */
class HomeController extends AbstractController
{
    /**
     * Affiche le hero header et la liste de tous les produits.
     * Pas de pagination ni de filtre : le catalogue compte peu de produits (cahier des charges).
     */
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(ProductRepository $productRepository): Response
    {
        return $this->render('pages/index.html.twig', [
            'products' => $productRepository->findAll(),
        ]);
    }
}
