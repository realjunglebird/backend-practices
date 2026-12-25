<?php
declare(strict_types=1);

namespace App\Presentation\Http;

final class Request
{
    public function __construct(
        public readonly string $method,
        public readonly array $query,
        public readonly array $post,
        public readonly array $files
    ) {}

    public static function fromGlobals(): self
    {
        return new self($_SERVER['REQUEST_METHOD'] ?? 'GET', $_GET, $_POST, $_FILES);
    }

    public function isPost(): bool { return $this->method === 'POST'; }

    public function post(string $key): ?string
    {
        return isset($this->post[$key]) ? (string)$this->post[$key] : null;
    }

    public function queryInt(string $key): int
    {
        return (int)($this->query[$key] ?? 0);
    }
}
