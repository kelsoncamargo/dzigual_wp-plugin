<?php

/**
 * Plugin Name: Dog Breeds API
 * Description: List of dog breeds from your API with pagination and details.
 * Version: 1.0
 * Author: Kelson Machado Camargo
 */

if (!defined('ABSPATH')) exit;

define('DOG_BREEDS_API_DIR', plugin_dir_path(__FILE__));
define('DOG_BREEDS_API_URL', plugin_dir_url(__FILE__));
define('API_URL', getenv('API_URL'));
define('ACCESS_TOKEN', getenv('ACCESS_TOKEN'));

require_once DOG_BREEDS_API_DIR . 'vendor/autoload.php';

$plugin_loader = new \DogBreedsApi\Controllers\PluginLoaderController();
$plugin_loader->init();
