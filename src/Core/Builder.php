<?php

namespace Mendrika\MyOrm\Core;

use Mendrika\MyOrm\Trait\LauchRequest;
use Mendrika\MyOrm\Trait\ORMPrepare;

class Builder
{
    use ORMPrepare, LauchRequest;

    public string $tableName;
    public string $action;
    public string|array $cols;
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
        $this->action = "SELECT";
        $this->cols = $cols;
        $req = new Request();

        print_r($req->build($this));
        print_r($this);

        return $this->launch($req->build($this));
    }

    public function count() 
    {
        $this->action = "COUNT";
        $req = new Request();

        print_r($req->build($this));

        // I don't have any solution
        // return array_values($this->launch($req->build($this))[0])[0];        
        return $this->launch($req->build($this))[0][$this->tableName];
    }

    public function set(?array $data = null) 
    {
        if($data) $this->data = $data;
        $req = new Request();

        print_r($req->build($this));
        return $this->launch($req->build($this));
    }

    public function new()
    {
        $req = new Request();

        return $this->launch($req->build($this));
    }

    public function delete()
    {
        $this->action = "DELETE";
        $req = new Request();

        print_r($req->build($this));
        return $this->launch($req->build($this));
    }

    public function where(string $col, string $operator, string|int $value): static
    {
        $this->conditions[] = [
            $col, $operator, $value
        ];

        return $this;
    }


    public function limit(int|string $limit)
    {
        $this->options[] = "LIMIT $limit";

        return $this;
    }

    public function orderBy(string $col, string $sense = "ASC")
    {
        $this->options[] = "ORDER BY $col $sense";

        return $this;
    }
}