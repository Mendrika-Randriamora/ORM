# Installation Guide

## Prerequisites

- **PHP 8.0 or higher**
- **Composer** (PHP package manager)
- **SQLite** (or your preferred database)

## Step-by-Step Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd MyORM
```

Or download the project files to your workspace.

### 2. Install Composer Dependencies

Navigate to the project directory and run:

```bash
composer install
```

This will install the required dependencies and generate the autoloader.

### 3. Verify Installation

Create a test file to verify everything is working:

```php
<?php
require_once "./vendor/autoload.php";

use Mendrika\MyOrm\Models\User;

// Try to fetch all users
$users = User::all();
echo "Installation successful!\n";
```

Run the test:

```bash
php test.php
```

## Configuration

### Database Configuration

Edit [src/Core/Database.php](../src/Core/Database.php) to configure your database connection:

```php
private static string $dsn = "sqlite:db.sqlite";
```

#### SQLite Connection

```php
private static string $dsn = "sqlite:path/to/db.sqlite";
```

#### MySQL Connection

```php
private static string $dsn = "mysql:host=localhost;dbname=mydb";
private static string $username = "root";
private static string $password = "";
```

#### PostgreSQL Connection

```php
private static string $dsn = "pgsql:host=localhost;dbname=mydb";
private static string $username = "postgres";
private static string $password = "";
```

### Creating Models

Create a new model file in the `src/Models/` directory:

```php
<?php

namespace Mendrika\MyOrm\Models;

use Mendrika\MyOrm\Core\Model;

class YourModel extends Model
{
    protected static $table = "your_table";
    protected static $primary_key = "id";
    protected static $cols_fillable = [
        "column1",
        "column2",
        "column3"
    ];
}
```

## Project Structure

After installation, your project structure should look like:

```
MyORM/
├── src/
│   ├── Core/
│   │   ├── Builder.php
│   │   ├── Database.php
│   │   ├── Model.php
│   │   └── Request.php
│   ├── Entity/
│   │   └── ORMRequest.php
│   ├── Models/
│   │   └── User.php
│   └── Trait/
│       ├── LauchRequest.php
│       └── ORMPrepare.php
├── vendor/
│   ├── autoload.php
│   └── composer/
├── docs/
│   ├── INSTALLATION.md
│   ├── API.md
│   └── EXAMPLES.md
├── composer.json
├── index.php
└── README.md
```

## Troubleshooting

### Issue: "Class not found" error

**Solution:** Ensure the autoloader is properly included:
```php
require_once "./vendor/autoload.php";
```

### Issue: Database connection fails

**Solution:** 
- Verify the DSN in [src/Core/Database.php](../src/Core/Database.php)
- Check database credentials
- Ensure the database server is running

### Issue: Tables don't exist

**Solution:** Create your database tables manually using SQL or a database management tool.

## Next Steps

- Read the [README.md](../README.md) for quick start guide
- Check [API.md](API.md) for detailed API reference
- Review [EXAMPLES.md](EXAMPLES.md) for usage examples
