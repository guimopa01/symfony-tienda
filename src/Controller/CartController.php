<?php

namespace App\Controller;

use App\Repository\CartRepository;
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
    private $productService;
    
    //Symfony inyecta CartService como una dependencia
    public  function __construct(ProductService $productService, CartService $cart, CartRepository $repository)
    {
        $this->productService = $productService;
        $this->cart = $cart;
        $this->repository = $repository;
    }

    #[Route('/', name: 'app_cart')]
    public function index(): Response
    {
    $products = $this->repository->getFromCart($this->cart);
    //hay que añadir la cantidad de cada producto
    $cartContents = $this->cart->getCart();
    $items = [];
    $totalCart = 0;
    foreach($products as $product){
        $quantity = $cartContents[$product->getId()] ?? 0;

        $item = [
            "id"=> $product->getId(),
            "name" => $product->getName(),
            "price" => $product->getPrice(),
            "photo" => $product->getPhoto(),
            "quantity" => $quantity,
        ];
        // Actualizar el total
        $totalCart += $quantity * $item["price"];
        //Añadir 
        $items[] = $item;
    }

    return $this->render('cart/index.html.twig', ['items' => $items, 'totalCart' => $totalCart]);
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

    #[Route('/products/update', name: 'cart_update', methods: ['PATCH'])]
    public function cart_update(Request $request): JsonResponse {

    $payload = $request->getPayload();
    $id = $payload->getInt('id');
    $cantidad = $payload->getInt('cantidad');

    if ($id < 1 || $cantidad < 1) {
        return $this->json(['error' => 'ID o cantidad no válidos'], JsonResponse::HTTP_BAD_REQUEST);
    }

    $product = $this->productService->getProduct($id);

    if (!$product) {
        return $this->json(['error' => 'Producto no encontrado'], JsonResponse::HTTP_NOT_FOUND);
    }

    if (!$this->cart->update($id, $cantidad)) {
        return $this->json(['error' => 'El producto no está en el carrito'], JsonResponse::HTTP_NOT_FOUND);
    }

    $data = $this->productService->toCartItem($product);
    $data['totalItems'] = $this->cart->totalItems();

    return $this->json($data);
    }

    #[Route('/delete', name: 'cart_delete', methods: ['DELETE'])]
    public function cart_delete(Request $request): JsonResponse {

    $id = $request->getPayload()->getInt('id');

    if ($id < 1) {
        return $this->json(['error' => 'ID no válido'], JsonResponse::HTTP_BAD_REQUEST);
    }

    if (!$this->cart->delete($id)) {
        return $this->json(['error' => 'El producto no está en el carrito'], JsonResponse::HTTP_NOT_FOUND);
    }

    $cartContents = $this->cart->getCart();
    $products = $this->repository->getFromCart($this->cart);
    $totalCart = 0;

    foreach ($products as $product) {
        $quantity = $cartContents[$product->getId()] ?? 0;
        $totalCart += $quantity * $product->getPrice();
    }

    return $this->json([
    'totalCart' => $totalCart,
    'totalItems' => $this->cart->totalItems(),
    ]);
}

}