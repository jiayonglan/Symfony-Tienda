<?php

namespace App\Controller;

use App\Service\ProductsService;
use App\Service\TeamService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PageController extends AbstractController
{
    private $teamService;
    private $productsService;

    public function __construct(TeamService $teamService, ProductsService $productsService)
    {
        // Symfony inyecta los servicios automáticamente
        $this->teamService = $teamService;
        $this->productsService = $productsService;
    }

    #[Route('/', name: 'index')]
    public function index(): Response
    {
        return $this->render('page/index.html.twig', [
            'products' => $this->productsService->getProducts(),
            'team' => $this->teamService->getTeam(),
        ]);
    }

    #[Route('/about', name: 'about')]
    public function about(): Response
    {
        return $this->render('page/about.html.twig');
    }

    #[Route('/service', name: 'service')]
    public function service(): Response
    {
        return $this->render('page/service.html.twig');
    }

    #[Route('/price', name: 'price')]
    public function price(): Response
    {
        return $this->render('page/price.html.twig');
    }

    #[Route('/team', name: 'team')]
    public function team(): Response
    {
        return $this->render('page/team.html.twig');
    }

    public function teamTemplate(): Response
    {
        return $this->render('partials/_team.html.twig', [
            'team' => $this->teamService->getTeam(),
        ]);
    }

    #[Route('/testimonial', name: 'testimonial')]
    public function testimonial(): Response
    {
        return $this->render('page/testimonial.html.twig');
    }

    #[Route('/contact', name: 'contact')]
    public function contact(): Response
    {
        return $this->render('page/contact.html.twig');
    }
}