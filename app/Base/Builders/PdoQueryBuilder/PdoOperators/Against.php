<?php

namespace App\Base\Builders\PdoQueryBuilder\PdoOperators;

use App\Base\Builders\PdoQueryBuilder\PdoOperators\Base\Operators;

/**
 * Class Against builds a full-text MATCH ... AGAINST clause with bound parameters.
 */
class Against extends Operators
{
    /**
     * @var string The text value.
     */
    protected string $text;

    protected array $parameters;

    protected array $where;

    /**
     * Values for bound placeholders in SQL order.
     */
    public array $condition_values = [];

    /**
     * @param array $parameters Columns for MATCH(...)
     * @param string $text Search text
     * @param array $where Extra conditions (column => value)
     */
    public function __construct(array $parameters, string $text, array $where = [])
    {
        $this->text = $text;
        $this->parameters = $parameters;
        $this->where = $where;
    }

    /**
     * Generates a WHERE clause with MATCH ... AGAINST using placeholders.
     *
     * @param string|null $alias_name The alias name for the table, not used in this method.
     * @return string The generated query string.
     */
    public function getQuery(?string $alias_name = null): string
    {
        $parameter_str = '';
        $lastParameterKey = array_key_last($this->parameters);

        foreach ($this->parameters as $key => $parameter) {
            $parameter_str .= (string) $parameter;

            if ($key !== $lastParameterKey) {
                $parameter_str .= ', ';
            }
        }

        $conditions = [];

        foreach ($this->where as $key => $value) {
            if (is_int($key)) {
                $conditions[] = (string) $value;
                continue;
            }

            $conditions[] = $key . ' = ?';
            $this->condition_values[] = $value;
        }

        $safeText = trim(preg_replace('/[+\-<>()~*"@]+/u', ' ', $this->text));
        $safeText = trim(preg_replace('/\s+/u', ' ', $safeText));

        if ($safeText === '') {
            $conditions[] = '1 = 0';

            return 'WHERE ' . implode(' AND ', $conditions);
        }

        $conditions[] = "MATCH($parameter_str) AGAINST(? IN BOOLEAN MODE)";
        $this->condition_values[] = $safeText . '*';

        return 'WHERE ' . implode(' AND ', $conditions);
    }
}
