# Troubleshooting Guide

## Common Issues and Solutions

### Table of Contents

1. [Connection Issues](#connection-issues)
2. [Query Issues](#query-issues)
3. [Data Issues](#data-issues)
4. [Performance Issues](#performance-issues)
5. [Getting Help](#getting-help)

---

## Connection Issues

### Issue: "Class not found" Error

**Error Message:**
```
Fatal error: Uncaught Error: Class "Mendrika\MyOrm\Models\User" not found
```

**Causes:**
- Autoloader not included
- Wrong namespace in use statement
- Model file not in correct directory

**Solutions:**

1. **Ensure autoloader is included:**
```php
<?php
require_once "./vendor/autoload.php";
```

2. **Verify namespace matches directory structure:**
```
File: src/Models/User.php
Namespace: Mendrika\MyOrm\Models
```

3. **Check file path is correct:**
```bash
ls -la src/Models/User.php
```

---

### Issue: PDOException - "SQLSTATE[HY000]"

**Error Message:**
```
PDOException: SQLSTATE[HY000]: General error: unable to open database file
```

**Causes:**
- Database file doesn't exist
- Invalid database path
- Permission denied
- Database server not running

**Solutions:**

1. **For SQLite - Verify database path:**
```php
// In Database.php
private static string $dsn = "sqlite:path/to/db.sqlite";
```

2. **Create database directory if needed:**
```bash
mkdir -p /path/to/database
```

3. **For MySQL - Verify server is running:**
```bash
# Check if MySQL is running
sudo service mysql status

# Start MySQL if not running
sudo service mysql start
```

4. **Test connection manually:**
```php
try {
    $pdo = new PDO("sqlite:db.sqlite");
    echo "Connection successful!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
```

---

### Issue: PDOException - "SQLSTATE[HY000]: Access denied"

**Error Message:**
```
PDOException: SQLSTATE[HY000]: General error: Access denied for user 'root'@'localhost'
```

**Causes:**
- Wrong MySQL credentials
- MySQL server not accessible
- User doesn't have required permissions

**Solutions:**

1. **Verify credentials in Database.php:**
```php
private static string $dsn = "mysql:host=localhost;dbname=mydb";
private static string $username = "root";
private static string $password = "password";
```

2. **Test MySQL connection:**
```bash
mysql -u root -p -h localhost
```

3. **Create MySQL user with proper permissions:**
```sql
CREATE USER 'orm_user'@'localhost' IDENTIFIED BY 'password';
GRANT ALL PRIVILEGES ON mydb.* TO 'orm_user'@'localhost';
FLUSH PRIVILEGES;
```

---

## Query Issues

### Issue: "SQLSTATE[42S02]: Table not found"

**Error Message:**
```
PDOException: SQLSTATE[42S02]: Table or view not found: 1146 Table 'mydb.users' doesn't exist
```

**Causes:**
- Table doesn't exist in database
- Wrong table name in model
- Database not created

**Solutions:**

1. **Verify table name in Model:**
```php
class User extends Model {
    protected static $table = "users";  // Correct table name
}
```

2. **Create table manually:**
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100),
    age INT,
    weight DECIMAL(5,2)
);
```

3. **List existing tables:**
```bash
# SQLite
sqlite3 db.sqlite ".tables"

# MySQL
mysql> SHOW TABLES;
```

---

### Issue: No Results Returned

**Problem:** Query executes but returns empty array.

**Causes:**
- No data matching conditions
- Wrong condition operators
- Column names don't match

**Solutions:**

1. **Verify data exists:**
```php
$all = User::all();
echo "Total records: " . count($all);
print_r($all);
```

2. **Check condition syntax:**
```php
// Correct
$users = User::where("age", ">=", "18")->get();

// Incorrect - operators should be second parameter
// $users = User::where("age >= 18")->get();
```

3. **Verify column names:**
```php
// List all columns
$sample = User::all()->limit(1)->get();
print_r($sample);
```

4. **Use debugging:**
```php
$query = User::where("age", ">=", "18");
// Inspect Builder object
print_r($query);
```

---

### Issue: "SQLSTATE[42S22]: Column not found"

**Error Message:**
```
PDOException: SQLSTATE[42S22]: Column not found: 1054 Unknown column 'email' in 'where clause'
```

**Causes:**
- Column doesn't exist in table
- Misspelled column name
- Case sensitivity issue

**Solutions:**

1. **Verify column exists:**
```sql
-- MySQL
DESC users;

-- SQLite
PRAGMA table_info(users);
```

2. **Check column name spelling:**
```php
// Check database schema first
$users = User::all();
echo "Columns: " . implode(", ", array_keys($users[0]));
```

3. **Use correct case:**
```php
// If column is 'Age' (capital A)
$users = User::where("Age", "=", "18")->get();
```

---

## Data Issues

### Issue: INSERT Returns Empty Array

**Problem:** Data seems to insert but no confirmation.

**Solution:**
```php
// The ORM returns results from fetchAll()
// For INSERT, it may return empty but data is inserted
$result = User::new(["name" => "John", "age" => 25]);

// Verify insertion
$user = User::where("name", "=", "John")->get();
if (!empty($user)) {
    echo "User inserted successfully!";
}
```

---

### Issue: UPDATE Not Working

**Problem:** Update query runs but data doesn't change.

**Causes:**
- Condition doesn't match any records
- Data array is empty
- SET not called

**Solutions:**

1. **Verify correct syntax:**
```php
// Correct way
User::update(["age" => 26])
    ->where("name", "=", "John")
    ->set();

// Incorrect - missing set()
// User::update(["age" => 26])
//     ->where("name", "=", "John");
```

2. **Check condition matches:**
```php
// First verify record exists
$user = User::where("name", "=", "John")->get();
if (empty($user)) {
    echo "User 'John' not found!";
}
```

3. **Verify data is passed:**
```php
// Make sure data array is not empty
$data = ["age" => 26];
if (empty($data)) {
    echo "Data is empty!";
}
```

---

### Issue: DELETE Returns Empty Result

**Problem:** Delete seems successful but no confirmation.

**Solution:**
```php
// Delete returns results similar to SELECT
$result = User::where("name", "=", "John")->delete();

// Verify deletion
$user = User::where("name", "=", "John")->get();
if (empty($user)) {
    echo "User deleted successfully!";
}
```

---

## Performance Issues

### Issue: Slow Queries

**Problem:** Queries are taking too long.

**Solutions:**

1. **Add database indexes:**
```sql
-- Index frequently queried columns
CREATE INDEX idx_age ON users(age);
CREATE INDEX idx_name ON users(name);
```

2. **Limit results:**
```php
// Instead of fetching all
// $users = User::all();

// Fetch limited set
$users = User::all()->limit(100)->get();
```

3. **Select specific columns:**
```php
// Instead of
$users = User::all();

// Use
$users = User::all()->get(["id", "name", "age"]);
```

4. **Avoid multiple queries:**
```php
// Bad - multiple queries in loop
foreach ($ids as $id) {
    $user = User::where("id", "=", $id)->get();
}

// Better - single query
$users = User::where("id", ">=", "1")->get();
```

---

### Issue: Memory Exhausted

**Error Message:**
```
Fatal error: Allowed memory size exhausted
```

**Causes:**
- Fetching too many records
- Results not freed from memory

**Solutions:**

1. **Use LIMIT:**
```php
// Instead of
$all = User::all();

// Use pagination
$limit = 100;
$users = User::all()->limit($limit)->get();
```

2. **Process in batches:**
```php
$limit = 100;
$offset = 0;

while (true) {
    // Note: This ORM doesn't have offset, so use limit for each batch
    $batch = User::all()->limit($limit)->get();
    if (empty($batch)) break;
    
    foreach ($batch as $user) {
        // Process each user
    }
}
```

---

## Getting Help

### Debug Information to Collect

When reporting an issue, provide:

1. **PHP version:**
```bash
php --version
```

2. **Database type and version:**
```bash
# SQLite
sqlite3 --version

# MySQL
mysql --version
```

3. **Exact error message:**
```php
try {
    // Your code
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    echo "File: " . $e->getFile();
    echo "Line: " . $e->getLine();
}
```

4. **Code that reproduces issue:**
```php
<?php
require_once "./vendor/autoload.php";

use Mendrika\MyOrm\Models\User;

// Code that causes issue
```

5. **Database schema:**
```sql
-- For MySQL
SHOW CREATE TABLE users;

-- For SQLite
PRAGMA table_info(users);
```

### Enable Query Logging

Add to see actual SQL being executed:

```php
// In Builder.php, temporarily add:
$req = new Request();
$built = $req->build($this);
echo "SQL: " . $built[0] . "\n";
echo "Params: " . json_encode($built[1]) . "\n";
```

### Testing Checklist

- [ ] Database server is running
- [ ] Database exists
- [ ] Tables exist
- [ ] Autoloader is included
- [ ] Model namespace matches file location
- [ ] Column names are correct
- [ ] Table name is correct
- [ ] Conditions are properly formatted

---

## Resources

- [Installation Guide](INSTALLATION.md)
- [API Reference](API.md)
- [Usage Examples](EXAMPLES.md)
- [Architecture Guide](ARCHITECTURE.md)

## Contact

For issues not covered here, contact:
- **Email:** mendrika.randriamora13@gmail.com
- **Author:** Mendrika-Randriamora
