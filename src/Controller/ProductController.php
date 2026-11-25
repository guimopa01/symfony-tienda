<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;

class ProductController extends AbstractController
{
    #[Route('/product', name: 'product')]
    public function product(): Response
    {
        return $this->render('product/product.html.twig', []);
    }
}
