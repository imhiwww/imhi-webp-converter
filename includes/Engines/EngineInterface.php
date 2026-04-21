<?php
namespace Imhi\WebPConverter\Engines;

defined('ABSPATH') || exit;

interface EngineInterface {
    public function convert(string $sourcePath, string $destinationPath): bool;
    public function isSupported(): bool;
}