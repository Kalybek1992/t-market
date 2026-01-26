<?php

namespace App\Base\Builders\PdoQueryBuilder\PdoOperators;

use App\Base\Builders\PdoQueryBuilder\PdoOperators\Base\Operators;

/**
 * Class Limit represents a LIMIT clause in a SQL query.
 */
class LastId extends Operators
{


    /**
     * Generates a query string for the LIMIT clause.
     *
     * @param string|null $alias_name The alias name for the table, not used in this method.
     * @return string The generated query string for the LIMIT clause.
     */
    public function getQuery(?string $alias_name = null): string
    {
        return "; SELECT LAST_INSERT_ID()";
    }
}
