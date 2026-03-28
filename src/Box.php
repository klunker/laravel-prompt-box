<?php

namespace Klunker\LaravelBoxPrompt;

use Laravel\Prompts\Prompt;

/**
 * Box Prompt
 *
 * Display a bordered box in the terminal with optional title, footer, and info text.
 */
class Box extends Prompt
{
    /**
     * Create a new Box instance.
     *
     * @param  string  $message The content/body of the box
     * @param  string  $title Optional title displayed in the top border
     * @param  string  $footer Optional footer displayed in the bottom border
     * @param  string  $color Color theme for the box borders
     * @param  string  $info Optional info text displayed in the bottom right corner
     */
    public function __construct(
        public string $message,
        public string $title = '',
        public string $footer = '',
        public string $color = 'gray',
        public string $info = '',
    ) {
        //
    }

    /**
     * Display the box to the output.
     */
    public function display(): void
    {
        $this->prompt();
    }

    /**
     * Display the box and return the result.
     */
    public function prompt(): bool
    {
        $this->capturePreviousNewLines();

        if (static::shouldFallback()) {
            return $this->fallback();
        }

        $this->state = 'submit';

        static::output()->write($this->renderTheme());

        return true;
    }

    /**
     * Get the value of the prompt (always returns true for display-only prompts).
     */
    public function value(): bool
    {
        return true;
    }
}


