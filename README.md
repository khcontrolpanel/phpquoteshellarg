# phpquoteshellarg

php quote shell arguments function, for KhControlPanel.

Fork of `hestiacp/phpquoteshellarg`, with the namespace renamed
`Hestiacp` → `Khcontrolpanel`. Single standalone file, doing a better
job than PHP's builtin `escapeshellarg()`.

Developed by https://github.com/divinity76/phpquoteshellarg

## Installation

```bash
composer require 'khcontrolpanel/phpquoteshellarg'
```

## Usage

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');
use function Khcontrolpanel\quoteshellarg\quoteshellarg;

$str = "æøå\x01";
var_dump(["str" => $str, "escapeshellarg" => escapeshellarg($str), "quoteshellarg" => quoteshellarg($str)]);
```
