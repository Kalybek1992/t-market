<?php

namespace App\Base\Builders\PdoQueryBuilder\PdoOperators;

use App\Base\Builders\PdoQueryBuilder\PdoOperators\Base\Operators;

/**
 * Class Limit represents a LIMIT clause in a SQL query.
 */
class booleanMode extends Operators
{
    /**
     * @var string The limit value for the SQL query.
     */
    protected string $limit;

    /**
     * Limit constructor.
     *
     * @param string $limit The limit value.
     */
    public function __construct(string $limit)
    {
        $this->limit = $limit;
    }

    /**
     * Generates a query string for the LIMIT clause.
     *
     * @param string|null $alias_name The alias name for the table, not used in this method.
     * @return string The generated query string for the LIMIT clause.
     */
    public function getQuery(?string $alias_name = null): string
    {
        return 'IN BOOLEAN MODE' . $this->limit;
    }
}
