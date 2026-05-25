<?php

namespace App\Service;

use App\Repository\ProductRepository;
use Symfony\Component\HttpFoundation\RequestStack;

class CartService implements CartServiceInterface
{
    public function __construct(
        private RequestStack $requestStack,
        private ProductRepository $productRepository
    ) {
    }

    private function getSession()
    {
        return $this->requestStack->getSession();
    }

    public function add(int $id): void
    {
        $panier = $this->getSession()->get('panier', []);

        if (!empty($panier[$id])) {
            $panier[$id]++;
        } else {
            $panier[$id] = 1;
        }

        $this->getSession()->set('panier', $panier);
    }

    public function remove(int $id): void
    {
        $panier = $this->getSession()->get('panier', []);

        if (!empty($panier[$id])) {
            unset($panier[$id]);
        }

        $this->getSession()->set('panier', $panier);
    }

    public function decrease(int $id): void
    {
        $panier = $this->getSession()->get('panier', []);

        if (!empty($panier[$id])) {
            if ($panier[$id] > 1) {
                $panier[$id]--;
            } else {
                unset($panier[$id]);
            }
        }

        $this->getSession()->set('panier', $panier);
    }

    public function getFullCart(): array
    {
        $panier = $this->getSession()->get('panier', []);
        $panierData = [];

        foreach ($panier as $id => $quantity) {
            $product = $this->productRepository->find($id);
            if (!$product) {
                $this->remove($id);
                continue;
            }

            $panierData[] = [
                'product' => $product,
                'quantity' => $quantity
            ];
        }

        return $panierData;
    }

    public function getTotal(): float
    {
        $total = 0;

        foreach ($this->getFullCart() as $item) {
            $total += $item['product']->getPrix() * $item['quantity'];
        }

        return $total;
    }

    public function empty(): void
    {
        $this->getSession()->remove('panier');
    }
}
