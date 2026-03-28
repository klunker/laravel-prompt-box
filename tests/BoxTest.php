<?php

use Klunker\LaravelBoxPrompt\Box;
use Laravel\Prompts\Prompt;

use function Laravel\Prompts\box;

describe('Box Prompt', function () {
    test('it renders a complete box with all parameters', function () {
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

    test('it renders a box with only message', function () {
        Prompt::fake();

        box(message: 'Just a message');

        Prompt::assertOutputContains('Just a message');
    });

    test('it can handle multiple lines in message', function () {
        Prompt::fake();

        box(
            message: "Line 1\nLine 2\nLine 3",
            title: 'Multi-line'
        );

        Prompt::assertOutputContains('Multi-line');
        Prompt::assertOutputContains('Line 1');
        Prompt::assertOutputContains('Line 2');
        Prompt::assertOutputContains('Line 3');
    });

    test('it can handle multiple lines in title and footer', function () {
        Prompt::fake();

        box(
            message: 'Content',
            title: 'Multi\nLine\nTitle',
            footer: 'Multi\nLine\nFooter'
        );

        Prompt::assertOutputContains('Content');
    });

    test('it renders with different colors', function () {
        Prompt::fake();

        box(message: 'Colored box', color: 'green');

        Prompt::assertOutputContains('Colored box');
    });

    test('it renders with info text', function () {
        Prompt::fake();

        box(
            message: 'Message',
            title: 'Title',
            footer: 'Footer',
            info: 'v2.0'
        );

        Prompt::assertOutputContains('v2.0');
    });

    test('Box instance can be created and displayed', function () {
        Prompt::fake();

        $box = new Box(
            message: 'Test Message',
            title: 'Test Title',
            footer: 'Test Footer',
            color: 'red',
            info: 'info'
        );

        $box->display();

        Prompt::assertOutputContains('Test Message');
        Prompt::assertOutputContains('Test Title');
        Prompt::assertOutputContains('Test Footer');
    });

    test('it returns true for value method', function () {
        $box = new Box(message: 'Test');
        expect($box->value())->toBe(true);
    });
});


