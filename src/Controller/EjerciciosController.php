<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EjerciciosController extends AbstractController
{
    #[Route("/ej1")]
    public function ej1(): Response
    {
        $texto = "Hola mundo, Symfony";
        return $this->render("saludo.html.twig", [
            "saludo" => $texto
        ]);
    }

    #[Route("/ej2")]
    public function ej2(): Response
    {
        $fecha = new \DateTime();
        $anioActual = $fecha->format('Y');
        return $this->render("fecha.html.twig", [
            "fecha" => $anioActual
        ]);
    }

    #[Route("/ej3")]
    public function ej3(): Response
    {
        $pares = range(2, 20, 2);
        return $this->render("pares.html.twig", [
            "pares" => $pares
        ]);
    }

    /*Ej 4 y 5*/
    #[Route("/ej4/{xx}")]
    public function ej4($xx = 1): Response
    {
        return $this->render("numero.html.twig", [
            "numero" => $xx
        ]);
    }

    /*Ej 6 y 7*/
    #[Route("/ej6/{xx}")]
    public function ej6($xx = 1): Response
    {
        if (is_numeric($xx) && (int)$xx == $xx && $xx > 0 && $xx < 51) {
            return $this->render("numero.html.twig", [
                "numero" => $xx
            ]);
        } else {
            return new Response("Error 404");
        }
    }

    #[Route("/ej8/{xxxx}")]
    public function ej8($xxxx = "negro"): Response
    {
        return $this->render("color.html.twig", [
            "color" => $xxxx
        ]);
    }

    #[Route("/ej9")]
    public function ej9(): Response
    {
        $notas = [5, 7, 4, 9, 4.25];
        return $this->render("notas.html.twig", [
            "notas" => $notas
        ]);
    }

    #[Route("/ej10/{xxxx}")]
    public function ej10($xxxx): Response
    {
        return $this->render("palabra.html.twig", [
            "palabra" => $xxxx
        ]);
    }

    #[Route("/ej11/")]
    public function ej11(): Response
    {
        $datos = [
            ["nombre" => "cerveza", "precio_unidad" => "3", "unidades" => "3"],
            ["nombre" => "agua", "precio_unidad" => "1", "unidades" => "1"],
            ["nombre" => "pan", "precio_unidad" => "1.5", "unidades" => "4"]
        ];
        return $this->render("tienda.html.twig", [
            "datos" => $datos
        ]);
    }
}