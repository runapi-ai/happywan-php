# HappyWan PHP SDK for RunAPI

[![Packagist](https://img.shields.io/packagist/v/runapi-ai/happywan)](https://packagist.org/packages/runapi-ai/happywan)
[![License](https://img.shields.io/github/license/runapi-ai/happywan-php)](https://github.com/runapi-ai/happywan-php/blob/main/LICENSE)

The HappyWan PHP SDK is the language-specific package for HappyWan
on RunAPI. Use this package when your application needs Composer installs,
associative-array request bodies, task status lookup, and consistent RunAPI
errors in PHP.

This README is the PHP package guide for the public `happywan-php` split
repository. For model details, use https://runapi.ai/models/happywan; for API
reference, use https://runapi.ai/docs/api/happywan/text-to-video; for SDK docs, use
https://runapi.ai/docs/resources/sdks.

## Install

```bash
composer require runapi-ai/happywan
```

## Quick start

```php
<?php

require __DIR__ . "/vendor/autoload.php";

use RunApi\Happywan\HappywanClient;

$client = new HappywanClient(); // reads RUNAPI_API_KEY



$task = $client->textToVideo->create([
    'model' => 'happywan',
    'aspect_ratio' => 'auto',
    'duration_seconds' => -1,
    'first_frame_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
    'generate_audio' => true,
    'last_frame_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
    'output_resolution' => '480p',
    'prompt' => 'A precise product render on white marble',
    'reference_audio_urls' => ['sample'],
    'reference_image_urls' => ['https://cdn.runapi.ai/public/samples/image.jpg'],
    'reference_task_type' => 'auto',
    'reference_video_urls' => ['sample'],
]);

$status = $client->textToVideo->get($task->id);

$result = $client->textToVideo->run([
    'model' => 'happywan',
    'aspect_ratio' => 'auto',
    'duration_seconds' => -1,
    'first_frame_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
    'generate_audio' => true,
    'last_frame_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
    'output_resolution' => '480p',
    'prompt' => 'A serene mountain lake at dawn',
    'reference_audio_urls' => ['sample'],
    'reference_image_urls' => ['https://cdn.runapi.ai/public/samples/image.jpg'],
    'reference_task_type' => 'auto',
    'reference_video_urls' => ['sample'],
]);

echo $result->videos[0]->url . PHP_EOL;
```

Use `create()` to submit a task and return quickly, `get()` to fetch the latest
task state, and `run()` when a script should create and poll until completion.
In web request handlers, prefer `create()` plus webhook or later `get()`
polling so a worker is not held open.


RunAPI-generated file URLs are temporary. Download and store generated files
in your own durable storage within the retention window; do not treat returned
URLs as long-term assets.

## Language notes

Pass request parameters as associative arrays with snake_case keys. The
available resources are `textToVideo`. Keep `RUNAPI_API_KEY` in the environment
or your secret manager; never commit API keys or callback secrets.

## Links

- Model page: https://runapi.ai/models/happywan
- SDK docs: https://runapi.ai/docs/resources/sdks
- Product docs: https://runapi.ai/docs/api/happywan/text-to-video
- Pricing and rate limits: https://runapi.ai/models/happywan/happywan
- Full catalog: https://runapi.ai/models
- GitHub repository: https://github.com/runapi-ai/happywan-php
- Multi-language SDK repository: https://github.com/runapi-ai/happywan-sdk

## License

Licensed under the Apache License, Version 2.0.
