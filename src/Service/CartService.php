<?php
namespace App\Service;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\Product;
use App\Entity\User;
use App\Repository\OrderRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Logique métier du panier.
 *
 * Le panier n'est pas une entité à part : c'est une commande (Order) de l'utilisateur
 * dont la date de validation est vide. À la validation, cette date et le total sont
 * enregistrés, et la commande rejoint l'historique de la page Mon compte.
 *
 * Utilisé par ProductController (ajout / mise à jour) et CartController (affichage, vidage, validation).
 */
class CartService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private OrderRepository $orderRepository,
    ) {
    }

    /**
     * Renvoie le panier en cours de l'utilisateur.
     * Le panier = la commande de l'utilisateur pas encore validée.
     *
     * @return Order|null null si l'utilisateur n'a pas de panier en cours
     */
    public function getCart(User $user): ?Order
    {
        return $this->orderRepository->findOneBy([
            'customer'    => $user,
            'validatedAt' => null,
        ]);
    }

    /**
     * Renvoie la quantité d'un produit dans le panier, ou 0 s'il n'y est pas.
     * Sert à pré-remplir le champ quantité de la page produit.
     */
    public function getQuantity(User $user, Product $product): int
    {
        return $this->findItem($this->getCart($user), $product)?->getQuantity() ?? 0;
    }

    /**
     * Ajoute, met à jour ou retire (quantité 0) un produit du panier.
     * Le panier est créé au premier ajout et supprimé lorsqu'il devient vide.
     */
    public function setQuantity(User $user, Product $product, int $quantity): void
    {
        $cart = $this->getCart($user);

        // Pas encore de panier : on le crée, sauf si l'on demande une quantité nulle
        if (! $cart) {
            if ($quantity === 0) {
                return;
            }
            $cart = new Order();
            $cart->setCustomer($user);
            $this->entityManager->persist($cart);
        }

        $item = $this->findItem($cart, $product);

        if ($quantity === 0) {
            // Quantité 0 : le produit n'est plus dans le panier
            if ($item) {
                $cart->removeItem($item); // supprimé en base grâce à orphanRemoval
            }
        } elseif ($item) {
            // Produit déjà présent : on met à jour sa quantité
            $item->setQuantity($quantity);
        } else {
            // Nouveau produit : on crée une ligne de commande
            $item = new OrderItem();
            $item->setProduct($product);
            $item->setQuantity($quantity);
            $item->setUnitPrice($product->getPrice()); // prix figé au moment de l'ajout
            $cart->addItem($item);
            $this->entityManager->persist($item);
        }

        // Un panier sans produit n'a pas de raison d'exister
        if ($cart->getItems()->isEmpty()) {
            $this->entityManager->remove($cart);
        }

        $this->entityManager->flush();
    }

    /**
     * Calcule le total du panier (somme des prix unitaires × quantités).
     * Total calculé en centimes pour éviter les erreurs d'arrondi des floats.
     *
     * @return string montant au format décimal, ex. "24.99" (même format que la colonne decimal)
     */
    public function getTotal(Order $cart): string
    {
        $totalInCents = 0;
        foreach ($cart->getItems() as $item) {
            $totalInCents += (int) round((float) $item->getUnitPrice() * 100) * $item->getQuantity();
        }

        return number_format($totalInCents / 100, 2, '.', '');
    }

    /**
     * Vide le panier : la commande en cours et ses lignes sont supprimées.
     */
    public function clear(User $user): void
    {
        $cart = $this->getCart($user);
        if ($cart) {
            $this->entityManager->remove($cart);
            $this->entityManager->flush();
        }
    }

    /**
     * Transforme le panier en commande validée :
     * enregistre le total et la date de validation.
     *
     * @return Order|null la commande validée, ou null si le panier est vide
     */
    public function validate(User $user): ?Order
    {
        $cart = $this->getCart($user);
        if (! $cart || $cart->getItems()->isEmpty()) {
            return null;
        }

        // Le total est figé : c'est le montant réellement commandé
        $cart->setTotal($this->getTotal($cart));
        $cart->setValidatedAt(new \DateTimeImmutable());
        $this->entityManager->flush();

        return $cart;
    }

    /**
     * Cherche la ligne du panier correspondant à un produit.
     *
     * @return OrderItem|null null s'il n'y a pas de panier ou si le produit n'y est pas
     */
    private function findItem(?Order $cart, Product $product): ?OrderItem
    {
        if (! $cart) {
            return null;
        }
        foreach ($cart->getItems() as $item) {
            if ($item->getProduct() === $product) {
                return $item;
            }
        }

        return null;
    }
}
