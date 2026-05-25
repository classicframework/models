<?php

namespace classicframework\models;

use classicframework\core\App;

class Models
{
  protected $app = null;
  protected $config = array();
  protected $instances = array();
  protected $map = array();

  public function __construct(App $app, $config = array())
  {
    $this->app = $app;
    $this->config = is_array($config) ? $config : array();
  }

  public function get($name)
  {
    $name = (string) $name;

    if (isset($this->instances[$name])) {
      return $this->instances[$name];
    }

    $class = 'app\\models\\' . $name;

    if (!class_exists($class)) {
      throw new \Exception('Model not found: ' . $class);
    }

    $model = new $class($this->app);
    $this->instances[$name] = $model;

    return $model;
  }

  public function resolve($name, $app = null)
  {
    $name = (string) $name;

    if (isset($this->map[$name])) {
      return $this->map[$name];
    }

    $class = 'app\\models\\' . $name;

    if (!class_exists($class)) {
      $this->map[$name] = null;
      return null;
    }

    $this->map[$name] = $this->get($name);

    return $this->map[$name];
  }
}