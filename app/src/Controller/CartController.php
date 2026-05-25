<?php

namespace App\Controller;

use App\Service\CartServiceInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/panier', name: 'app_cart_')]
class CartController extends AbstractController
{
    public function __construct(private CartServiceInterface $cartService)
    {
    }

    #[Route('/', name: 'index')]
    public function index(): Response
    {
        return $this->render('cart/index.html.twig', [
            'cart' => $this->cartService->getFullCart(),
            'total' => $this->cartService->getTotal()
        ]);
    }

    #[Route('/ajouter/{id}', name: 'add')]
    public function add(int $id): Response
    {
        $this->cartService->add($id);
        return $this->redirectToRoute('app_cart_index');
    }

    #[Route('/diminuer/{id}', name: 'decrease')]
    public function decrease(int $id): Response
    {
        $this->cartService->decrease($id);
        return $this->redirectToRoute('app_cart_index');
    }

    #[Route('/supprimer/{id}', name: 'remove')]
    public function remove(int $id): Response
    {
        $this->cartService->remove($id);
        return $this->redirectToRoute('app_cart_index');
    }

    #[Route('/vider', name: 'empty')]
    public function empty(): Response
    {
        $this->cartService->empty();
        return $this->redirectToRoute('app_cart_index');
    }
}
