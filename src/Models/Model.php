<?php

namespace App\Models;

use PDO;

abstract class Model
{
    protected static function db(): PDO
    {
        return db();
    }

    abstract protected static function table(): string;
}
