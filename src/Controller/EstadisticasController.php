<?php

namespace App\Controller;

use App\Repository\CompraRepository;
use App\Repository\VentaRepository;
use App\Repository\CocheRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EstadisticasController extends AbstractController
{
    #[Route('/estadisticas', name: 'app_estadisticas')]
    public function index(
        CompraRepository $compraRepository,
        VentaRepository $ventaRepository,
        CocheRepository $cocheRepository
    ): Response {
        return $this->render('estadisticas/index.html.twig', [
            'totalCompras' => $compraRepository->count([]),
            'totalVentas' => $ventaRepository->count([]),
            'cochesDisponibles' => $cocheRepository->count([
                'disponible' => true,
            ]),
        ]);
    }
}
