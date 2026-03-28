<?php

namespace Klunker\LaravelBoxPrompt\Themes\Default;

use Klunker\LaravelBoxPrompt\Box;
use Laravel\Prompts\Themes\Default\Renderer;
use Laravel\Prompts\Themes\Default\Concerns\DrawsBoxes;

class BoxRenderer extends Renderer
{
    use DrawsBoxes;

    /**
     * Render the box.
     */
    public function __invoke(Box $box): string
    {
        $this->box(
            $box->title,
            $box->message,
            $box->footer,
            $box->color,
            $box->info,
        );

        return $this;
    }
}
