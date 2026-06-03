# Usage Examples

## Table of Contents

1. [Setup](#setup)
2. [Basic Operations](#basic-operations)
3. [Filtering and Conditions](#filtering-and-conditions)
4. [Sorting and Limiting](#sorting-and-limiting)
5. [Inserting Data](#inserting-data)
6. [Updating Data](#updating-data)
7. [Deleting Data](#deleting-data)
8. [Advanced Examples](#advanced-examples)

---

## Setup

Before running any examples, ensure the autoloader is included:

```php
<?php
require_once "./vendor/autoload.php";

use Mendrika\MyOrm\Models\User;
```

---

## Basic Operations

### Example 1: Fetch All Records

```php
// Get all users
$users = User::all();

foreach ($users as $user) {
    echo "ID: " . $user['id'] . ", Name: " . $user['name'] . "\n";
}
```

**Output:**
```
ID: 1, Name: John
ID: 2, Name: Jane
ID: 3, Name: Alice
```

---

### Example 2: Fetch Specific Columns

```php
// Get all users but only name and email columns
$users = User::all()->get(["name", "email"]);

foreach ($users as $user) {
    echo "Name: " . $user['name'] . ", Email: " . $user['email'] . "\n";
}
```

---

## Filtering and Conditions

### Example 3: Simple WHERE Condition

```php
// Find users named "John"
$johns = User::where("name", "=", "John")->get();

foreach ($johns as $john) {
    echo "Found: " . $john['name'] . " (Age: " . $john['age'] . ")\n";
}
```

**Output:**
```
Found: John (Age: 25)
```

---

### Example 4: Comparison Operators

```php
// Find users 18 years or older
$adults = User::where("age", ">=", "18")->get();

// Find users under 30
$young = User::where("age", "<", "30")->get();

// Find users not named "John"
$notJohn = User::where("name", "!=", "John")->get();
```

---

### Example 5: Multiple Conditions (AND)

```php
// Find users over 18 AND named "John"
$result = User::where("age", ">=", "18")
              ->where("name", "=", "John")
              ->get();

// Find adults under 50 with weight < 80kg
$result = User::where("age", ">=", "18")
              ->where("age", "<", "50")
              ->where("weight", "<", "80")
              ->get();

foreach ($result as $user) {
    echo $user['name'] . "\n";
}
```

---

## Sorting and Limiting

### Example 6: Order By Ascending

```php
// Get all users sorted by age (youngest first)
$users = User::all()
             ->orderBy("age", "ASC")
             ->get();

foreach ($users as $user) {
    echo $user['name'] . " (" . $user['age'] . " years)\n";
}
```

**Output:**
```
Alice (16 years)
John (25 years)
Jane (30 years)
```

---

### Example 7: Order By Descending

```php
// Get users sorted by age (oldest first)
$users = User::all()
             ->orderBy("age", "DESC")
             ->get();

foreach ($users as $user) {
    echo $user['name'] . " (" . $user['age'] . " years)\n";
}
```

**Output:**
```
Jane (30 years)
John (25 years)
Alice (16 years)
```

---

### Example 8: Limit Results

```php
// Get only the first 5 users
$topUsers = User::all()
                ->limit(5)
                ->get();

// Get 10 oldest users
$oldestUsers = User::all()
                   ->orderBy("age", "DESC")
                   ->limit(10)
                   ->get();
```

---

### Example 9: Combine Filtering, Sorting, and Limiting

```php
// Get top 3 adults (18+) sorted by age in descending order
$topAdults = User::where("age", ">=", "18")
                 ->orderBy("age", "DESC")
                 ->limit(3)
                 ->get();

foreach ($topAdults as $user) {
    echo $user['name'] . " (Age: " . $user['age'] . ")\n";
}
```

**Output:**
```
Jane (Age: 30)
John (Age: 25)
Bob (Age: 22)
```

---

## Inserting Data

### Example 10: Insert a Single Record

```php
// Create a new user
User::new([
    "name" => "Charlie",
    "age" => 35,
    "weight" => 80
]);

echo "User created successfully!\n";
```

---

### Example 11: Insert Multiple Records

```php
// Create multiple users
$newUsers = [
    ["name" => "David", "age" => 28, "weight" => 78],
    ["name" => "Emma", "age" => 22, "weight" => 62],
    ["name" => "Frank", "age" => 45, "weight" => 85]
];

foreach ($newUsers as $userData) {
    User::new($userData);
    echo "Created: " . $userData['name'] . "\n";
}
```

**Output:**
```
Created: David
Created: Emma
Created: Frank
```

---

## Updating Data

### Example 12: Update a Single Record

```php
// Update a user's age
User::update([
    "age" => 26
])
    ->where("name", "=", "John")
    ->set();

echo "User updated successfully!\n";
```

---

### Example 13: Update Multiple Columns

```php
// Update multiple fields for a user
User::update([
    "age" => 31,
    "weight" => 82,
    "name" => "Jane Smith"
])
    ->where("name", "=", "Jane")
    ->set();
```

---

### Example 14: Update Multiple Records

```php
// Increase age of all users named "John" by 1
User::update([
    "age" => 26
])
    ->where("name", "=", "John")
    ->set();

// Update all adult users' status
User::update([
    "status" => "Adult"
])
    ->where("age", ">=", "18")
    ->set();
```

---

### Example 15: Update Based on Multiple Conditions

```php
// Update weight for users between 20-30 years old
User::update([
    "weight" => 75
])
    ->where("age", ">=", "20")
    ->where("age", "<=", "30")
    ->set();
```

---

## Deleting Data

### Example 16: Delete a Single Record

```php
// Delete a user by name
User::where("name", "=", "Charlie")
    ->delete();

echo "User deleted successfully!\n";
```

---

### Example 17: Delete Multiple Records

```php
// Delete all users under 18
User::where("age", "<", "18")
    ->delete();

echo "Records deleted!\n";
```

---

### Example 18: Delete with Multiple Conditions

```php
// Delete users named "John" who are over 50
User::where("name", "=", "John")
    ->where("age", ">", "50")
    ->delete();
```

---

## Advanced Examples

### Example 19: Real-world User Management

```php
// 1. Add a new user
User::new([
    "name" => "Michael Johnson",
    "age" => 32,
    "weight" => 78
]);

// 2. Find all adult users
$adults = User::where("age", ">=", "18")->get();
echo "Total adults: " . count($adults) . "\n";

// 3. Update Michael's weight
User::update(["weight" => 79])
    ->where("name", "=", "Michael Johnson")
    ->set();

// 4. Get top 5 youngest adult users
$youngest = User::where("age", ">=", "18")
                ->orderBy("age", "ASC")
                ->limit(5)
                ->get();

foreach ($youngest as $user) {
    echo $user['name'] . " - " . $user['age'] . " years\n";
}

// 5. Delete users under 18
User::where("age", "<", "18")->delete();
```

---

### Example 20: Data Analytics

```php
// Get all adults and calculate average age
$adults = User::where("age", ">=", "18")->get();

$totalAge = 0;
foreach ($adults as $adult) {
    $totalAge += $adult['age'];
}
$averageAge = $totalAge / count($adults);

echo "Total adults: " . count($adults) . "\n";
echo "Average age: " . round($averageAge, 2) . "\n";

// Find oldest user
$oldest = User::all()
              ->orderBy("age", "DESC")
              ->limit(1)
              ->get();

echo "Oldest user: " . $oldest[0]['name'] . " (" . $oldest[0]['age'] . " years)\n";
```

---

### Example 21: Bulk Operations

```php
// Create 100 test users
for ($i = 1; $i <= 100; $i++) {
    User::new([
        "name" => "User" . $i,
        "age" => rand(16, 70),
        "weight" => rand(50, 100)
    ]);
}

echo "Created 100 test users!\n";

// Get statistics
$all = User::all();
echo "Total users: " . count($all) . "\n";

// Find users by age group
$teens = User::where("age", "<", "18")->get();
$adults = User::where("age", ">=", "18")->where("age", "<", "65")->get();
$seniors = User::where("age", ">=", "65")->get();

echo "Teens: " . count($teens) . "\n";
echo "Adults: " . count($adults) . "\n";
echo "Seniors: " . count($seniors) . "\n";
```

---

### Example 22: Pagination

```php
// Implement simple pagination (10 users per page)
$page = 1;
$perPage = 10;

$offset = ($page - 1) * $perPage;

// For MySQL, you would use: ->limit($perPage)->offset($offset)
// For this ORM, we'll use limit
$users = User::all()
             ->orderBy("id", "ASC")
             ->limit($perPage)
             ->get();

echo "Page 1 users:\n";
foreach ($users as $user) {
    echo "- " . $user['name'] . "\n";
}
```

---

### Example 23: Search Implementation

```php
function searchUsers($searchTerm) {
    // Search by name (exact match)
    $results = User::where("name", "=", $searchTerm)->get();
    return $results;
}

// Usage
$results = searchUsers("John");
echo "Found " . count($results) . " result(s)\n";

foreach ($results as $user) {
    echo "- " . $user['name'] . " (Age: " . $user['age'] . ")\n";
}
```

---

## Tips and Best Practices

1. **Always validate input** before using in queries
2. **Use method chaining** for cleaner code
3. **Prefer specific columns** over "*" when you don't need all data
4. **Use appropriate operators** for different data types
5. **Consider performance** when working with large datasets
6. **Test queries** before running on production data

---

For more details, see the [API Reference](API.md) and [Installation Guide](INSTALLATION.md).
