<?php

namespace App\Controller;

use App\Repository\OrderRepository;
use App\Service\OrderServiceInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class ProfileController extends AbstractController
{
    #[Route('/profil', name: 'app_profile')]
    public function index(OrderRepository $orderRepository): Response
    {
        $user = $this->getUser();
        $orders = $orderRepository->findBy(['user' => $user], ['createdAt' => 'DESC']);

        return $this->render('profile/index.html.twig', [
            'orders' => $orders,
        ]);
    }

    #[Route('/commande/valider', name: 'app_checkout')]
    public function checkout(OrderServiceInterface $orderService): Response
    {
        $order = $orderService->createFromCart($this->getUser());

        if (!$order) {
            $this->addFlash('warning', 'Votre panier est vide.');
            return $this->redirectToRoute('app_cart_index');
        }

        $this->addFlash('success', 'Votre commande a été validée avec succès !');
        return $this->redirectToRoute('app_profile');
    }
}
