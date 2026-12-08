<?php

declare(strict_types=1);

namespace RunApi\Happywan\Tests\Unit;

use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use RunApi\Core\ClientOptions;
use RunApi\Core\Errors\ValidationException;
use RunApi\Core\Resources\Pricing;
use RunApi\Core\Tests\Fixtures\QueueHttpClient;
use RunApi\Happywan\HappywanClient;
use RunApi\Happywan\Models\CompletedVideoTaskResponse;
use RunApi\Happywan\Resources\TextToVideo;

final class HappywanClientTest extends TestCase
{
    public function testExposesTypedResources(): void
    {
        $client = new HappywanClient(new ClientOptions(apiKey: 'k', httpClient: new QueueHttpClient([]), maxRetries: 0));

        self::assertInstanceOf(TextToVideo::class, $client->textToVideo);
        self::assertInstanceOf(Pricing::class, $client->pricing);
    }

    public function testCreatePostsCompactedBodyToCorrectPath(): void
    {
        $transport = new QueueHttpClient([
            new Response(200, [], '{"id":"task_1"}'),
        ]);
        $client = new HappywanClient(new ClientOptions(apiKey: 'k', httpClient: $transport, maxRetries: 0));

        $task = $client->textToVideo->create([
            'model' => 'happywan',
            'prompt' => 'A product render',
            'first_frame_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
            'last_frame_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
            'reference_image_urls' => ['https://cdn.runapi.ai/public/samples/image.jpg'],
            'reference_video_urls' => ['sample'],
            'reference_audio_urls' => ['sample'],
            'reference_task_type' => 'auto',
            'output_resolution' => '480p',
            'aspect_ratio' => 'auto',
            'duration_seconds' => -1,
            'generate_audio' => true,
            'callback_url' => '',
            'seed' => null,
        ]);

        $body = json_decode((string) $transport->requests[0]->getBody(), true, flags: JSON_THROW_ON_ERROR);

        self::assertSame('task_1', $task->id);
        self::assertSame('/api/v1/happywan/text_to_video', $transport->requests[0]->getUri()->getPath());
        self::assertSame('happywan', $body['model']);
        self::assertArrayNotHasKey('callback_url', $body);
        self::assertArrayNotHasKey('seed', $body);
    }

    public function testRunReturnsTypedCompletedResponseAndPreservesUnknownFields(): void
    {
        $transport = new QueueHttpClient([
            new Response(200, [], '{"id":"task_1"}'),
            new Response(200, [], '{"id":"task_1","status":"completed","videos":[{"url":"https://file.runapi.ai/result"}],"generation_stage":"all_audios_ready","extra_field":"kept"}'),
        ]);
        $client = new HappywanClient(new ClientOptions(apiKey: 'k', httpClient: $transport, maxRetries: 0));

        $result = $client->textToVideo->run([
            'model' => 'happywan',
            'prompt' => 'A product render',
            'first_frame_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
            'last_frame_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
            'reference_image_urls' => ['https://cdn.runapi.ai/public/samples/image.jpg'],
            'reference_video_urls' => ['sample'],
            'reference_audio_urls' => ['sample'],
            'reference_task_type' => 'auto',
            'output_resolution' => '480p',
            'aspect_ratio' => 'auto',
            'duration_seconds' => -1,
            'generate_audio' => true,
        ]);

        self::assertInstanceOf(CompletedVideoTaskResponse::class, $result);
        self::assertSame('https://file.runapi.ai/result', $result->videos[0]->url);
        self::assertSame('kept', $result->toArray()['extra_field']);
        self::assertSame('/api/v1/happywan/text_to_video/task_1', $transport->requests[1]->getUri()->getPath());
    }

    public function testCompletedResponseRequiresResultFiles(): void
    {
        $transport = new QueueHttpClient([
            new Response(200, [], '{"id":"task_1"}'),
            new Response(200, [], '{"id":"task_1","status":"completed"}'),
        ]);
        $client = new HappywanClient(new ClientOptions(apiKey: 'k', httpClient: $transport, maxRetries: 0));

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('videos is required');

        $client->textToVideo->run([
            'model' => 'happywan',
            'prompt' => 'A product render',
            'first_frame_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
            'last_frame_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
            'reference_image_urls' => ['https://cdn.runapi.ai/public/samples/image.jpg'],
            'reference_video_urls' => ['sample'],
            'reference_audio_urls' => ['sample'],
            'reference_task_type' => 'auto',
            'output_resolution' => '480p',
            'aspect_ratio' => 'auto',
            'duration_seconds' => -1,
            'generate_audio' => true,
        ]);
    }

    public function testSecondaryResourceUsesItsOwnPath(): void
    {
        $transport = new QueueHttpClient([
            new Response(200, [], '{"id":"task_2"}'),
        ]);
        $client = new HappywanClient(new ClientOptions(apiKey: 'k', httpClient: $transport, maxRetries: 0));

        $client->textToVideo->create([
            'model' => 'happywan',
            'prompt' => 'A product render',
            'first_frame_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
            'last_frame_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
            'reference_image_urls' => ['https://cdn.runapi.ai/public/samples/image.jpg'],
            'reference_video_urls' => ['sample'],
            'reference_audio_urls' => ['sample'],
            'reference_task_type' => 'auto',
            'output_resolution' => '480p',
            'aspect_ratio' => 'auto',
            'duration_seconds' => -1,
            'generate_audio' => true,
        ]);

        self::assertSame('/api/v1/happywan/text_to_video', $transport->requests[0]->getUri()->getPath());
    }
}
