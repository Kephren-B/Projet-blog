<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private $hasher;

    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    public function load(ObjectManager $manager): void
    {
        // 1. Création des catégories demandées
        $categoriesNames = ['Jeux', 'Cuisine', 'Sport', 'Actualités'];
        
        foreach ($categoriesNames as $name) {
            $category = new Category();
            $category->setName($name);
            $manager->persist($category);
        }

        // 2. Création de l'Administrateur
        $admin = new User();
        $admin->setEmail('admin@blog.fr')
              ->setFirstName('Admin')
              ->setLastName('IPSSI')
              ->setIsActive(true)
              ->setIsVerified(true)
              ->setRoles(['ROLE_ADMIN']);

        $password = $this->hasher->hashPassword($admin, 'admin123');
        $admin->setPassword($password);
        
        $manager->persist($admin);

        // 3. Envoi en base de données
        $manager->flush();
    }
}