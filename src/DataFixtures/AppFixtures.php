<?php

namespace App\DataFixtures;

use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        
        $products = [
            [
                'name' => 'Smartphone X',
                'price' => 299.99,
                'description' => 'A powerful smartphone with great features'
            ],
            [
                'name' => 'Laptop Pro',
                'price' => 899.99,
                'description' => 'High performance laptop for professionals'
            ],
            [
                'name' => 'Wireless Headphones',
                'price' => 59.99,
                'description' => 'Noise cancelling headphones'
            ],
            [
                'name' => 'Smart Watch',
                'price' => 129.99,
                'description' => 'Track your health and fitness'
            ],
            [
                'name' => 'Gaming Mouse',
                'price' => 39.99,
                'description' => 'High precision gaming mouse'
            ]
        ];
 
        foreach ($products as $data) {
            $product = new Product();
            $product->setName($data['name']);
            $product->setPrice($data['price']);
            $product->setDescription($data['description']);

            $manager->persist($product);
        }

        $manager->flush();
        

    }
}
