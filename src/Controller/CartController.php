<?php

namespace App\Controller;

use App\Entity\Product;
use App\Service\CartService;
use App\Service\ProductService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;

#[Route(path:'/cart')]
class CartController extends AbstractController
{
    private $repository;
    private $cart;
    
    //Symfony inyecta CartService como una dependencia
    public  function __construct(ProductService $productService, CartService $cart)
    {
        $this->productService = $productService;
        $this->cart = $cart;
    }
        
    #[Route('/{id}', name: 'cart_get', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function cart_get(Request $request, int $id): JsonResponse
    {
        $id = $id ?? -1; // El valor -1 no está en ningún producto, así que devolverá 404 si no se pasa un id válido
        
        $product = $this->productService->getProduct($id);
        
        if (!$product)
            return new JsonResponse("[]", JsonResponse::HTTP_NOT_FOUND);

        $data = $this->productService->toCartItem($product);
        $data["totalItems"] = $this->cart->totalItems();
        return new JsonResponse($data, JsonResponse::HTTP_OK);
    }
    
    #[Route('/add', name: 'cart_add', methods: ['GET', 'POST'])]
    public function cart_add(Request $request): JsonResponse
    {
        //Cogemos el id del producto a añadir del cuerpo de la petición
        $id = $request->request->getInt('id') ?? -1; // El valor -1 no está en ningún producto, así que devolverá 404 si no se pasa un id válido
        $product = $this->productService->getProduct($id);
        if (!$product)
            return new JsonResponse("[]", JsonResponse::HTTP_NOT_FOUND);

        $this->cart->add($id, 1);
		//Convertimos a JSON
        $data = $this->productService->toCartItem($product);
        $data["totalItems"] = $this->cart->totalItems();
        
        return $this->json($data, JsonResponse::HTTP_CREATED, [
                'Location' => $this->generateUrl('cart_get', ['id' => $id])
        ]);
    }

}