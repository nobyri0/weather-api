<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;

class WeatherService
{
    public function __construct(
        private HttpClientInterface $httpClient,
        private string $apiKey,
        private string $baseUrl,
    ) {}

    public function getWeatherByCity(string $city): array|null
    {
        try {
            $response = $this->httpClient->request('GET', $this->baseUrl . '/weather', [
                'query' => [
                    'q'     => $city,
                    'appid' => $this->apiKey,
                    'units' => 'metric',
                    'lang'  => 'en',
                ],
            ]);
            if ($response->getStatusCode() !== 200) {
                return null;
            }

            $data = $response->toArray();
            return [
                'city'        => $data['name'],
                'temperature' => (int) round($data['main']['temp']),
                'feels_like'  => (int) round($data['main']['feels_like']),
                'humidity'    => $data['main']['humidity'],
                'description' => $data['weather'][0]['description'],
            ];

        } catch (ClientExceptionInterface $e) {
            if ($e->getResponse()->getStatusCode() === 404) {
                return null;
            }
            throw $e;
        }
    }
}