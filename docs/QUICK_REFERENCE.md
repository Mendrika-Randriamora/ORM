# MyORM Quick Reference Cheat Sheet

## Installation

```php
<?php
require_once "./vendor/autoload.php";
use Mendrika\MyOrm\Models\User;
```

---

## Basic Queries

### SELECT All
```php
$users = User::all();
```

### SELECT with WHERE
```php
$users = User::where("age", ">=", 18)->get();
```

### SELECT Specific Columns
```php
$users = User::all()->get(["name", "email"]);
```

### SELECT with ORDER BY
```php
$users = User::all()->orderBy("age", "DESC")->get();
```

### SELECT with LIMIT
```php
$users = User::all()->limit(10)->get();
```

### SELECT with Multiple Conditions
```php
$users = User::where("age", ">=", 18)
            ->where("name", "=", "John")
            ->get();
```

### Combined Query
```php
$users = User::where("age", ">=", 18)
            ->orderBy("age", "DESC")
            ->limit(5)
            ->get();
```

---

## Create (INSERT)

### Insert Single Record
```php
User::new([
    "name" => "John",
    "age" => 25,
    "email" => "john@example.com"
]);
```

---

## Update

### Update Records
```php
User::update([
    "age" => 26,
    "name" => "Jane"
])
    ->where("email", "=", "john@example.com")
    ->set();
```

### Update with Multiple Conditions
```php
User::update(["status" => "active"])
    ->where("age", ">=", 18)
    ->where("verified", "=", "1")
    ->set();
```

---

## Delete

### Delete by Condition
```php
User::where("email", "=", "john@example.com")
    ->delete();
```

### Delete with Multiple Conditions
```php
User::where("age", "<", 18)
    ->where("status", "=", "inactive")
    ->delete();
```

---

## Operators Reference

| Operator | Example |
|----------|---------|
| `=` | `where("age", "=", 18)` |
| `!=` | `where("age", "!=", 18)` |
| `>` | `where("age", ">", 18)` |
| `<` | `where("age", "<", 65)` |
| `>=` | `where("age", ">=", 18)` |
| `<=` | `where("age", "<=", 65)` |
| `LIKE` | `where("name", "LIKE", "Jo%")` |

---

## Builder Methods

| Method | Returns | Purpose |
|--------|---------|---------|
| `where()` | Builder | Add WHERE condition |
| `get()` | array | Execute SELECT |
| `set()` | array | Execute UPDATE |
| `delete()` | array | Execute DELETE |
| `orderBy()` | Builder | Add ORDER BY |
| `limit()` | Builder | Add LIMIT |

---

## Model Definition Template

```php
<?php
namespace Mendrika\MyOrm\Models;
use Mendrika\MyOrm\Core\Model;

class YourModel extends Model
{
    protected static $table = "table_name";
    protected static $primary_key = "id";
    protected static $cols_fillable = [
        "column1",
        "column2",
        "column3"
    ];
}
```

---

## Common Patterns

### Check if Record Exists
```php
$user = User::where("email", "=", "test@example.com")->get();
if (!empty($user)) {
    echo "User exists!";
}
```

### Get First Record
```php
$users = User::where("name", "=", "John")->get();
$first = $users[0] ?? null;
```

### Count Records
```php
$all = User::all();
$total = count($all);
```

### Get Latest Records
```php
$latest = User::all()
             ->orderBy("id", "DESC")
             ->limit(10)
             ->get();
```

### Batch Processing
```php
$users = User::all()->limit(100)->get();
foreach ($users as $user) {
    // Process user
    User::update(["processed" => 1])
        ->where("id", "=", $user['id'])
        ->set();
}
```

---

## Configuration

### Change Database (Database.php)

**SQLite:**
```php
private static string $dsn = "sqlite:db.sqlite";
```

**MySQL:**
```php
private static string $dsn = "mysql:host=localhost;dbname=mydb";
```

**PostgreSQL:**
```php
private static string $dsn = "pgsql:host=localhost;dbname=mydb";
```

---

## Common Issues

| Issue | Solution |
|-------|----------|
| Class not found | Include autoloader: `require_once "./vendor/autoload.php"` |
| Table not found | Create table in database first |
| Column not found | Verify column name matches database |
| No results | Check WHERE conditions and data existence |
| Update not working | Remember to call `.set()` at end |

---

## Debugging

### Print Generated SQL
```php
$req = new Request();
$built = $req->build($builder);
echo "SQL: " . $built[0];
echo "Params: " . json_encode($built[1]);
```

### Check Record Count
```php
$all = User::all();
echo "Total: " . count($all);
```

### Verify Data Before Operation
```php
$user = User::where("id", "=", 1)->get();
print_r($user);
```

---

## File Structure

```
MyORM/
├── src/Core/              # Core classes
│   ├── Model.php         # Base model
│   ├── Builder.php       # Query builder
│   ├── Database.php      # Connection
│   └── Request.php       # Query builder
├── src/Models/           # Your models
│   └── User.php         # Example model
├── docs/                 # Documentation
└── vendor/              # Dependencies
```

---

## Links

| Topic | File |
|-------|------|
| Full Setup | [INSTALLATION.md](INSTALLATION.md) |
| All Methods | [API.md](API.md) |
| Code Examples | [EXAMPLES.md](EXAMPLES.md) |
| System Design | [ARCHITECTURE.md](ARCHITECTURE.md) |
| Troubleshooting | [TROUBLESHOOTING.md](TROUBLESHOOTING.md) |
| Contributing | [CONTRIBUTING.md](CONTRIBUTING.md) |
| Documentation Index | [INDEX.md](INDEX.md) |

---

## Quick Tips

✅ **Always include autoloader first**
```php
require_once "./vendor/autoload.php";
```

✅ **Use specific columns when possible**
```php
User::all()->get(["name", "email"]);
```

✅ **Remember to call set() for updates**
```php
User::update([...])->where(...)->set();
```

✅ **Chain methods for readability**
```php
User::where("age", ">=", 18)
    ->orderBy("age", "DESC")
    ->limit(10)
    ->get();
```

✅ **Check results exist before using**
```php
$users = User::where(...)->get();
if (!empty($users)) { /* ... */ }
```

---

## Getting Help

- 📖 See [INDEX.md](INDEX.md) for complete documentation
- 🐛 Check [TROUBLESHOOTING.md](TROUBLESHOOTING.md) for common issues
- 💬 Email: mendrika.randriamora13@gmail.com

---

**MyORM Quick Reference v1.0**
*Print this page for quick lookup while coding!*
