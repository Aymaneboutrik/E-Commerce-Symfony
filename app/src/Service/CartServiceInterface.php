<?php

namespace App\Service;

interface CartServiceInterface
{
    /**
     * Ajoute un produit au panier
     */
    public function add(int $id): void;

    /**
     * Retire un produit du panier
     */
    public function remove(int $id): void;

    /**
     * Diminue la quantité d'un produit
     */
    public function decrease(int $id): void;

    /**
     * Récupère le détail complet du panier avec les entités Product
     */
    public function getFullCart(): array;

    /**
     * Calcule le total du panier
     */
    public function getTotal(): float;

    /**
     * Vide complètement le panier
     */
    public function empty(): void;
}
