<?php

/**
 * @fileoverview WordPress AJAX handler for fetching dog breeds data, handling both paginated lists and specific breed details.
 *
 * @package DogBreedsApi
 * @version 1.0.0
 *
 * ### Key Setup
 * - Registers AJAX actions for authenticated and unauthenticated users to fetch dog breeds.
 * - Validates nonce for security and sanitizes input parameters.
 * - Utilizes FetchWpGetRemote for API fetching and BreedsRepository for data retrieval.
 * - Renders HTML output using DataRenderController and returns JSON response.
 *
 * ### Methods
 * - handle_fetch_dog_breeds(): Processes the AJAX request, fetches data based on parameters, renders HTML, and sends JSON success response.
 */

if (!defined('ABSPATH')) exit;

add_action('wp_ajax_fetch_dog_breeds', 'handle_fetch_dog_breeds');
add_action('wp_ajax_nopriv_fetch_dog_breeds', 'handle_fetch_dog_breeds');

function handle_fetch_dog_breeds()
{
  check_ajax_referer('dog_breeds_nonce', 'nonce');

  $page = intval($_POST['page'] ?? 1);
  $limit = intval($_POST['limit'] ?? 10);
  $breed = sanitize_text_field($_POST['breed'] ?? '');

  $fetcher = new \DogBreedsApi\Models\FetchWpGetRemote();
  $breesdRepo = new \DogBreedsApi\Repositories\BreedsRepository(API_URL, ACCESS_TOKEN, $fetcher);

  if (!empty($breed)) {
    $data = $breesdRepo->getDetails($breed);
  } else {
    $data = $breesdRepo->getAll(['page' => $page, 'limit' => $limit]);
  }

  $renderer = new \DogBreedsApi\Controllers\DataRenderController();
  if (!empty($breed)) {
    $html = $renderer->renderDetails($data);
    $total = 0;
  } else {
    $total = $data['total'] ?? count($data['items'] ?? []);
    $html = $renderer->renderList($data, $page, $limit, $total);
  }

  wp_send_json_success([
    'html' => $html,
    'page' => $page,
    'limit' => $limit,
    'total' => $total,
  ]);
}
