<?php

namespace Mendrika\MyOrm\Core;

class Model 
{

    protected static $table = "";

    protected static $primary_key = "id";

    protected static $cols_fillable = [];

    protected static function current_fillable(): array
    {
        return self::$cols_fillable;
    }

    protected static function current_table(): string
    {
        return self::$table;
    }

    protected static function current_primary_key(): string
    {
        return self::$primary_key;
    }

    public static function getFillable(): array
    {
        return static::current_fillable();
    }

    public static function getTable(): string
    {
        return static::current_table();
    }

    public static function getPrimaryKey(): string
    {
        return static::current_primary_key();
    }
    
    public static function where(string $col, string $operator, string|int $value)
    {
        return new Builder(
            tableName:self::getTable(),
            conditions:[
                [$col, $operator, $value]
            ]
        );
    }

    public static function all(string|array $cols = "*")
    {
        return new Builder(
            tableName:self::getTable(),
            action:"SELECT"
        )->get($cols);
    }

    public static function update(?array $data = null)
    {
        $builder = new Builder(
            tableName:self::getTable(),
            action:"UPDATE",
        );
        if($data) $builder->data = $data;

        return $builder;
    } 

    public static function new(array $data) 
    {
        $builder = new Builder(
            tableName:self::getTable(),
            cols:self::getFillable(),
            action:"INSERT"
        );

        $builder->data = $data;

        return $builder->new();
    }
 
}