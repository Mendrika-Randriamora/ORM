# Contributing & Development Guide

## Welcome!

Thank you for your interest in contributing to MyORM! This guide will help you understand the codebase and contribute effectively.

## Table of Contents

1. [Getting Started](#getting-started)
2. [Code Style](#code-style)
3. [Development Workflow](#development-workflow)
4. [Testing](#testing)
5. [Documentation](#documentation)
6. [Reporting Issues](#reporting-issues)
7. [Submitting Changes](#submitting-changes)

---

## Getting Started

### 1. Fork and Clone

```bash
git clone https://github.com/yourusername/MyORM.git
cd MyORM
```

### 2. Set Up Development Environment

```bash
# Install dependencies
composer install

# Verify installation
php index.php
```

### 3. Understand the Structure

- [ARCHITECTURE.md](ARCHITECTURE.md) - Understand how the ORM is built
- [src/Core/](../src/Core/) - Core classes
- [src/Trait/](../src/Trait/) - Shared functionality
- [src/Models/](../src/Models/) - Example models

---

## Code Style

### Naming Conventions

**Classes:** PascalCase
```php
class UserModel { }
class QueryBuilder { }
```

**Methods:** camelCase
```php
public function getUserName() { }
public function executeQuery() { }
```

**Constants:** UPPER_SNAKE_CASE
```php
const DEFAULT_TABLE = "users";
const MAX_QUERY_LENGTH = 1000;
```

**Variables:** snake_case
```php
$user_name = "John";
$total_records = 100;
```

### PHP Standards

- **PSR-4 Autoloading:** Use proper namespace structure
- **PSR-12 Code Style:** Follow PHP coding standards
- **Type Hints:** Use return type declarations
```php
public function get(string|array $cols = "*"): array
```

### Documentation

Use PHPDoc comments for classes and public methods:

```php
/**
 * Fetch all records from the table
 *
 * @return array Array of records as associative arrays
 *
 * @example
 * $users = User::all();
 */
public static function all(): array
{
    // Implementation
}
```

### Formatting

- **Indentation:** 4 spaces (not tabs)
- **Line Length:** Maximum 120 characters
- **Blank Lines:** One blank line between methods
- **Braces:** Opening brace on same line (Allman style)

```php
public function query()
{
    if ($condition) {
        // Code
    }
    
    return $result;
}
```

---

## Development Workflow

### 1. Create Feature Branch

```bash
git checkout -b feature/feature-name
```

Branch naming:
- `feature/` - New features
- `fix/` - Bug fixes
- `docs/` - Documentation updates
- `refactor/` - Code refactoring

### 2. Make Changes

- Make small, focused commits
- Write clear commit messages
- Follow code style guidelines
- Add tests for new features

### 3. Commit Messages

```
[TYPE] Brief description

Detailed explanation of changes if needed.

- Bullet point 1
- Bullet point 2
```

Examples:
```
[feat] Add HAVING clause support to Builder

This enables more complex query filtering
using aggregate functions.

- Add having() method to Builder
- Update Request to support HAVING clause
- Add tests for HAVING functionality

[fix] Resolve table name collision in multiple conditions

When WHERE conditions referenced the same column,
only the last condition was used.

- Fixed condition array accumulation in Builder
- Added unit tests
```

---

## Testing

### Manual Testing

Create test files in project root:

```php
<?php
require_once "./vendor/autoload.php";

use Mendrika\MyOrm\Models\User;

// Test: Fetch all users
echo "Test: Fetch all users\n";
$users = User::all();
assert(is_array($users), "Result should be array");
echo "✓ Passed\n\n";

// Test: Fetch with WHERE
echo "Test: Fetch with WHERE\n";
$adults = User::where("age", ">=", "18")->get();
assert(is_array($adults), "Result should be array");
echo "✓ Passed\n\n";
```

### Test Coverage Areas

When adding features, test:

- **Normal cases:** Standard usage
- **Edge cases:** Empty results, null values
- **Error cases:** Invalid input, missing tables
- **Type variations:** String, int, array parameters

### Example Test Suite

```php
<?php
require_once "./vendor/autoload.php";

use Mendrika\MyOrm\Models\User;

class TestSuite {
    private $passed = 0;
    private $failed = 0;
    
    public function test($name, $callback) {
        try {
            $callback();
            echo "✓ $name\n";
            $this->passed++;
        } catch (Exception $e) {
            echo "✗ $name - " . $e->getMessage() . "\n";
            $this->failed++;
        }
    }
    
    public function report() {
        echo "\n" . "━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        echo "Tests Passed: $this->passed\n";
        echo "Tests Failed: $this->failed\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    }
}

$tests = new TestSuite();

$tests->test("Fetch all records", function() {
    $users = User::all();
    assert(is_array($users));
});

$tests->test("WHERE clause", function() {
    $adults = User::where("age", ">=", "18")->get();
    assert(is_array($adults));
});

$tests->test("ORDER BY", function() {
    $sorted = User::all()->orderBy("age", "DESC")->get();
    assert(is_array($sorted));
});

$tests->report();
```

---

## Documentation

### When to Update Documentation

- Adding new methods or features
- Changing existing behavior
- Fixing bugs
- Improving clarity

### Documentation Files

| File | Purpose |
|------|---------|
| [README.md](../README.md) | Main overview and quick start |
| [INSTALLATION.md](INSTALLATION.md) | Installation instructions |
| [API.md](API.md) | Detailed API reference |
| [EXAMPLES.md](EXAMPLES.md) | Code examples and use cases |
| [ARCHITECTURE.md](ARCHITECTURE.md) | System design and patterns |
| [TROUBLESHOOTING.md](TROUBLESHOOTING.md) | Common issues and solutions |

### Adding Documentation

1. **For new methods:** Update [API.md](API.md)
2. **For new features:** Add example to [EXAMPLES.md](EXAMPLES.md)
3. **For breaking changes:** Update [ARCHITECTURE.md](ARCHITECTURE.md)
4. **For known issues:** Add to [TROUBLESHOOTING.md](TROUBLESHOOTING.md)

### Documentation Template

```markdown
### Method Name

**Description:** One-line description

**Syntax:**
\`\`\`php
method_name($param1, $param2): return_type
\`\`\`

**Parameters:**
- `$param1` - Description
- `$param2` - Description

**Returns:** Description of return value

**Example:**
\`\`\`php
// Code example
\`\`\`

**Notes:**
- Important consideration 1
- Important consideration 2
```

---

## Reporting Issues

### Before Reporting

- [ ] Read [TROUBLESHOOTING.md](TROUBLESHOOTING.md)
- [ ] Check existing issues
- [ ] Test with latest version
- [ ] Reproduce issue consistently

### Issue Template

```markdown
## Description
Clear description of the issue

## Expected Behavior
What should happen

## Actual Behavior
What actually happens

## Steps to Reproduce
1. First step
2. Second step
3. Third step

## Environment
- PHP version: 8.0.5
- Database: SQLite
- MyORM version: 1.0

## Additional Information
- Error messages
- Code samples
- Database schema
- Screenshots
```

---

## Submitting Changes

### Pull Request Process

1. **Create Feature Branch**
```bash
git checkout -b feature/amazing-feature
```

2. **Make Changes**
- Follow code style
- Add tests
- Update documentation
- Write clear commit messages

3. **Push to Your Fork**
```bash
git push origin feature/amazing-feature
```

4. **Create Pull Request**
- Clear description of changes
- Reference related issues
- Link to relevant documentation

### Pull Request Template

```markdown
## Description
Briefly describe your changes

## Type of Change
- [ ] Bug fix
- [ ] New feature
- [ ] Breaking change
- [ ] Documentation update

## Related Issues
Closes #123

## Testing
- [ ] Tested in SQLite
- [ ] Tested in MySQL
- [ ] Added unit tests

## Documentation
- [ ] Updated README
- [ ] Updated API.md
- [ ] Updated EXAMPLES.md

## Checklist
- [ ] Code follows style guidelines
- [ ] PHPDoc comments added
- [ ] No new warnings/errors
- [ ] Tests pass
```

---

## Features Ideas

### Potential Improvements

Consider contributing:

1. **Relationship Support**
   - hasMany()
   - belongsTo()
   - hasAndBelongsToMany()

2. **Advanced Queries**
   - JOIN support
   - Subqueries
   - UNION queries
   - GROUP BY / HAVING

3. **Transactions**
   - beginTransaction()
   - commit()
   - rollback()

4. **Migrations**
   - Table creation
   - Column management
   - Schema versioning

5. **Validation**
   - Input validation
   - Custom validators
   - Error messages

6. **Performance**
   - Query caching
   - Lazy loading
   - Eager loading

7. **Testing Framework**
   - Unit tests
   - Integration tests
   - Test database

---

## Development Tips

### Debugging Queries

```php
// Check generated SQL
$req = new Request();
$built = $req->build($builder);
echo "SQL: " . $built[0];
echo "Params: " . json_encode($built[1]);
```

### Using PHPStan/Psalm

Run static analysis:

```bash
# Install PHPStan
composer require --dev phpstan/phpstan

# Run analysis
vendor/bin/phpstan analyse src
```

### Code Profiling

Identify bottlenecks:

```php
$start = microtime(true);

// Your code here
$users = User::all();

$time = microtime(true) - $start;
echo "Execution time: " . ($time * 1000) . "ms";
```

---

## Getting Help

- **Questions:** Open a Discussion
- **Bugs:** Open an Issue
- **Ideas:** Start a Discussion
- **Contact:** mendrika.randriamora13@gmail.com

---

## License

By contributing, you agree that your contributions will be licensed under the MIT License.

## Code of Conduct

- Be respectful
- Provide constructive feedback
- Help others learn
- Report inappropriate behavior

---

Thank you for contributing to MyORM! 🎉
