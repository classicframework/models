<?php

namespace classicframework\models;

use classicframework\core\App;
use classicframework\core\Config;
use classicframework\core\BridgeInterface;

class Bridge implements BridgeInterface
{
  public static function register(App $app)
  {
    $config = Config::extract('models');
    $db = $app->get_service('db');

    $models = new Models($db, $config);

    $app->set_service('models', $models);
    $app->add_resolver(array($models, 'resolve'));
  }
}