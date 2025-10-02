<?php
// src/DataFixtures/ProductFixtures.php
namespace App\DataFixtures;

use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ProductFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $items = [
            ['T-shirt MonShop', 19.90, 'T-shirt coton, coupe unisexe.'],
            ['Casquette MonShop', 14.90, 'Casquette ajustable.'],
            ['Mug MonShop', 9.90, 'Mug céramique 330ml.'],
            ['Hoodie MonShop', 39.90, 'Sweat à capuche, molleton doux.'],
            ['Sac MonShop', 24.90, 'Tote bag robuste.'],
            ['Sticker Pack', 4.90, 'Pack de 10 stickers.'],
            ['Poster MonShop', 7.90, 'Poster A3 papier mat.'],
            ['Bouteille MonShop', 12.90, 'Gourde inox 500ml.'],
            ['Clavier Compact', 49.90, 'Clavier mécanique 60%.'],
            ['Souris Sans Fil', 24.90, 'Capteur optique précis.'],
            ['Tapis de souris', 8.90, 'Surface lisse, base antidérapante.'],
            ['Câble USB-C', 6.90, 'Câble tressé 1m.'],
        ];

        foreach ($items as [$name, $price, $desc]) {
            $p = (new Product())
                ->setName($name)
                ->setPrice($price)
                ->setDescription($desc)
                ->setImage('placeholder.jpg') // image de secours
                ->setStock(50);
            $manager->persist($p);
        }

        $manager->flush();
    }
}
