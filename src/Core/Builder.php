<?php

namespace Mendrika\MyOrm\Core;

use Mendrika\MyOrm\Trait\LauchRequest;
use Mendrika\MyOrm\Trait\ORMPrepare;

class Builder
{
    use ORMPrepare, LauchRequest;

    public string $tableName;
    public string $action;
    public ?string $cols;
    public ?array $conditions;
    public ?array $data;
    public ?array $options;


    public function __construct(
        string $tableName = "",
        string $action = "SELECT",
        string|array $cols = "*",
        ?array $conditions = null,
        ?array $data = null,
        ?array $options = null,

    )
    {
        $this->tableName = $tableName;
        $this->action = $action;
        $this->cols = $cols;
        $this->conditions = $conditions;
        $this->data = $data;
        $this->options = $options;
    }

    public function get(string|array $cols = "*")
    {   
        $request = $this->request(
            $this->prepareBaseRequest($this->action, $cols, $this->tableName),
            $this->prepareCondition($this->conditions),
        );

        print_r($request);

        return $this->launch($request);
    }

    public function set(array $data) 
    {
        $request = $this->request(
            $this->prepareBaseRequest($this->action, "", $this->tableName, $data),
            $this->prepareCondition($this->conditions),
        );

        print_r($request);

        return $this->launch($request);
    }

    public function where(string $col, string $operator, string|int $value): static
    {
        $this->conditions[] = [
            $col, $operator, $value
        ];

        return $this;
    }

}