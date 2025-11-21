<?php

/**
 * @fileoverview WordPress remote GET fetcher implementation, using wp_remote_get for API requests.
 *
 * @package DogBreedsApi\models
 * @version 1.0.0
 *
 * ### Key Setup
 * - Implements FetcherInterface for fetching data via WordPress remote functions.
 * - Handles request arguments, error checking, and JSON decoding.
 *
 * ### Methods
 * - fetch(string $url, array $headers = [], array $args = []): Performs a GET request and returns data or error.
 */

namespace DogBreedsApi\Models;

use DogBreedsApi\Interfaces\FetchInterface;

if (!defined("ABSPATH")) {
  exit("Direct Access not permitted.");
}

class FetchWpGetRemote implements FetchInterface
{
  public function fetch(string $url, array $headers = [], array $args = [])
  {
    $requestArgs = array_merge([
      'headers' => $headers,
    ], $args);

    $response = wp_remote_get($url, $requestArgs);

    if (is_wp_error($response)) {
      return 'Error connecting to the API: ' . $response->get_error_message();
    }

    $body = wp_remote_retrieve_body($response);
    $responseCode = wp_remote_retrieve_response_code($response);

    if ($responseCode >= 400) {
      $errorData = json_decode($body, true);
      $errorMessage = isset($errorData['message']) ? $errorData['message'] : 'Unknown error in the API';

      return new \WP_Error(
        'api_error',
        'The API returned an error status: ' . $responseCode . ' - ' . $errorMessage,
        ['status' => $responseCode, 'response_body' => $body]
      );
    }

    $data = json_decode($body, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
      return new \WP_Error('json_decode_error', 'Error decoding JSON response: ' . json_last_error_msg());
    }

    return $data;
  }
}
