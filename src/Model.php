<?php

namespace classicframework\models;

class Model
{
  protected $db = null;
  protected $table = '';
  protected $primary_key = 'id';

  public function __construct($db = null)
  {
    $this->db = $db;
  }

  public function set_db($db)
  {
    $this->db = $db;
  }

  public function db()
  {
    if (!is_object($this->db)) {
      throw new \Exception('Model database service is missing.');
    }

    return $this->db;
  }

  public function find($type = 'all', $options = array())
  {
    if ($type === 'all') {
      return $this->find_all($options);
    }

    if ($type === 'first') {
      return $this->find_first($options);
    }

    return $this->find_by_id($type);
  }

  public function find_all($options = array())
  {
    $sql = 'SELECT * FROM ' . $this->db()->table($this->table);

    if (isset($options['conditions']) && (string) $options['conditions'] !== '') {
      $sql .= ' WHERE ' . (string) $options['conditions'];
    }

    if (isset($options['order']) && (string) $options['order'] !== '') {
      $sql .= ' ORDER BY ' . (string) $options['order'];
    }

    if (isset($options['limit']) && (int) $options['limit'] > 0) {
      $sql .= ' LIMIT ' . (int) $options['limit'];
    }

    return $this->db()->rows($sql);
  }

  public function find_first($options = array())
  {
    $options['limit'] = 1;
    $rows = $this->find_all($options);

    return isset($rows[0]) ? $rows[0] : null;
  }

  public function find_by_id($id)
  {
    return $this->db()->row(
      'SELECT * FROM ' . $this->db()->table($this->table)
      . ' WHERE `' . $this->primary_key . '` = ' . (int) $id
      . ' LIMIT 1'
    );
  }

  public function create($data)
  {
    return $this->db()->insert($this->table, $data);
  }

  public function save($id, $data)
  {
    return $this->db()->update($this->table, $data, array(
      $this->primary_key => $id,
    ));
  }

  public function remove($id)
  {
    return $this->db()->delete($this->table, array(
      $this->primary_key => $id,
    ));
  }
}