<?php

namespace App\Service;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

class OrderService implements OrderServiceInterface
{
    public function __construct(
        private CartServiceInterface $cartService,
        private EntityManagerInterface $entityManager
    ) {
    }

    public function createFromCart(User $user): ?Order
    {
        $panier = $this->cartService->getFullCart();
        
        if (empty($panier)) {
            return null;
        }

        $order = new Order();
        $order->setUser($user);
        $order->setTotal($this->cartService->getTotal());
        $order->setStatus('VALIDÉE');

        foreach ($panier as $item) {
            $orderItem = new OrderItem();
            $orderItem->setOrderRef($order);
            $orderItem->setProduct($item['product']);
            $orderItem->setQuantity($item['quantity']);
            $orderItem->setPrix($item['product']->getPrix());

            $this->entityManager->persist($orderItem);
        }

        $this->entityManager->persist($order);
        $this->entityManager->flush();

        // Vider le panier après validation
        $this->cartService->empty();

        return $order;
    }
}
