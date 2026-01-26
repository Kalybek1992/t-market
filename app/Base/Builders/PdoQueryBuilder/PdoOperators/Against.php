<?php

namespace App\Base\Builders\PdoQueryBuilder\PdoOperators;

use App\Base\Builders\PdoQueryBuilder\PdoOperators\Base\Operators;

/**
 * Class Limit represents a LIMIT clause in a SQL query.
 */
class Against extends Operators
{
    /**
     * @var string The limit value for the SQL query.
     */
    protected string $text;

    protected array $parameters;

    protected array $where;

    /**
     * Limit constructor.
     *
     * @param string $text The text value.
     */
    public function __construct(array $parameters, string $text, array $where)
    {
        $this->text = $text;
        $this->parameters = $parameters;
        $this->where = $where;
    }

    /**
     * Generates a query string for the LIMIT clause.
     *
     * @param string|null $alias_name The alias name for the table, not used in this method.
     * @return string The generated query string for the LIMIT clause.
     */
    public function getQuery(?string $alias_name = null): string
    {
        $parameter_str = '';
        $where = '';

        foreach ($this->parameters as $key => $parameter) {
            $parameter_str .= "$parameter";

            if ($this->parameters[$key + 1] ?? false) {
                $parameter_str .= ", ";
            }
        }

        if (!$this->where) {
            return "WHERE MATCH($parameter_str) AGAINST('" . $this->text . "*' IN BOOLEAN MODE)";
        }


        $lastKey = array_key_last($this->where);
        foreach ($this->where as $key => $value) {
            if (!$key === $lastKey) {
                $where .= $key . ' = ' . $value;
            } else {
                $where .= $key . ' = ' . $value . ' AND ';
            }
        }


        return "WHERE $where MATCH($parameter_str) AGAINST('" . $this->text . "*' IN BOOLEAN MODE)";
    }
}
