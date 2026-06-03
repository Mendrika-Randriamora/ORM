# MyORM Documentation Index

Welcome to MyORM documentation! This is your complete guide to understanding and using the MyORM database ORM library.

## 📚 Documentation Structure

### Quick Navigation

```
├── README.md                    ← Start here: Quick start & overview
├── docs/
│   ├── INSTALLATION.md         ← Setup and configuration
│   ├── API.md                  ← Complete API reference
│   ├── EXAMPLES.md             ← Code examples and use cases
│   ├── ARCHITECTURE.md         ← System design and patterns
│   ├── TROUBLESHOOTING.md      ← Common issues and solutions
│   └── CONTRIBUTING.md         ← Development guidelines
└── INDEX.md                    ← This file
```

---

## 🚀 Getting Started (5 minutes)

### For Complete Beginners

1. **Start with:** [README.md](../README.md)
   - Understand what MyORM is
   - See feature list
   - Learn basic usage

2. **Follow:** [INSTALLATION.md](INSTALLATION.md)
   - Install dependencies
   - Configure database
   - Verify setup

3. **Try:** [EXAMPLES.md](EXAMPLES.md#basic-operations)
   - Run first queries
   - Create records
   - Update/delete data

---

## 📖 Documentation Guide

### [README.md](../README.md) - Main Overview
**Read this first!**

Contains:
- Feature overview
- Installation instructions
- Quick start guide
- Basic API usage
- Project structure
- Security considerations

**Best for:**
- First-time users
- Quick reference
- Understanding capabilities

---

### [INSTALLATION.md](INSTALLATION.md) - Setup Guide
**Read this before coding**

Contains:
- Prerequisites
- Step-by-step installation
- Database configuration
- Environment setup
- Troubleshooting setup issues
- Project structure verification

**Best for:**
- Setting up your environment
- Configuring different databases
- Creating models
- Verifying installation

---

### [API.md](API.md) - Complete API Reference
**Use this as a reference**

Contains:
- Detailed method documentation
- All classes and methods
- Parameters and return types
- Property descriptions
- Method signatures
- Usage examples for each method

**Best for:**
- Understanding all available methods
- Learning method signatures
- API reference lookups
- Discovering new features

**Quick Links:**
- [Model Class](API.md#model-class)
- [Builder Class](API.md#builder-class)
- [Database Class](API.md#database-class)
- [Request Class](API.md#request-class)
- [Traits](API.md#traits)

---

### [EXAMPLES.md](EXAMPLES.md) - Code Examples
**Copy and adapt these examples**

Contains:
- Setup examples
- SELECT queries
- WHERE conditions
- Multiple conditions
- Sorting and limiting
- INSERT operations
- UPDATE operations
- DELETE operations
- Advanced scenarios
- Real-world use cases
- Best practices

**Best for:**
- Learning by example
- Finding code snippets
- Understanding patterns
- Solving specific problems

**Quick Navigation:**
- [Basic Operations](EXAMPLES.md#basic-operations)
- [Filtering](EXAMPLES.md#filtering-and-conditions)
- [Sorting/Limiting](EXAMPLES.md#sorting-and-limiting)
- [Advanced Examples](EXAMPLES.md#advanced-examples)

---

### [ARCHITECTURE.md](ARCHITECTURE.md) - System Design
**Read to understand the structure**

Contains:
- Architecture diagram
- Layer responsibilities
- Data flow
- Class relationships
- Design patterns used
- Database support info
- Extension points
- Performance considerations
- Security overview
- Future improvements

**Best for:**
- Understanding system design
- Learning design patterns
- Planning extensions
- Contributing to development
- Debugging complex issues

**Key Concepts:**
- [Architecture Diagram](ARCHITECTURE.md#architecture-diagram)
- [Design Patterns](ARCHITECTURE.md#design-patterns-used)
- [Query Flow](ARCHITECTURE.md#data-flow)

---

### [TROUBLESHOOTING.md](TROUBLESHOOTING.md) - Problem Solving
**Read when something doesn't work**

Contains:
- Connection issues & solutions
- Query problems & fixes
- Data issues
- Performance troubleshooting
- Debug techniques
- Testing checklist
- Getting help resources

**Best for:**
- Fixing errors
- Debugging queries
- Performance optimization
- Finding solutions fast

**Common Issues:**
- [Connection Issues](TROUBLESHOOTING.md#connection-issues)
- [Query Issues](TROUBLESHOOTING.md#query-issues)
- [Data Issues](TROUBLESHOOTING.md#data-issues)

---

### [CONTRIBUTING.md](CONTRIBUTING.md) - Development Guide
**Read if you want to contribute**

Contains:
- Development setup
- Code style guidelines
- Workflow procedures
- Testing practices
- Documentation standards
- Issue reporting
- Pull request process
- Feature ideas

**Best for:**
- Contributing code
- Setting up dev environment
- Following project standards
- Proposing features

---

## 🎯 Common Tasks

### "I want to..."

#### Install and Setup
→ [INSTALLATION.md](INSTALLATION.md)

#### Learn the basics
→ [README.md](../README.md#quick-start)

#### See code examples
→ [EXAMPLES.md](EXAMPLES.md)

#### Look up a method
→ [API.md](API.md)

#### Understand how it works
→ [ARCHITECTURE.md](ARCHITECTURE.md)

#### Fix an error
→ [TROUBLESHOOTING.md](TROUBLESHOOTING.md)

#### Contribute code
→ [CONTRIBUTING.md](CONTRIBUTING.md)

#### Learn design patterns
→ [ARCHITECTURE.md](ARCHITECTURE.md#design-patterns-used)

#### Optimize performance
→ [TROUBLESHOOTING.md](TROUBLESHOOTING.md#performance-issues)

---

## 🔍 Quick Reference

### Main Classes

| Class | File | Purpose |
|-------|------|---------|
| `Model` | [src/Core/Model.php](../src/Core/Model.php) | Base model class |
| `Builder` | [src/Core/Builder.php](../src/Core/Builder.php) | Query builder |
| `Database` | [src/Core/Database.php](../src/Core/Database.php) | Connection manager |
| `Request` | [src/Core/Request.php](../src/Core/Request.php) | Query generator |

### Common Methods

| Method | Returns | Use Case |
|--------|---------|----------|
| `Model::all()` | `array` | Fetch all records |
| `Model::where()` | `Builder` | Add conditions |
| `Builder::get()` | `array` | Execute SELECT |
| `Builder::orderBy()` | `Builder` | Sort results |
| `Builder::limit()` | `Builder` | Limit results |
| `Model::new()` | `array` | Insert record |
| `Model::update()` | `Builder` | Update records |
| `Builder::set()` | `array` | Execute UPDATE |
| `Builder::delete()` | `array` | Delete records |

### Operators

| Operator | Usage | Example |
|----------|-------|---------|
| `=` | Equal | `where("age", "=", 18)` |
| `!=` | Not equal | `where("age", "!=", 18)` |
| `>` | Greater than | `where("age", ">", 18)` |
| `<` | Less than | `where("age", "<", 65)` |
| `>=` | Greater/equal | `where("age", ">=", 18)` |
| `<=` | Less/equal | `where("age", "<=", 65)` |
| `LIKE` | Pattern match | `where("name", "LIKE", "John")` |

---

## 📊 Learning Path

### For Beginners

1. **Day 1:** [README.md](../README.md)
   - Understand features
   - Read quick start
   - Look at basic examples

2. **Day 2:** [INSTALLATION.md](INSTALLATION.md)
   - Install the package
   - Set up database
   - Create first model

3. **Day 3:** [EXAMPLES.md](EXAMPLES.md)
   - Run SELECT examples
   - Try INSERT/UPDATE/DELETE
   - Practice WHERE conditions

4. **Day 4:** [API.md](API.md)
   - Study method signatures
   - Understand parameters
   - Learn all available methods

5. **Day 5:** [ARCHITECTURE.md](ARCHITECTURE.md)
   - Understand system design
   - Learn design patterns
   - Plan your extensions

### For Intermediate Users

1. **Advanced Queries** → [EXAMPLES.md](EXAMPLES.md#advanced-examples)
2. **Architecture** → [ARCHITECTURE.md](ARCHITECTURE.md)
3. **Optimization** → [TROUBLESHOOTING.md](TROUBLESHOOTING.md#performance-issues)
4. **Contributing** → [CONTRIBUTING.md](CONTRIBUTING.md)

### For Experienced Developers

1. **System Design** → [ARCHITECTURE.md](ARCHITECTURE.md)
2. **Contributing** → [CONTRIBUTING.md](CONTRIBUTING.md)
3. **Source Code** → [src/](../src/)
4. **Extending** → [ARCHITECTURE.md#extension-points](ARCHITECTURE.md#extension-points)

---

## 🆘 Getting Help

### I have a problem

1. **Check:** [TROUBLESHOOTING.md](TROUBLESHOOTING.md)
2. **Search:** README and API docs
3. **Debug:** Use tips from TROUBLESHOOTING
4. **Ask:** Contact author

### I have an idea

1. **Read:** [CONTRIBUTING.md](CONTRIBUTING.md)
2. **Check:** [ARCHITECTURE.md](ARCHITECTURE.md#extension-points)
3. **Propose:** Create issue or discussion

### I want to contribute

1. **Read:** [CONTRIBUTING.md](CONTRIBUTING.md)
2. **Setup:** Follow development workflow
3. **Code:** Follow code style guidelines
4. **Test:** Add tests and documentation
5. **Submit:** Create pull request

---

## 📝 Documentation Highlights

### Most Viewed Sections

- 🌟 [Quick Start](../README.md#quick-start) - Most popular
- 🌟 [API Reference](API.md) - Most referenced
- 🌟 [Code Examples](EXAMPLES.md) - Most copied
- 🌟 [Troubleshooting](TROUBLESHOOTING.md) - Most needed

### Best Learning Resources

- 📚 [EXAMPLES.md](EXAMPLES.md) - Best for learning
- 📚 [ARCHITECTURE.md](ARCHITECTURE.md) - Best for understanding
- 📚 [API.md](API.md) - Best for reference

### Most Important Files

- ✅ [README.md](../README.md) - Start here
- ✅ [INSTALLATION.md](INSTALLATION.md) - Setup
- ✅ [EXAMPLES.md](EXAMPLES.md) - Learn by doing

---

## 🔗 File Reference

### Documentation Files

```
docs/
├── INDEX.md              ← You are here
├── INSTALLATION.md       ← Setup guide
├── API.md               ← API reference
├── EXAMPLES.md          ← Code examples
├── ARCHITECTURE.md      ← System design
├── TROUBLESHOOTING.md   ← Problem solving
└── CONTRIBUTING.md      ← Development guide
```

### Source Files

```
src/
├── Core/
│   ├── Model.php        ← Base model class
│   ├── Builder.php      ← Query builder
│   ├── Database.php     ← Connection manager
│   └── Request.php      ← Query builder
├── Models/
│   └── User.php         ← Example model
├── Entity/
│   └── ORMRequest.php   ← ORM request entity
└── Trait/
    ├── LauchRequest.php ← Query execution
    └── ORMPrepare.php   ← Query preparation
```

---

## 📅 Last Updated

- **Documentation Version:** 1.0
- **Date:** June 3, 2026
- **MyORM Version:** Compatible with latest

---

## 💡 Tips

- **Bookmark this page** for quick reference
- **Read README first** before asking questions
- **Check examples** before looking at API
- **Read TROUBLESHOOTING** if stuck
- **Use CONTRIBUTING** when reporting issues

---

## 🎓 Related Resources

- [PHP Manual](https://www.php.net/manual/)
- [PDO Documentation](https://www.php.net/manual/en/class.pdo.php)
- [SQLite Docs](https://www.sqlite.org/docs.html)
- [MySQL Docs](https://dev.mysql.com/doc/)
- [PostgreSQL Docs](https://www.postgresql.org/docs/)

---

**Happy coding with MyORM! 🚀**

For questions: mendrika.randriamora13@gmail.com
