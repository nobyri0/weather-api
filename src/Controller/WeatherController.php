<?php

namespace App\Controller;

use App\Service\WeatherService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class WeatherController extends AbstractController
{
    public function __construct(
        private WeatherService $weatherService,
    ) {}

    #[Route('/api/weather', name: 'api_weather', methods: ['GET'])]
    public function getWeather(Request $request): JsonResponse
    {
        $city = $request->query->get('city');
        if (!$city || trim($city) === '') {
            return $this->json(
                ['message' => 'Parameter "city" is required'],
                400
            );
        }
        $weatherData = $this->weatherService->getWeatherByCity(trim($city));
        if ($weatherData === null) {
            return $this->json(
                ['message' => 'City not found'],
                400
            );
        }
        return $this->json($weatherData);
    }
}