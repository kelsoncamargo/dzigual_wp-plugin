<?php

namespace DogBreedsApi\Controllers;

if (!defined("ABSPATH")) {
  exit("Direct Access not permitted.");
}

class DataRenderController
{
  public function renderList(array $data, int $page = 1, int $limit = 10, int $total = 0): string
  {
    ob_start();
    include DOG_BREEDS_API_DIR . 'templates/breeds-list.php';
    return ob_get_clean();
  }

  public function renderDetails(array $data): string
  {
    ob_start();
    include DOG_BREEDS_API_DIR . 'templates/breed-details.php';
    return ob_get_clean();
  }
}
