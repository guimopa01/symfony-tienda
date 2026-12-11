<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;

class ProductController extends AbstractController
{
    #[Route('/product', name: 'product')]
    public function product(ProductRepository $productRepository): Response
{
    return $this->render('product/product.html.twig', [
        'products' => $productRepository->findAll(),
    ]);
}
}
