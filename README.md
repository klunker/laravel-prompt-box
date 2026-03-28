# Laravel Box Prompt

A bordered box display element for Laravel Prompts.

## Installation

```bash
composer require klunker/laravel-box-prompt
```

## Usage

```php
use function Laravel\Prompts\box;

box(
    message: "Your message here",
    title: 'Optional Title',
    footer: 'Optional Footer',
    color: 'blue',
    info: 'v1.0',
);
```

## License

MIT
