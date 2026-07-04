<?php
/**
 * Base Model - provides PDO connection to all models
 */

class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }
}
