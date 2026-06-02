<?php

namespace Mendrika\MyOrm\Trait;

trait ORMPrepare
{
    public function prepareCondition(?array $conditions)
    {
        if ($conditions) {
            $res = "WHERE ";

            $lenght = count($conditions);
            
            for($i = 0; $i < $lenght; $i++) {
                $tmp = $conditions[$i][0] . " " .  $conditions[$i][1] . " " .  "'".$conditions[$i][2]."'";
                $res .= $tmp;
                if ($i + 1 < $lenght)
                    $res .= " AND ";
            }

            return $res;
        }
        return null;
    }

    public function prepareData(array $data) 
    {
        $set = [];
        foreach ($data as $col => $value) {
            $set[] = "$col = '$value'";
        }
        $set_clause = implode(", ", $set);

        return $set_clause;
    }

    public function prepareCols(string|array $cols = "*")
    {
        if(is_array($cols)) {
            $cols = implode(", ", $cols);
        }

        return $cols;
    }

    public function prepareBaseRequest(string $action, string|array $cols = "*", string $tableName, array $data = [])
    {
        $res = "";

        switch ($action) {
            case 'SELECT':
                $res .= $action . " " . $this->prepareCols($cols) . " FROM " . $tableName;
                break;
            
            case 'UPDATE':
                $res .= $action . " " . $tableName . " SET " . $this->prepareData($data);
                break;
        }
        
        return $res;
    }

    /**
     * class Request 
     *  $request 
     *  $params[]
     */
    public function request(string $base, ?string $conditions, string $options = "")
    {
        $res = $base;
        if ($conditions) {
            $res .= " " . $conditions;
        }

        if ($options) {
            $res .= " " . $options;
        }

        return $res . "\n";
    }
}