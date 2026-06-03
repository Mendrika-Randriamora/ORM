# Architecture Guide

## Overview

MyORM follows a clean architecture pattern with clear separation of concerns. This document outlines the design and structure of the ORM.

## Architecture Diagram

```
┌─────────────────────────────────────────────────────┐
│                  Models Layer                        │
│              (User, Product, etc.)                   │
│          Extends from Core\Model                     │
└──────────────┬──────────────────────────────────────┘
               │
┌──────────────▼──────────────────────────────────────┐
│                Builder (Query Builder)               │
│          Fluent interface for building queries       │
│        Uses LauchRequest & ORMPrepare traits        │
└──────────────┬──────────────────────────────────────┘
               │
┌──────────────▼──────────────────────────────────────┐
│               Request Class                          │
│          Translates Builder to SQL                   │
│        Prepares query string and params              │
└──────────────┬──────────────────────────────────────┘
               │
┌──────────────▼──────────────────────────────────────┐
│             Database Class                           │
│          PDO Connection Manager                      │
│        Singleton pattern for connection              │
└──────────────┬──────────────────────────────────────┘
               │
┌──────────────▼──────────────────────────────────────┐
│             Database Server                          │
│          SQLite / MySQL / PostgreSQL                 │
└─────────────────────────────────────────────────────┘
```

## Layer Responsibilities

### 1. Model Layer

**File:** [src/Core/Model.php](../src/Core/Model.php)

**Responsibility:** Define table structure and provide static query entry points.

**Key Features:**
- Defines table name, primary key, and fillable columns
- Provides static methods: `all()`, `where()`, `new()`, `update()`
- Acts as a facade to the Builder class

**Example:**
```php
class User extends Model {
    protected static $table = "users";
    protected static $primary_key = "id";
    protected static $cols_fillable = ["name", "age", "email"];
}
```

### 2. Builder Layer

**File:** [src/Core/Builder.php](../src/Core/Builder.php)

**Responsibility:** Build SQL queries using a fluent interface.

**Key Features:**
- Stores query components (table, action, columns, conditions, etc.)
- Supports method chaining
- Delegates SQL generation to Request class
- Delegates query execution to LauchRequest trait

**Query Flow:**
```php
User::where("age", ">=", 18)          // Creates Builder with condition
    ->orderBy("age", "DESC")           // Adds ORDER BY to Builder
    ->limit(10)                        // Adds LIMIT to Builder
    ->get();                           // Executes query
```

### 3. Request Layer

**File:** [src/Core/Request.php](../src/Core/Request.php)

**Responsibility:** Convert Builder objects into SQL queries.

**Key Features:**
- Generates SQL query strings
- Prepares parameters for prepared statements
- Calls ORMPrepare trait methods for query components

**Methods:**
- `build(Builder $builder)` - Returns array `[sql_string, params]`

### 4. Database Layer

**File:** [src/Core/Database.php](../src/Core/Database.php)

**Responsibility:** Manage database connection using PDO.

**Key Features:**
- Singleton pattern for single connection
- Configurable DSN for different database servers
- Returns PDO connection instance

**Connection Management:**
```php
// Lazy initialization - connection created on first use
$pdo = Database::connexion();
```

### 5. Trait Layer

**ORMPrepare Trait** ([src/Trait/ORMPrepare.php](../src/Trait/ORMPrepare.php))

Prepares SQL query components:
- `prepareCondition()` - Builds WHERE clause
- `prepareData()` - Builds SET clause
- `prepareCols()` - Formats column list
- `prepareBaseRequest()` - Assembles complete query

**LauchRequest Trait** ([src/Trait/LauchRequest.php](../src/Trait/LauchRequest.php))

Executes queries:
- `pdo()` - Returns database connection
- `launch()` - Executes prepared statement

## Data Flow

### SELECT Query Flow

```
User::where("age", ">=", 18)
      ↓
Model::where() creates Builder
      ↓
User::where("age", ">=", 18)->get()
      ↓
Builder::get() calls Request::build()
      ↓
Request::build() uses ORMPrepare to build SQL
      ↓
Request returns [sql_string, params]
      ↓
Builder::launch() executes prepared statement
      ↓
LaunchRequest::launch() returns results
      ↓
Results returned to user
```

### INSERT Query Flow

```
User::new(["name" => "John", "age" => 25])
      ↓
Model::new() creates Builder with INSERT action
      ↓
Builder::new() calls Request::build()
      ↓
Request generates INSERT SQL
      ↓
Builder::launch() executes
      ↓
Results returned
```

## Class Relationships

```
┌─────────────────────────────────┐
│         Model (Base Class)       │
│  - all()                         │
│  - where()                       │
│  - new()                         │
│  - update()                      │
└────────────┬────────────────────┘
             │
             │ extends
             ▼
┌─────────────────────────────────┐
│    User (Custom Model)           │
│  - $table = "users"              │
│  - $cols_fillable = [...]        │
└─────────────────────────────────┘

┌─────────────────────────────────┐
│        Builder Class              │
│  Uses: ORMPrepare, LaunchRequest │
│  - where()                        │
│  - get()                          │
│  - set()                          │
│  - delete()                       │
│  - limit()                        │
│  - orderBy()                      │
└────────────┬────────────────────┘
             │
             │ uses
             ▼
┌─────────────────────────────────┐
│      Request Class               │
│  - build(Builder)                │
└─────────────────────────────────┘

┌─────────────────────────────────┐
│    Database Class                │
│  - connexion(): PDO              │
└─────────────────────────────────┘
```

## Design Patterns Used

### 1. **Fluent Interface Pattern**

Builder class uses method chaining for readable query syntax:

```php
User::where("age", ">=", 18)
    ->orderBy("age", "DESC")
    ->limit(10)
    ->get();
```

### 2. **Singleton Pattern**

Database class uses singleton for single connection:

```php
private static ?\PDO $pdo = null;

public static function connexion(): \PDO {
    if(!self::$pdo)
        self::$pdo = new \PDO(self::$dsn);
    return self::$pdo;
}
```

### 3. **Trait Pattern**

Composition through traits for shared functionality:

```php
class Builder {
    use ORMPrepare, LaunchRequest;
}
```

### 4. **Facade Pattern**

Model class provides simplified interface to complex subsystems:

```php
class Model {
    public static function where($col, $operator, $value) {
        return new Builder(...);
    }
}
```

### 5. **Factory Pattern**

Model methods create Builder instances:

```php
public static function where($col, $operator, $value) {
    return new Builder(
        tableName: self::getTable(),
        conditions: [[$col, $operator, $value]]
    );
}
```

## Database Support

### Supported Databases

1. **SQLite** (default)
2. **MySQL/MariaDB**
3. **PostgreSQL**
4. **Any PDO-supported database**

### Configuration

Edit `Database.php` to change database:

```php
// SQLite
private static string $dsn = "sqlite:db.sqlite";

// MySQL
private static string $dsn = "mysql:host=localhost;dbname=mydb";

// PostgreSQL
private static string $dsn = "pgsql:host=localhost;dbname=mydb";
```

## Extension Points

### Creating Custom Models

```php
class Product extends Model {
    protected static $table = "products";
    protected static $primary_key = "id";
    protected static $cols_fillable = ["name", "price", "stock"];
}
```

### Custom Query Methods

```php
class User extends Model {
    public static function adults() {
        return self::where("age", ">=", 18);
    }
    
    public static function active() {
        return self::where("status", "=", "active");
    }
}

// Usage
$activeAdults = User::adults()->active()->get();
```

## Performance Considerations

1. **Use Prepared Statements** - Automatically prevents SQL injection
2. **Select Specific Columns** - Don't use "*" unless necessary
3. **Use LIMIT** - For large result sets
4. **Index Database Columns** - For frequently queried columns
5. **Cache Connections** - Singleton pattern reuses PDO connection

## Security

1. **Prepared Statements** - All queries use prepared statements
2. **Type Hinting** - Enforces correct parameter types
3. **Fillable Columns** - Explicit definition prevents mass assignment
4. **Input Validation** - Validate data before passing to ORM

## Limitations and Future Improvements

### Current Limitations

- No relationship support (hasMany, belongsTo, etc.)
- No transaction support
- Limited query builder features
- Manual SQL building in some cases

### Possible Future Enhancements

- Relationship support
- Transaction handling
- Query optimization
- Caching layer
- Migration system
- Validation framework

---

For API details, see [API.md](API.md).
For examples, see [EXAMPLES.md](EXAMPLES.md).
