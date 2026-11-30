<?php
namespace App\Controller;

use App\Service\ProductService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path:'/api/productos')]
class ApiController extends AbstractController
{
    private ProductService $productService;
    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    #[Route('/{id}', name: 'api-get-producto',  methods: ['GET'])]
    public function get(int $id): JsonResponse
    {
        $product = $this->productService->getProduct($id);
        if (!$product)
            return new JsonResponse("[]", JsonResponse::HTTP_NOT_FOUND);
        
        $data = $this->productService->toArray($product);
        return new JsonResponse($data, JsonResponse::HTTP_OK);
    }
}

