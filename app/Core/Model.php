<?php
namespace App\Core;

use PDO;

abstract class Model
{
    protected $db;

    public function __construct() { $this->db = Database::conn(); }

    protected function run($sql, array $params = [])
    {
        $s = $this->db->prepare($sql);
        foreach (array_values($params) as $i => $v) {
            $s->bindValue($i + 1, $v, is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $s->execute();
        return $s;
    }
}
