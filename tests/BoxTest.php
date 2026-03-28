<?php

use Klunker\LaravelBoxPrompt\Box;
use Laravel\Prompts\Prompt;

use function Laravel\Prompts\box;

test('it renders a box', function () {
    Prompt::fake();

    box(
        message: 'Hello World',
        title: 'Title',
        footer: 'Footer',
        color: 'blue',
        info: 'v1.0'
    );

    Prompt::assertOutputContains('Title');
    Prompt::assertOutputContains('Hello World');
    Prompt::assertOutputContains('Footer');
    Prompt::assertOutputContains('v1.0');
});

test('it can handle multiple lines', function () {
    Prompt::fake();

    box(
        message: "Line 1\nLine 2",
        title: 'Multi-line'
    );

    Prompt::assertOutputContains('Multi-line');
    Prompt::assertOutputContains('Line 1');
    Prompt::assertOutputContains('Line 2');
});
