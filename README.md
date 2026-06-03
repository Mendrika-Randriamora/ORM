# MyORM - Simple PHP Database ORM

A lightweight, easy-to-use Object-Relational Mapping (ORM) library for PHP that simplifies database operations with an intuitive query builder interface.

## Features

- 🚀 Simple and intuitive API
- 📝 Fluent query builder interface
- 🔄 Support for SELECT, INSERT, UPDATE, and DELETE operations
- 🏗️ Model-based architecture
- 🔐 Prepared statements for security
- 📦 PSR-4 autoloading support
- 🗄️ SQLite database support

## Installation

### Requirements

- PHP 8.0 or higher
- Composer

### Setup

1. Clone or download the project:
```bash
cd your-project-directory
```

2. Install dependencies (if any):
```bash
composer install
```

3. Include the autoloader in your project:
```php
require_once "./vendor/autoload.php";
```

## Quick Start

### 1. Define a Model

Create a model by extending the `Model` class:

```php
<?php

namespace Mendrika\MyOrm\Models;

use Mendrika\MyOrm\Core\Model;

class User extends Model
{
    protected static $table = "users";
    protected static $primary_key = "id";
    protected static $cols_fillable = [
        "name",
        "age",
        "weight"
    ];
}
```

### 2. Configure Database Connection

The database connection is configured in [src/Core/Database.php](src/Core/Database.php):

```php
private static string $dsn = "sqlite:db.sqlite";
```

Modify the `$dsn` to connect to your database.

### 3. Basic Operations

#### Select All Records

```php
$users = User::all();
```

#### Select with Conditions

```php
$users = User::where("age", ">=", "18")
            ->get();
```

#### Select with Multiple Conditions

```php
$users = User::where("age", ">=", "18")
            ->where("name", "=", "John")
            ->get();
```

#### Select with Ordering and Limit

```php
$users = User::where("age", ">=", "18")
            ->orderBy("age", "ASC")
            ->limit(10)
            ->get();
```

#### Create a New Record

```php
User::new([
    "name" => "John Doe",
    "age" => 25,
    "weight" => 75
]);
```

#### Update Records

```php
User::update([
    "name" => "Jane Doe",
    "age" => 26
])
    ->where("name", "=", "John Doe")
    ->set();
```

#### Delete Records

```php
User::where("name", "=", "John Doe")
    ->delete();
```

## API Reference

### Model Class

#### Static Methods

| Method | Description | Returns |
|--------|-------------|---------|
| `all()` | Retrieves all records from the table | `array` |
| `where($col, $operator, $value)` | Creates a query with a WHERE condition | `Builder` |
| `new($data)` | Creates and inserts a new record | `array` |
| `update($data)` | Creates an UPDATE query | `Builder` |

#### Static Properties

- `$table` - The database table name
- `$primary_key` - The primary key column (default: "id")
- `$cols_fillable` - Array of fillable column names

### Builder Class

#### Methods

| Method | Description | Returns |
|--------|-------------|---------|
| `where($col, $operator, $value)` | Add a WHERE condition | `Builder` |
| `get($cols)` | Execute SELECT query | `array` |
| `set($data)` | Execute UPDATE query | `array` |
| `delete()` | Execute DELETE query | `array` |
| `limit($limit)` | Add LIMIT clause | `Builder` |
| `orderBy($col, $sense)` | Add ORDER BY clause | `Builder` |

#### Properties

- `$tableName` - Target table name
- `$action` - SQL action (SELECT, INSERT, UPDATE, DELETE)
- `$cols` - Columns to select
- `$conditions` - WHERE conditions
- `$data` - Data for INSERT/UPDATE
- `$options` - Query options (LIMIT, ORDER BY, etc.)

## Project Structure

```
MyORM/
├── src/
│   ├── Core/
│   │   ├── Model.php          # Base model class
│   │   ├── Builder.php        # Query builder
│   │   ├── Database.php       # Database connection
│   │   └── Request.php        # Request handler
│   ├── Entity/
│   │   └── ORMRequest.php     # ORM request entity
│   ├── Models/
│   │   └── User.php           # Example model
│   └── Trait/
│       ├── LauchRequest.php   # Request execution trait
│       └── ORMPrepare.php     # Query preparation trait
├── vendor/                    # Composer dependencies
├── index.php                  # Example usage
├── composer.json              # Composer configuration
└── README.md                  # Documentation
```

## Examples

### Example 1: Fetch Users Over 18

```php
use Mendrika\MyOrm\Models\User;

$adults = User::where("age", ">=", "18")
               ->orderBy("age", "ASC")
               ->limit(5)
               ->get();

foreach ($adults as $user) {
    echo "Name: " . $user['name'] . ", Age: " . $user['age'] . "\n";
}
```

### Example 2: Create and Update Records

```php
// Create a new user
User::new([
    "name" => "Alice",
    "age" => 28,
    "weight" => 65
]);

// Update the user
User::update([
    "age" => 29,
    "weight" => 67
])
    ->where("name", "=", "Alice")
    ->set();
```

### Example 3: Delete Records

```php
// Delete a specific user
User::where("name", "=", "Alice")
    ->delete();
```

## Security Considerations

This ORM uses prepared statements to prevent SQL injection. However, ensure:

- Always validate and sanitize user input before passing to queries
- Use appropriate data types in conditions
- Keep database credentials secure
- Implement proper authentication and authorization

## Contributing

Contributions are welcome! Please feel free to submit pull requests or report issues.

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Author

**Mendrika-Randriamora**
- Email: mendrika.randriamora13@gmail.com

## Support

For questions, issues, or suggestions, please contact the author or open an issue in the repository.

---

**Last Updated:** June 3, 2026
