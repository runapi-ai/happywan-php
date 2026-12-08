<?php

declare(strict_types=1);

namespace RunApi\Happywan;

final class Types
{
    /**
     * Allowed model slugs for text to video requests.
     *
     * @var list<string>
     */
    public const TEXT_TO_VIDEO_MODELS = ['happywan', 'happywan-prime'];

    private function __construct()
    {
    }
}
