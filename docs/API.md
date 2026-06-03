# API Reference

## Table of Contents

1. [Model Class](#model-class)
2. [Builder Class](#builder-class)
3. [Database Class](#database-class)
4. [Request Class](#request-class)
5. [Traits](#traits)

---

## Model Class

**File:** [src/Core/Model.php](../src/Core/Model.php)

**Namespace:** `Mendrika\MyOrm\Core`

The `Model` class is the base class for all models. It provides static methods for querying and manipulating data.

### Properties

```php
protected static $table = "";              // Table name
protected static $primary_key = "id";      // Primary key column
protected static $cols_fillable = [];      // Fillable columns
```

### Methods

#### `all(): array`

Retrieves all records from the table.

```php
$users = User::all();
```

**Returns:** Array of associative arrays representing records.

---

#### `where(string $col, string $operator, string|int $value): Builder`

Creates a query with a WHERE condition.

```php
$users = User::where("age", ">=", 18);
```

**Parameters:**
- `$col` - Column name
- `$operator` - Comparison operator (=, !=, >, <, >=, <=, LIKE, etc.)
- `$value` - Value to compare

**Returns:** `Builder` instance for method chaining.

---

#### `update(?array $data = null): Builder`

Creates an UPDATE query.

```php
$builder = User::update([
    "age" => 25,
    "name" => "John"
]);
```

**Parameters:**
- `$data` - Associative array of column => value pairs

**Returns:** `Builder` instance for method chaining.

---

#### `new(array $data): array`

Creates and inserts a new record.

```php
User::new([
    "name" => "John",
    "age" => 25,
    "weight" => 75
]);
```

**Parameters:**
- `$data` - Associative array of column => value pairs

**Returns:** Result of the INSERT operation.

---

#### `getFillable(): array`

Returns the fillable columns for the model.

```php
$fillable = User::getFillable();
```

**Returns:** Array of fillable column names.

---

#### `getTable(): string`

Returns the table name.

```php
$table = User::getTable();
```

**Returns:** Table name string.

---

#### `getPrimaryKey(): string`

Returns the primary key column name.

```php
$pk = User::getPrimaryKey();
```

**Returns:** Primary key column name.

---

## Builder Class

**File:** [src/Core/Builder.php](../src/Core/Builder.php)

**Namespace:** `Mendrika\MyOrm\Core`

The `Builder` class provides a fluent interface for building and executing database queries.

### Properties

```php
public string $tableName;           // Target table
public string $action;              // SQL action (SELECT, INSERT, UPDATE, DELETE)
public string|array $cols;          // Columns to select
public ?array $conditions;          // WHERE conditions
public ?array $data;                // Data for INSERT/UPDATE
public ?array $options;             // Query options (LIMIT, ORDER BY)
```

### Constructor

```php
public function __construct(
    string $tableName = "",
    string $action = "SELECT",
    string|array $cols = "*",
    ?array $conditions = null,
    ?array $data = null,
    ?array $options = null
)
```

### Methods

#### `where(string $col, string $operator, string|int $value): Builder`

Adds a WHERE condition to the query.

```php
$builder = User::where("age", ">=", 18)
               ->where("name", "=", "John");
```

**Parameters:**
- `$col` - Column name
- `$operator` - Comparison operator
- `$value` - Value to compare

**Returns:** `Builder` instance for method chaining.

---

#### `get(string|array $cols = "*"): array`

Executes a SELECT query.

```php
$users = User::where("age", ">=", 18)->get();
$specific = User::where("age", ">=", 18)->get(["name", "age"]);
```

**Parameters:**
- `$cols` - Column(s) to select (default: "*")

**Returns:** Array of records.

---

#### `set(?array $data = null): array`

Executes an UPDATE query.

```php
User::update(["age" => 26])
    ->where("name", "=", "John")
    ->set();
```

**Parameters:**
- `$data` - Optional data to update

**Returns:** Result of the UPDATE operation.

---

#### `delete(): array`

Executes a DELETE query.

```php
User::where("name", "=", "John")->delete();
```

**Returns:** Result of the DELETE operation.

---

#### `limit(int|string $limit): Builder`

Adds a LIMIT clause to the query.

```php
User::all()->limit(10);
```

**Parameters:**
- `$limit` - Maximum number of records

**Returns:** `Builder` instance for method chaining.

---

#### `orderBy(string $col, string $sense = "ASC"): Builder`

Adds an ORDER BY clause to the query.

```php
User::all()
    ->orderBy("age", "DESC")
    ->limit(5);
```

**Parameters:**
- `$col` - Column to order by
- `$sense` - Sort direction ("ASC" or "DESC", default: "ASC")

**Returns:** `Builder` instance for method chaining.

---

#### `new(): array`

Executes an INSERT query.

```php
$builder = new Builder(
    tableName: "users",
    action: "INSERT",
    cols: ["name", "age", "weight"]
);
$builder->data = ["name" => "John", "age" => 25, "weight" => 75];
$result = $builder->new();
```

**Returns:** Result of the INSERT operation.

---

## Database Class

**File:** [src/Core/Database.php](../src/Core/Database.php)

**Namespace:** `Mendrika\MyOrm\Core`

The `Database` class manages database connections.

### Properties

```php
private static ?\PDO $pdo = null;           // PDO connection instance
private static string $dsn = "sqlite:db.sqlite";  // Database connection string
```

### Methods

#### `connexion(): PDO`

Gets or creates a PDO connection to the database.

```php
$pdo = Database::connexion();
```

**Returns:** PDO connection instance.

---

## Request Class

**File:** [src/Core/Request.php](../src/Core/Request.php)

**Namespace:** `Mendrika\MyOrm\Core`

The `Request` class builds SQL queries from Builder objects.

### Methods

#### `build(Builder $builder): array`

Builds SQL query and parameters from a Builder instance.

```php
$req = new Request();
$queryAndParams = $req->build($builder);
```

**Parameters:**
- `$builder` - Builder instance

**Returns:** Array containing [SQL query string, parameters array]

---

## Traits

### LauchRequest Trait

**File:** [src/Trait/LauchRequest.php](../src/Trait/LauchRequest.php)

**Namespace:** `Mendrika\MyOrm\Trait`

Handles query execution.

#### Methods

##### `pdo(): ?PDO`

Returns the PDO connection.

```php
$pdo = $this->pdo();
```

**Returns:** PDO instance or null.

---

##### `launch(array $request): array`

Executes a prepared statement.

```php
$result = $this->launch([$sql, $params]);
```

**Parameters:**
- `$request` - Array containing [SQL query, parameters]

**Returns:** Array of results.

---

### ORMPrepare Trait

**File:** [src/Trait/ORMPrepare.php](../src/Trait/ORMPrepare.php)

**Namespace:** `Mendrika\MyOrm\Trait`

Prepares query components.

#### Methods

##### `prepareCondition(?array $conditions): ?string`

Builds WHERE clause from conditions array.

```php
$where = $this->prepareCondition([
    ["age", ">=", 18],
    ["name", "=", "John"]
]);
```

**Returns:** WHERE clause string or null.

---

##### `prepareData(array $data): string`

Builds SET clause from data array.

```php
$set = $this->prepareData(["age" => 25, "name" => "John"]);
```

**Returns:** SET clause string.

---

##### `prepareCols(string|array $cols = "*"): string`

Converts columns array to comma-separated string.

```php
$cols = $this->prepareCols(["name", "age", "email"]);
```

**Returns:** Comma-separated columns string.

---

##### `prepareBaseRequest(string $action, string|array $cols = "*", string $tableName, array $data = []): array`

Builds the complete SQL query.

**Returns:** Array containing [SQL query, parameters]

---

## Usage Examples

### Basic Query

```php
use Mendrika\MyOrm\Models\User;

// SELECT all
$all = User::all();

// SELECT with WHERE
$adults = User::where("age", ">=", 18)->get();

// SELECT specific columns
$names = User::all()->get(["name", "email"]);
```

### Complex Query

```php
$result = User::where("age", ">=", 18)
              ->where("weight", "<", 80)
              ->orderBy("age", "DESC")
              ->limit(10)
              ->get();
```

### INSERT

```php
User::new([
    "name" => "John Doe",
    "age" => 25,
    "weight" => 75
]);
```

### UPDATE

```php
User::update([
    "age" => 26,
    "weight" => 77
])
    ->where("name", "=", "John Doe")
    ->set();
```

### DELETE

```php
User::where("name", "=", "John Doe")
    ->delete();
```
