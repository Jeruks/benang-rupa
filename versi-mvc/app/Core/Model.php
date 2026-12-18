<?php
/**
 * Base Model (MVC Core)
 * Menyediakan akses PDO bersama untuk seluruh Model turunan.
 */

namespace App\Core;

use PDO;

abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = getDbConnection();
    }
}
