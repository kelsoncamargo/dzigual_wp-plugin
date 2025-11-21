<?php

namespace DogBreedsApi\Services;

use DogBreedsApi\Repositories\BreedsRepository;
use DogBreedsApi\Controllers\DataRenderController;
use DogBreedsApi\Models\FetchWpGetRemote;

if (!defined("ABSPATH")) {
  exit("Direct Access not permitted.");
}

class ShortcodeManagerService
{
  public function register()
  {
    add_shortcode('dog-breeds', [$this, 'shortcode_handler']);
  }

  public function shortcode_handler($atts): string
  {
    $atts = shortcode_atts([
      'page' => 1,
      'limit' => 20,
      'breed' => '',
    ], $atts);

    $fetcher = new FetchWpGetRemote();
    $breedsRepo = new BreedsRepository(API_URL, ACCESS_TOKEN, $fetcher);

    if (!empty($atts['breed'])) {
      $data = $breedsRepo->getDetails($atts['breed']);
    } else {
      $data = $breedsRepo->getAll(['page' => $atts['page'], 'limit' => $atts['limit']]);
    }

    if (is_string($data) || !is_array($data)) {
      return esc_html($data ?? 'Erro ao carregar dados da API');
    }

    $renderer = new DataRenderController();

    if (!empty($atts['breed'])) {
      return $renderer->renderDetails($data);
    } else {
      $total = $data['total'] ?? 0;
      return $renderer->renderList($data, (int)$atts['page'], (int)$atts['limit'], $total);
    }
  }
}
