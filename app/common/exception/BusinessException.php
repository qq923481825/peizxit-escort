<?php
declare(strict_types=1);
namespace app\common\exception;

use RuntimeException;

class BusinessException extends RuntimeException
{
    private array $context;

    public function __construct(int $code, string $message, array $context = [])
    {
        parent::__construct($message, $code);
        $this->context = $context;
    }

    public function getContext(): array
    {
        return $this->context;
    }
}
