<?php

namespace Mendrika\MyOrm\Entity;

class ORMRequest
{
    public string $tableName;
    public string $action;
    public ?array $cols;
    public ?array $conditions;
    public ?array $options;


    public function __construct(
        string $tableName = "",
        string $action = "SELECT",
        ?array $cols = null,
        ?array $conditions = null,
        ?array $options = null,

    )
    {
        $this->tableName = $tableName;
        $this->action = $action;
        $this->cols = $cols;
        $this->conditions = $conditions;
        $this->options = $options;
    }
}