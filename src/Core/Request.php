<?php

namespace Mendrika\MyOrm\Core;

class Request
{
    public string $request = "";
    public array $params = [];

    public function getRequest(Builder $builder)
    {
        print_r($builder);

        return 1;
    }

    public function formatColumn(Builder $builder)
    {
        $cols = $builder->cols;
        if($cols) {
            if(is_array($cols)) {
                $cols = implode(", ", $cols);
            }

            return $cols;
        }
    }

    public function formatCondition(Builder $builder)
    {
        $conditions = $builder->conditions;
        if ($conditions) {
            $res = "WHERE ";

            $length = count($conditions);
            
            for ($i = 0; $i < $length; $i++) {

                $column = $conditions[$i][0];
                $operator = $conditions[$i][1];
                $value = $conditions[$i][2];
                $param_col = $column . "_condition";

                $res .= "$column $operator :$param_col";

                $this->params[$param_col] = $value;

                if ($i + 1 < $length) {
                    $res .= " AND ";
                }
            }

            return $res;
        }
    } 

    public function formatOptions(Builder $builder) 
    {
        $opts = "";
        echo "ok opts \n";

        if ($builder->options)
            foreach ($builder->options as $key => $value) {
                $opts .= " ". $value;
            }
        return $opts;
    }

    public function formatData(Builder $builder, bool $noName = false)
    {
        $set = [];
        $data = $builder->data;
    
        foreach ($data as $col => $value) {
            $param_col = $col . "_data";
            if($noName)
                $set[] = ":$param_col";
            else
                $set[] = "$col = :$param_col";
                
            $this->params[$param_col] = $value;
        }
        $set_clause = implode(", ", $set);

        return $set_clause;
    } 

    public function formatBaseRequest(Builder $builder)
    {
        $res = "";
        $action = $builder->action;

        switch ($action) {
            case 'SELECT':
                $res .= $action . " " . $this->formatColumn($builder) . " FROM " . $builder->tableName;
                break;

            case 'COUNT':
                $res .= "SELECT count(*) AS " . $builder->tableName . " FROM " . $builder->tableName;
                break;
            
            case 'UPDATE':
                $res .= $action . " " . $builder->tableName . " SET " . $this->formatData($builder);
                break;

            case 'INSERT':
                $res .= $action . " INTO " . $builder->tableName . "(" . $this->formatColumn($builder) . ") VALUES (". $this->formatData($builder, true) . ")";
                break;

            case 'DELETE':
                $res .= $action . " FROM " . $builder->tableName;
                break;
        }
        
        return $res;   
    }

    public function build(Builder $builder)
    {
        $base = $this->formatBaseRequest($builder);
        $conditions = $this->formatCondition($builder);
        $opts = $this->formatOptions($builder);

        if ($builder->conditions)
            $base .= " " . $conditions;

        if ($builder->options)
            $base .= " " . $opts;

        return [$base, $this->params];
    }
}