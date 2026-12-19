<?php
namespace App\Service;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\Product;
use App\Entity\User;
use App\Repository\OrderRepository;
use Doctrine\ORM\EntityManagerInterface;

class CartService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private OrderRepository $orderRepository,
    ) {
    }

    /** Le panier = la commande de l'utilisateur pas encore validée */
    public function getCart(User $user): ?Order
    {
        return $this->orderRepository->findOneBy([
            'customer'    => $user,
            'validatedAt' => null,
        ]);
    }

    public function getQuantity(User $user, Product $product): int
    {
        return $this->findItem($this->getCart($user), $product)?->getQuantity() ?? 0;
    }

    /** Ajoute, met à jour ou retire (quantité 0) un produit du panier */
    public function setQuantity(User $user, Product $product, int $quantity): void
    {
        $cart = $this->getCart($user);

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
            if ($item) {
                $cart->removeItem($item); // supprimé en base grâce à orphanRemoval
            }
        } elseif ($item) {
            $item->setQuantity($quantity);
        } else {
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

    /** Total calculé en centimes pour éviter les erreurs d'arrondi des floats */
    public function getTotal(Order $cart): string
    {
        $totalInCents = 0;
        foreach ($cart->getItems() as $item) {
            $totalInCents += (int) round((float) $item->getUnitPrice() * 100) * $item->getQuantity();
        }

        return number_format($totalInCents / 100, 2, '.', '');
    }

    public function clear(User $user): void
    {
        $cart = $this->getCart($user);
        if ($cart) {
            $this->entityManager->remove($cart);
            $this->entityManager->flush();
        }
    }

    /** Transforme le panier en commande validée */
    public function validate(User $user): ?Order
    {
        $cart = $this->getCart($user);
        if (! $cart || $cart->getItems()->isEmpty()) {
            return null;
        }

        $cart->setTotal($this->getTotal($cart));
        $cart->setValidatedAt(new \DateTimeImmutable());
        $this->entityManager->flush();

        return $cart;
    }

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
