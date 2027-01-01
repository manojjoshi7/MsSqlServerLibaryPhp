# MsSqlServerLibraryPhp

A small PHP library for building and executing Microsoft SQL Server queries with PDO.

## Requirements

- PHP
- The PHP PDO SQLSRV driver
- A Microsoft SQL Server instance

The library currently uses the `sqlsrv` PDO driver.

## Installation

Clone the repository or copy `querySchema.php` into your PHP project:

```bash
git clone https://github.com/manojjoshi7/MsSqlServerLibaryPhp.git
cd MsSqlServerLibaryPhp
```

Include the library in your PHP script:

```php
require_once 'querySchema.php';
```

## Configuration

Set the SQL Server connection details in `querySchema.php`:

```php
private const _serverName = 'SERVER_NAME';
private const _dbName = 'DATABASE_NAME';
private const _userName = 'DATABASE_USER';
private const _userPassword = 'DATABASE_PASSWORD';
```

For a local SQL Server installation, `_serverName` may look similar to `localhost\SQLEXPRESS`.

## Usage

Create a `querySchema` instance, then chain methods to build a query.

### Select

```php
$object = new querySchema();

$users = $object
    ->__select([
        'name' => 'name',
        'lastname' => 'lastname',
        'id' => 'id',
    ])
    ->__table('users')
    ->__where([
        ['id', 1, 'equal'],
    ])
    ->__result();

print_r($users);
```

### Insert

```php
$object = new querySchema();

$object->__insert('users', [
    'name' => 'Manoj',
    'lastname' => 'Joshi',
]);
```

### Update

```php
$object = new querySchema();

$object
    ->__update('users', [
        'name' => 'Mohit',
        'lastname' => 'Rawat',
    ])
    ->__where([
        ['id', 3, 'equal'],
    ])
    ->__execute();
```

### Delete

```php
$object = new querySchema();

$object
    ->__delete('users')
    ->__where([
        ['id', 10, 'equal'],
    ])
    ->__execute();
```

### Custom query

```php
$object = new querySchema();

$object->__customQuery(
    'SELECT name, lastname FROM users WHERE id = ?',
    [1]
);

$users = $object->__getResult();
```

## Available Query Methods

- `__select`
- `__table`
- `__where`
- `__or`
- `__like`
- `__orLike`
- `__notLike`
- `__in`
- `__join`
- `__orderBy`
- `__groupBY`
- `__having`
- `__limit`
- `__top`
- `__insert`
- `__update`
- `__delete`
- `__customQuery`
- `__result`
- `__execute`
- `__getResult`

The project includes SQL functions and additional examples in `testQuery.txt`.
