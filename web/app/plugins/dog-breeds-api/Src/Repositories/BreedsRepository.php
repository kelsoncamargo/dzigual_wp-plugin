<?php

/**
 * @fileoverview Repository for fetching dog breeds data, including all breeds and details of a specific breed.
 * Implements data retrieval via FetcherInterface.
 *
 * @package DogBreedsApi\Repositories
 * @version 1.0.0
 *
 * ### Key Setup
 * - Initializes with API base URL, access token, and fetcher.
 * - Constructs query URLs and handles API requests.
 *
 * ### Methods
 * - __construct(string $apiUrl, string $accessToken, FetcherInterface $fetcher): Sets up the repository with base URL, token, and fetcher.
 * - getAll(array $params = []): array|string: Fetches all breeds with optional parameters.
 * - getDetails(string $breed): array|string: Fetches details for a specific breed.
 */

namespace DogBreedsApi\Repositories;

use DogBreedsApi\Interfaces\FetchInterface;

if (!defined("ABSPATH")) {
  exit("Direct Access not permitted");
}

class BreedsRepository
{
  private string $baseUrl;
  private string $accessToken;
  private FetchInterface $fetcher;

  public function __construct(string $apiUrl, string $accessToken, FetchInterface $fetcher)
  {
    $this->baseUrl = rtrim($apiUrl, '/');
    $this->accessToken = $accessToken;
    $this->fetcher = $fetcher;
  }

  public function getAll(array $params = []): array|string
  {
    $query = http_build_query($params);
    $url = $this->baseUrl . ($query ? '?' . $query : '');

    $headers = [
      'Cookie' => 'accessToken=' . $this->accessToken,
    ];

    $data = $this->fetcher->fetch($url, $headers);

    if (!$data) {
      return 'Invalid API Breeds data: Chave "results" não encontrada.';
    }

    return $data;
  }


  public function getDetails(string $breed): array|string
  {
    $url = $this->baseUrl . '/' . urlencode($breed);

    $headers = [
      'Cookie' => 'accessToken=' . $this->accessToken,
    ];

    $data = $this->fetcher->fetch($url, $headers);

    if (!is_array($data)) {
      return 'Invalid API Breed data';
    }

    return $data;
  }
}
