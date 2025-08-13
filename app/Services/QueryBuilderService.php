<?php

namespace App\Services;

use App\Models\DataSource;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;

class QueryBuilderService
{
    /**
     * Build a query from configuration.
     */
    public function buildQuery(array $config, array $parameters = []): Builder
    {
        $dataSource = DataSource::findOrFail($config['data_source_id']);
        $query = DB::table($dataSource->source_identifier);

        // Apply joins
        if (!empty($config['joins'])) {
            $query = $this->applyJoins($query, $config['joins']);
        }

        // Apply where conditions
        if (!empty($config['conditions'])) {
            $query = $this->applyConditions($query, $config['conditions'], $parameters);
        }

        // Apply field selection
        if (!empty($config['fields'])) {
            $query = $this->applyFieldSelection($query, $config['fields']);
        }

        // Apply grouping
        if (!empty($config['group_by'])) {
            $query = $this->applyGroupBy($query, $config['group_by']);
        }

        // Apply having conditions
        if (!empty($config['having'])) {
            $query = $this->applyHaving($query, $config['having'], $parameters);
        }

        // Apply ordering
        if (!empty($config['order_by'])) {
            $query = $this->applyOrderBy($query, $config['order_by']);
        }

        // Apply limit
        if (isset($config['limit'])) {
            $query = $query->limit($config['limit']);
        }

        // Apply offset
        if (isset($config['offset'])) {
            $query = $query->offset($config['offset']);
        }

        return $query;
    }

    /**
     * Validate query configuration.
     */
    public function validateQuery(array $config): array
    {
        $errors = [];

        // Validate data source
        if (empty($config['data_source_id'])) {
            $errors[] = 'Data source ID is required';
        } else {
            $dataSource = DataSource::find($config['data_source_id']);
            if (!$dataSource) {
                $errors[] = 'Data source not found';
            } elseif (!$dataSource->validateConfiguration()) {
                $errors[] = 'Data source configuration is invalid';
            }
        }

        // Validate joins
        if (!empty($config['joins'])) {
            $joinErrors = $this->validateJoins($config['joins']);
            $errors = array_merge($errors, $joinErrors);
        }

        // Validate conditions
        if (!empty($config['conditions'])) {
            $conditionErrors = $this->validateConditions($config['conditions']);
            $errors = array_merge($errors, $conditionErrors);
        }

        // Validate fields
        if (!empty($config['fields'])) {
            $fieldErrors = $this->validateFields($config['fields'], $config['data_source_id']);
            $errors = array_merge($errors, $fieldErrors);
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    /**
     * Apply joins to the query.
     */
    protected function applyJoins(Builder $query, array $joins): Builder
    {
        foreach ($joins as $join) {
            $type = $join['type'] ?? 'inner';
            $table = $join['table'];
            $first = $join['first'];
            $operator = $join['operator'] ?? '=';
            $second = $join['second'];

            switch ($type) {
                case 'left':
                    $query->leftJoin($table, $first, $operator, $second);
                    break;
                case 'right':
                    $query->rightJoin($table, $first, $operator, $second);
                    break;
                case 'inner':
                default:
                    $query->join($table, $first, $operator, $second);
                    break;
            }
        }

        return $query;
    }

    /**
     * Apply conditions to the query.
     */
    protected function applyConditions(Builder $query, array $conditions, array $parameters = []): Builder
    {
        foreach ($conditions as $condition) {
            $field = $condition['field'];
            $operator = $condition['operator'];
            $value = $condition['value'];
            $logic = $condition['logic'] ?? 'and';

            // Replace parameter placeholders
            if (is_string($value) && strpos($value, '{{') !== false) {
                $value = $this->replaceParameterPlaceholders($value, $parameters);
            }

            // Apply condition based on operator
            switch ($operator) {
                case 'equals':
                    $query = $logic === 'or' ? $query->orWhere($field, '=', $value) : $query->where($field, '=', $value);
                    break;
                case 'not_equals':
                    $query = $logic === 'or' ? $query->orWhere($field, '!=', $value) : $query->where($field, '!=', $value);
                    break;
                case 'greater_than':
                    $query = $logic === 'or' ? $query->orWhere($field, '>', $value) : $query->where($field, '>', $value);
                    break;
                case 'less_than':
                    $query = $logic === 'or' ? $query->orWhere($field, '<', $value) : $query->where($field, '<', $value);
                    break;
                case 'greater_or_equal':
                    $query = $logic === 'or' ? $query->orWhere($field, '>=', $value) : $query->where($field, '>=', $value);
                    break;
                case 'less_or_equal':
                    $query = $logic === 'or' ? $query->orWhere($field, '<=', $value) : $query->where($field, '<=', $value);
                    break;
                case 'like':
                    $query = $logic === 'or' ? $query->orWhere($field, 'like', "%{$value}%") : $query->where($field, 'like', "%{$value}%");
                    break;
                case 'not_like':
                    $query = $logic === 'or' ? $query->orWhere($field, 'not like', "%{$value}%") : $query->where($field, 'not like', "%{$value}%");
                    break;
                case 'in':
                    $values = is_array($value) ? $value : explode(',', $value);
                    $query = $logic === 'or' ? $query->orWhereIn($field, $values) : $query->whereIn($field, $values);
                    break;
                case 'not_in':
                    $values = is_array($value) ? $value : explode(',', $value);
                    $query = $logic === 'or' ? $query->orWhereNotIn($field, $values) : $query->whereNotIn($field, $values);
                    break;
                case 'between':
                    $values = is_array($value) ? $value : explode(',', $value);
                    if (count($values) === 2) {
                        $query = $logic === 'or' ? $query->orWhereBetween($field, $values) : $query->whereBetween($field, $values);
                    }
                    break;
                case 'not_between':
                    $values = is_array($value) ? $value : explode(',', $value);
                    if (count($values) === 2) {
                        $query = $logic === 'or' ? $query->orWhereNotBetween($field, $values) : $query->whereNotBetween($field, $values);
                    }
                    break;
                case 'is_null':
                    $query = $logic === 'or' ? $query->orWhereNull($field) : $query->whereNull($field);
                    break;
                case 'is_not_null':
                    $query = $logic === 'or' ? $query->orWhereNotNull($field) : $query->whereNotNull($field);
                    break;
            }
        }

        return $query;
    }

    /**
     * Apply field selection to the query.
     */
    protected function applyFieldSelection(Builder $query, array $fields): Builder
    {
        $selectFields = [];

        foreach ($fields as $field) {
            if (is_string($field)) {
                $selectFields[] = $field;
            } elseif (is_array($field)) {
                $selectFields[] = $field['field'] . (isset($field['alias']) ? ' as ' . $field['alias'] : '');
            }
        }

        return $query->select($selectFields);
    }

    /**
     * Apply group by to the query.
     */
    protected function applyGroupBy(Builder $query, array $groupBy): Builder
    {
        foreach ($groupBy as $field) {
            $query->groupBy($field);
        }

        return $query;
    }

    /**
     * Apply having conditions to the query.
     */
    protected function applyHaving(Builder $query, array $having, array $parameters = []): Builder
    {
        foreach ($having as $condition) {
            $field = $condition['field'];
            $operator = $condition['operator'];
            $value = $condition['value'];

            // Replace parameter placeholders
            if (is_string($value) && strpos($value, '{{') !== false) {
                $value = $this->replaceParameterPlaceholders($value, $parameters);
            }

            $query->having($field, $operator, $value);
        }

        return $query;
    }

    /**
     * Apply order by to the query.
     */
    protected function applyOrderBy(Builder $query, array $orderBy): Builder
    {
        foreach ($orderBy as $order) {
            $field = $order['field'];
            $direction = $order['direction'] ?? 'asc';
            $query->orderBy($field, $direction);
        }

        return $query;
    }

    /**
     * Replace parameter placeholders in value.
     */
    protected function replaceParameterPlaceholders(string $value, array $parameters): string
    {
        foreach ($parameters as $key => $paramValue) {
            $value = str_replace('{{' . $key . '}}', $paramValue, $value);
        }

        return $value;
    }

    /**
     * Validate joins configuration.
     */
    protected function validateJoins(array $joins): array
    {
        $errors = [];

        foreach ($joins as $index => $join) {
            if (empty($join['table'])) {
                $errors[] = "Join {$index}: Table is required";
            }
            if (empty($join['first'])) {
                $errors[] = "Join {$index}: First field is required";
            }
            if (empty($join['second'])) {
                $errors[] = "Join {$index}: Second field is required";
            }
        }

        return $errors;
    }

    /**
     * Validate conditions configuration.
     */
    protected function validateConditions(array $conditions): array
    {
        $errors = [];

        foreach ($conditions as $index => $condition) {
            if (empty($condition['field'])) {
                $errors[] = "Condition {$index}: Field is required";
            }
            if (empty($condition['operator'])) {
                $errors[] = "Condition {$index}: Operator is required";
            }
            if (!isset($condition['value']) && !in_array($condition['operator'], ['is_null', 'is_not_null'])) {
                $errors[] = "Condition {$index}: Value is required";
            }
        }

        return $errors;
    }

    /**
     * Validate fields configuration.
     */
    protected function validateFields(array $fields, int $dataSourceId): array
    {
        $errors = [];
        $dataSource = DataSource::find($dataSourceId);

        if (!$dataSource) {
            return ['Data source not found'];
        }

        $availableFields = array_keys($dataSource->getAvailableFields());

        foreach ($fields as $index => $field) {
            $fieldName = is_string($field) ? $field : $field['field'];
            
            if (!in_array($fieldName, $availableFields)) {
                $errors[] = "Field {$index}: '{$fieldName}' not available in data source";
            }
        }

        return $errors;
    }
} 