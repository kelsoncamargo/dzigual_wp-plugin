<?php

namespace DogBreedsApi\Interfaces;

if (!defined("ABSPATH")) {
  exit("Direct Access not permitted.");
}

interface FetchInterface
{
  /**
   * Makes a GET request to the URL with optional headers and arguments.
   *
   * @param string $url The full URL to fetch.
   * @param array $headers HTTP headers to be sent.
   * @param array $args Additional arguments (e.g., timeout, body for future POST).
   * @return mixed The decoded data or error string.
   */
  public function fetch(string $url, array $headers = [], array $args = []);
}
