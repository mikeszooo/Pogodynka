<?php

namespace App\Controller;

use App\Form\ExternalAPIType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class ExternalAPIController extends AbstractController
{
    #[Route('/external', name: 'external_api')]
    public function index(Request $request, HttpClientInterface $client): Response
    {
        $form = $this->createForm(ExternalAPIType::class);
        $form->handleRequest($request);

        $result = null;

        if ($form->isSubmitted() && $form->isValid()) {
            $lat = $form->get('latitude')->getData();
            $lon = $form->get('longitude')->getData();

            $apiUrl = sprintf(
                'https://api.open-meteo.com/v1/forecast?latitude=%s&longitude=%s&daily=temperature_2m_max,temperature_2m_min,precipitation_sum&timezone=UTC',
                $lat,
                $lon
            );

            $result = $client->request('GET', $apiUrl)->toArray();
        }

        return $this->render('external_api/index.html.twig', [
            'form' => $form->createView(),
            'result' => $result,
        ]);
    }
}
