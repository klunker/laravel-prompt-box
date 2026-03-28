<?php

namespace Laravel\Prompts;

use Klunker\LaravelBoxPrompt\Box;
use Klunker\LaravelBoxPrompt\Themes\Default\BoxRenderer;
use ReflectionClass;

if (! function_exists('\Laravel\Prompts\box')) {
    /**
     * Display a bordered box.
     *
     * @param  string  $message The content of the box
     * @param  string  $title Optional title displayed in the top border
     * @param  string  $footer Optional footer displayed in the bottom border
     * @param  string  $color Color theme for the box (gray, red, green, yellow, blue, magenta, cyan, white)
     * @param  string  $info Optional info text displayed in the bottom right
     */
    function box(
        string $message,
        string $title = '',
        string $footer = '',
        string $color = 'gray',
        string $info = '',
    ): void {
        // Register the Box renderer in the default theme
        static $registered = false;
        if (! $registered) {
            try {
                $reflection = new ReflectionClass(Prompt::class);
                $themesProperty = $reflection->getProperty('themes');
                $themes = $themesProperty->getValue();
                if (! isset($themes['default'][Box::class])) {
                    $themes['default'][Box::class] = BoxRenderer::class;
                    $themesProperty->setValue(null, $themes);
                }
            } catch (\ReflectionException $e) {
                // Silently fail if reflection is not available
            }
            $registered = true;
        }

        (new Box($message, $title, $footer, $color, $info))->display();
    }
}
