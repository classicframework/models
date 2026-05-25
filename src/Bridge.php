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
    $models = new Models($app, $config);

    $app->set_service('models', $models);
    $app->add_resolver(array($models, 'resolve'));
  }
}