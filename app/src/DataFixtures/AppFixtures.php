<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $admin = new User();
        $admin->setEmail('admin@ecommerce.test');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setNom('Admin');
        $admin->setPrenom('Super');
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        $user = new User();
        $user->setEmail('etudiant@ecommerce.test');
        $user->setRoles(['ROLE_USER']);
        $user->setNom('Etudiant');
        $user->setPrenom('Test');
        $user->setPassword($this->passwordHasher->hashPassword($user, 'etudiant123'));
        $manager->persist($user);
        $categoriesData = ['Informatique', 'Vêtements', 'Livres', 'Maison'];
        $categories = [];

        foreach ($categoriesData as $catName) {
            $category = new Category();
            $category->setNom($catName);
            $category->setSlug(strtolower(str_replace(' ', '-', $catName)));
            $manager->persist($category);
            $categories[] = $category;
        }
        for ($i = 1; $i <= 12; $i++) {
            $product = new Product();
            $product->setNom('Produit Pédagogique ' . $i);
            $product->setDescription('Ceci est une description très détaillée pour le produit pédagogique numéro ' . $i . '. Idéal pour un projet étudiant Symfony.');
            $product->setPrix(mt_rand(10, 200) + 0.99);
            $product->setImage('https://picsum.photos/seed/prod' . $i . '/400/300');
            $product->setCategory($categories[array_rand($categories)]);
            
            $manager->persist($product);
        }

        $manager->flush();
    }
}
