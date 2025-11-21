<?php

namespace DogBreedsApi\Controllers;

use DogBreedsApi\Services\AssetsEnqueuerService;
use DogBreedsApi\Services\ShortcodeManagerService;

if (!defined('ABSPATH')) exit;

class PluginLoaderController
{
  public function init()
  {
    require_once DOG_BREEDS_API_DIR . 'Src/Includes/AjaxHandlers.php';

    $assets_enqueuer = new AssetsEnqueuerService();
    $assets_enqueuer->register();

    $shortcode_manager = new ShortcodeManagerService();
    $shortcode_manager->register();
  }
}
