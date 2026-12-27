<?php

namespace App\Application;

final class WriteFailure extends \RuntimeException
{
    public function __construct(public readonly bool $constraint, \Throwable $previous)
    {
        parent::__construct($previous->getMessage(), 0, $previous);
    }
}
