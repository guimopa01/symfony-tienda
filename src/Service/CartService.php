<?php
namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;

class CartService{

    private const KEY = '_cart';
    private $requestStack;

    public function __construct(RequestStack $requestStack) {
    
        $this->requestStack = $requestStack;
    
    }
    
    public function getSession() {

        return $this->requestStack->getSession();
    
    }

    public function getCart(): array {

        return $this->getSession()->get(self::KEY, []);
    
    }

    public function add(int $id, int $quantity = 1){

        $cart = $this->getCart();
        //Sólo añadimos si no lo está 
        if (!array_key_exists($id, $cart))
            $cart[$id] = $quantity;
        $this->getSession()->set(self::KEY, $cart);
    
    }

    public function totalItems(): int{

        return array_sum($this->getCart());

    }

    public function delete(int $id): bool {
    
    $cart = $this->getCart();

    if (!array_key_exists($id, $cart)) {
        return false;
    }

    unset($cart[$id]);
    $this->getSession()->set(self::KEY, $cart);

    return true;
    }

    public function update(int $id, int $quantity): bool {

    $cart = $this->getCart();

    if ($quantity < 1 || !array_key_exists($id, $cart)) {
        return false;
    }

    $cart[$id] = $quantity;
    $this->getSession()->set(self::KEY, $cart);

    return true;

    }
}
