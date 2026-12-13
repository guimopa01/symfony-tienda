<?php   

namespace App\Service;

use App\Repository\ProductRepository;
use App\Entity\Product;
use App\Service\CartService;

class ProductService{

    private $repository;
    private $cart;

    public function __construct(ProductRepository $repository, CartService $cart)
    {
        $this->repository = $repository;
        $this->cart = $cart;
    }
    
    public function getProduct(int $id): ?Product{
        return $this->repository->find($id);
    }

    public function toArray(Product $product){
    return [
        'id' => $product->getId(),
        'name' => $product->getName(),
        'price' => $product->getPrice(),
        'photo' => $product->getPhoto(),
    ];
    }

    public function toCartItem(Product $product): array{
    $item = $this->toArray($product);
    // Por defecto es 0
    $item["quantity"] = $this->cart->getCart()[$product->getId()] ?? 0;
    return $item;
    }
    
    

}

