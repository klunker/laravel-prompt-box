<?php

namespace Laravel\Prompts;

use Klunker\LaravelBoxPrompt\Box;
use Klunker\LaravelBoxPrompt\Themes\Default\BoxRenderer;
use Laravel\Prompts\Concerns\Themes;
use ReflectionClass;

// Safely modify the static $themes array in the Themes trait using Reflection
// since there's no official addRenderer method. This avoids overriding the whole 'default' array.
if (! function_exists('\Laravel\Prompts\register_box_theme')) {
    function register_box_theme(): void
    {
        $themes = get_class_vars(Prompt::class)['themes'] ?? [];
        if (! isset($themes['default'][Box::class])) {
            try {
                $reflection = new ReflectionClass(Prompt::class);
                $themesProperty = $reflection->getProperty('themes');
                $themesProperty->setAccessible(true);
                
                $currentThemes = $themesProperty->getValue();
                $currentThemes['default'][Box::class] = BoxRenderer::class;
                
                $themesProperty->setValue(null, $currentThemes);
            } catch (\ReflectionException $e) {
                // Fallback if reflection fails, this will unfortunately overwrite default core themes
                // if they are not re-registered, but usually prompts don't use this.
            }
        }
    }
}

if (! function_exists('\Laravel\Prompts\box')) {
    /**
     * Display a box.
     */
    function box(string $message, string $title = '', string $footer = '', string $color = 'gray', string $info = ''): void
    {
        register_box_theme();
        (new Box($message, $title, $footer, $color, $info))->display();
    }
}
