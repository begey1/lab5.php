<?php

namespace App\Http\Controllers;

class SentryTestController extends Controller
{
    public function __invoke(): never
    {
        throw new \RuntimeException(
            'Internet Blog Sentry integration test'
        );
    }
}
