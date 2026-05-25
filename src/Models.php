<?php

namespace classicframework\models;

class Models
{
  protected $db = null;
  protected $config = array();
  protected $instances = array();
  protected $map = array();

  public function __construct($db = null, $config = array())
  {
    $this->db = $db;
    $this->config = is_array($config) ? $config : array();
  }

  public function get($name)
  {
    $name = (string) $name;

    if (isset($this->instances[$name])) {
      return $this->instances[$name];
    }

    $namespace = $this->model_namespace();

    if ($namespace === '') {
      return null;
    }

    $class = $namespace . '\\' . $name;

    if (!class_exists($class)) {
      throw new \Exception('Model not found: ' . $class);
    }

    $model = new $class($this->db);
    $this->instances[$name] = $model;

    return $model;
  }

  public function resolve($name, $container = null)
  {
    $name = (string) $name;

    if (isset($this->map[$name])) {
      return $this->map[$name];
    }

    $namespace = $this->model_namespace();

    if ($namespace === '') {
      return null;
    }

    $class = $namespace . '\\' . $name;

    if (!class_exists($class)) {
      $this->map[$name] = null;
      return null;
    }

    $this->map[$name] = $this->get($name);

    return $this->map[$name];
  }

  protected function model_namespace()
  {
    return isset($this->config['namespace'])
      ? trim((string) $this->config['namespace'], '\\')
      : '';
  }
}