<?php   

namespace App\Service;

use App\Repository\ProductRepository;
use App\Entity\Product;

class ProductService{

    private $repository;

    public function __construct(ProductRepository $repository)
    {
        $this->repository = $repository;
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
}

