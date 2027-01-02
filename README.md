# phpquoteshellarg

php quote shell arguments function, for KhControlPanel.

Original implementation written for KhControlPanel. Single standalone
file, doing a better job than PHP's builtin `escapeshellarg()`, which
can strip or change non-ASCII and control characters.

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
