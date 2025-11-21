<?php

namespace DogBreedsApi\Services;

if (!defined('ABSPATH')) exit;

class AssetsEnqueuerService
{
  public function register()
  {
    add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
  }

  public function enqueue_assets()
  {
    wp_enqueue_style('dog-breeds-styles', DOG_BREEDS_API_URL . 'assets/css/styles.css', [], '1.0');
    wp_enqueue_script('dog-breeds-scripts', DOG_BREEDS_API_URL . 'assets/js/scripts.js', ['jquery'], '1.0', true);

    wp_localize_script('dog-breeds-scripts', 'dogBreedsApi', [
      'ajax_url' => admin_url('admin-ajax.php'),
      'nonce' => wp_create_nonce('dog_breeds_nonce')
    ]);
  }
}
