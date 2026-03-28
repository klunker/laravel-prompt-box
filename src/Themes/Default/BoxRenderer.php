<?php

namespace Klunker\LaravelBoxPrompt\Themes\Default;

use Klunker\LaravelBoxPrompt\Box;
use Laravel\Prompts\Themes\Default\Renderer;
use Laravel\Prompts\Themes\Default\Concerns\DrawsBoxes;

class BoxRenderer extends Renderer
{
    use DrawsBoxes;

    /**
     * Render the box with title, message, footer, and optional info.
     *
     * @param  Box  $box The box prompt instance
     * @return $this
     */
    public function __invoke(Box $box): self
    {
        $this->box(
            title: $box->title,
            body: $box->message,
            footer: $box->footer,
            color: $box->color,
            info: $box->info,
        );

        return $this;
    }
}
