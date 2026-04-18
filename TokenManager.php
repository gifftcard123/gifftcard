<?php

require_once __DIR__ . '/TokenHelper.php';

class TokenManager
{
    private array $config;

    public function __construct(array $config = [])
    {
        $this->config = $config;
    }

    public function getAccessToken(): string
    {
        return getAccessToken();
    }
}
