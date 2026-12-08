<?php

declare(strict_types=1);

namespace RunApi\Happywan;

use RunApi\Core\BaseClient;
use RunApi\Core\ClientOptions;
use RunApi\Happywan\Resources\TextToVideo;

/**
 * HappyWan RunAPI PHP client.
 *
 * The client exposes typed model resources plus the universal `files` and
 * `account` resources.
 */
final class HappywanClient extends BaseClient
{
    /** Text to video operations for HappyWan. */
    public readonly TextToVideo $textToVideo;

    /** Create a HappyWan client with optional API key, base URL, and transport overrides. */
    public function __construct(ClientOptions $options = new ClientOptions())
    {
        parent::__construct($options);
        $this->textToVideo = TextToVideo::fromHttp($this->http);
    }
}
