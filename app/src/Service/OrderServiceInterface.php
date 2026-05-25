<?php

namespace App\Service;

use App\Entity\Order;
use App\Entity\User;

interface OrderServiceInterface
{
    /**
     * Crée une commande en base de données à partir du panier en session
     * Retourne l'Order créé, ou null si le panier est vide.
     */
    public function createFromCart(User $user): ?Order;
}
