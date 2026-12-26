<?php
namespace App\DataFixtures;

use App\Entity\Product;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $this->loadUsers($manager);
        $this->loadProducts($manager);

        $manager->flush();
    }

    private function loadUsers(ObjectManager $manager): void
    {
        $user = new User();
        $user->setFirstname('Jean');
        $user->setName('Dupont');
        $user->setEmail('test@greengoodies.fr');
        $user->setRoles(['ROLE_USER']);
        $user->setApiAccess(false);
        $user->setPassword($this->passwordHasher->hashPassword($user, 'password123'));

        $manager->persist($user);
    }

    private function loadProducts(ObjectManager $manager): void
    {
        $productsData = [
            [
                'name'      => "Kit d'hygiène recyclable",
                'price'     => '24.99',
                'picture'   => 'kit.webp',
                'descShort' => 'Pour une salle de bain éco-friendly',
                'descLong'  => "Un kit complet d'hygiène personnelle avec des produits recyclables et respectueux de l'environnement, parfait pour adopter des gestes éco-responsables au quotidien.",
            ],
            [
                'name'      => 'Shot Tropical',
                'price'     => '4.50',
                'picture'   => 'shot.webp',
                'descShort' => 'Fruits frais, pressés à froid',
                'descLong'  => 'Un concentré de fruits exotiques bio, riche en vitamines et antioxydants pour démarrer la journée avec énergie et vitalité.',
            ],
            [
                'name'      => 'Gourde en bois',
                'price'     => '16.90',
                'picture'   => 'bottle.webp',
                'descShort' => "50cl, bois d'olivier",
                'descLong'  => 'Gourde écologique fabriquée à partir de matériaux naturels, idéale pour emporter vos boissons tout en réduisant les déchets plastiques.',
            ],
            [
                'name'      => 'Disques Démaquillants x3',
                'price'     => '19.90',
                'picture'   => 'coton.webp',
                'descShort' => 'Solution efficace pour vous démaquiller en douceur',
                'descLong'  => 'Disques démaquillants réutilisables en coton bio, doux pour la peau et pour la planète, lavables en machine.',
            ],
            [
                'name'      => 'Bougie Lavande & Patchouli',
                'price'     => '32.00',
                'picture'   => 'candle.webp',
                'descShort' => 'Cire naturelle',
                'descLong'  => 'Bougie artisanale aux huiles essentielles de lavande et patchouli, pour créer une atmosphère relaxante et parfumée dans votre intérieur.',
            ],
            [
                'name'      => 'Brosse à dent',
                'price'     => '5.40',
                'picture'   => 'toothbrush.webp',
                'descShort' => 'Bois de hêtre rouge issu de forêts gérées durablement',
                'descLong'  => "Brosse à dents en bois de hêtre rouge, douce pour les dents et respectueuse de l'environnement.",
            ],
            [
                'name'      => 'Kit couvert en bois',
                'price'     => '12.30',
                'picture'   => 'cutlery.webp',
                'descShort' => 'Revêtement Bio en olivier & sac de transport',
                'descLong'  => "Kit complet de couverts en bois d'olivier, idéal pour les repas à emporter ou les pique-niques, réutilisable et écologique.",
            ],
            [
                'name'      => 'Nécessaire, déodorant Bio',
                'price'     => '8.50',
                'picture'   => 'deodorant.webp',
                'descShort' => "50ml déodorant à l'eucalyptus",
                'descLong'  => "Déodorant Nécessaire, une formule révolutionnaire composée exclusivement d'ingrédients naturels pour une protection efficace et bienfaisante.\n\nChaque flacon de 50 ml renferme le secret d'une fraîcheur longue durée, sans compromettre votre bien-être ni l'environnement. Conçu avec soin, ce déodorant allie le pouvoir antibactérien des extraits de plantes aux vertus apaisantes des huiles essentielles, assurant une sensation de confort toute la journée.\n\nGrâce à sa formule non irritante et respectueuse de votre peau, Nécessaire offre une alternative saine aux déodorants conventionnels, tout en préservant l'équilibre naturel de votre corps.",
            ],
            [
                'name'      => 'Savon Bio',
                'price'     => '18.90',
                'picture'   => 'soap.webp',
                'descShort' => 'Thé, Orange & Girofle',
                'descLong'  => "Savon naturel et bio, fabriqué artisanalement pour nettoyer et nourrir la peau en douceur sans agresser l'environnement.",
            ],
        ];

        foreach ($productsData as $data) {
            $product = new Product();
            $product->setName($data['name']);
            $product->setPrice($data['price']);
            $product->setPicture($data['picture']);
            $product->setDescShort($data['descShort']);
            $product->setDescLong($data['descLong']);

            $manager->persist($product);
        }
    }
}
