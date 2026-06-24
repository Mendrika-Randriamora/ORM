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

### Count 

```php
$count = User::where("age", ">=", "18")
            ->count();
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
| `count()` | Count model | `array` |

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

## Quick Reference

### Operators Reference

| Operator | Example |
|----------|---------|
| `=` | `where("age", "=", 18)` |
| `!=` | `where("age", "!=", 18)` |
| `>` | `where("age", ">", 18)` |
| `<` | `where("age", "<", 65)` |
| `>=` | `where("age", ">=", 18)` |
| `<=` | `where("age", "<=", 65)` |
| `LIKE` | `where("name", "LIKE", "Jo%")` |

### Common Patterns

```php
// Check if record exists
$user = User::where("email", "=", "test@example.com")->get();
if (!empty($user)) {
    echo "User exists!";
}

// Get first record
$users = User::where("name", "=", "John")->get();
$first = $users[0] ?? null;

// Count records
$all = User::all();
$total = count($all);

// Get latest records
$latest = User::all()->orderBy("id", "DESC")->limit(10)->get();
```

## Architecture Overview

MyORM follows a clean architecture pattern with clear separation of concerns:

```
Models Layer (User, Product, etc.)
        ↓
Builder (Query Builder - Fluent interface)
        ↓
Request (Translates Builder to SQL)
        ↓
Database (PDO Connection Manager)
        ↓
Database Server (SQLite/MySQL/PostgreSQL)
```

### Layer Responsibilities

- **Model Layer:** Define table structure and provide static query entry points
- **Builder Layer:** Build SQL queries using fluent interface
- **Request Layer:** Convert Builder objects into SQL queries
- **Database Layer:** Manage database connection using PDO
- **Trait Layer:** Prepare SQL components and execute queries

## Troubleshooting

### Connection Issues

**"Class not found" Error:**
- Ensure autoloader is included: `require_once "./vendor/autoload.php";`
- Verify namespace matches directory structure
- Check model file is in correct directory

**PDO Connection Error:**
- Verify DSN in [src/Core/Database.php](src/Core/Database.php)
- Check database credentials are correct
- Ensure database file/server is accessible
- For MySQL: verify server is running

### Query Issues

**"Table not found" Error:**
- Verify table name in Model class matches actual database table
- Ensure table exists in database
- Check spelling of table name

**No Results Returned:**
- Verify data exists: `$all = User::all();`
- Check condition syntax and operators
- Verify column names match database schema

### Common Issues

**Issue:** Class not found
- **Solution:** Include autoloader and verify namespace

**Issue:** Database connection fails
- **Solution:** Check DSN and credentials in Database.php

**Issue:** Query returns empty array
- **Solution:** Verify data exists and condition syntax is correct

## Configuration

### Supported Databases

Edit [src/Core/Database.php](src/Core/Database.php):

**SQLite (Default):**
```php
private static string $dsn = "sqlite:db.sqlite";
```

**MySQL:**
```php
private static string $dsn = "mysql:host=localhost;dbname=mydb";
private static string $username = "root";
private static string $password = "";
```

**PostgreSQL:**
```php
private static string $dsn = "pgsql:host=localhost;dbname=mydb";
private static string $username = "postgres";
private static string $password = "";
```

## Development

### Code Style Guidelines

- **Classes:** PascalCase (`UserModel`, `QueryBuilder`)
- **Methods:** camelCase (`getUserName`, `executeQuery`)
- **Variables:** snake_case (`$user_name`, `$total_records`)
- **Indentation:** 4 spaces
- **Type Hints:** Use return type declarations

### Testing Your Installation

Create a test file:

```php
<?php
require_once "./vendor/autoload.php";

use Mendrika\MyOrm\Models\User;

// Try to fetch all users
$users = User::all();
echo "Installation successful!\n";
```

Run: `php test.php`

## Security Considerations

This ORM uses prepared statements to prevent SQL injection. However, ensure:

- Always validate and sanitize user input before passing to queries
- Use appropriate data types in conditions
- Keep database credentials secure
- Implement proper authentication and authorization

## Contributing

Contributions are welcome! Please feel free to submit pull requests or report issues.

Guidelines:
- Follow PSR-4 autoloading and PSR-12 code standards
- Add tests for new features
- Update documentation as needed
- Use clear, descriptive commit messages

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Author

**Mendrika-Randriamora**
- Email: mendrika.randriamora13@gmail.com

## Support

For questions, issues, or suggestions, please contact the author or open an issue in the repository.

---

**Last Updated:** June 5, 2026
