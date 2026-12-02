<?php

namespace Tests\Unit;

use App\Services\PostService;
use PHPUnit\Framework\TestCase;

class PostServiceTest extends TestCase
{
    private PostService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new PostService;
    }

    public function test_empty_content_has_one_minute_reading_time(): void
    {
        $this->assertSame(1, $this->service->calculateReadingTime(''));
    }

    public function test_200_words_have_one_minute_reading_time(): void
    {
        $content = implode(' ', array_fill(0, 200, 'слово'));

        $this->assertSame(1, $this->service->calculateReadingTime($content));
    }

    public function test_201_words_have_two_minutes_reading_time(): void
    {
        $content = implode(' ', array_fill(0, 201, 'слово'));

        $this->assertSame(2, $this->service->calculateReadingTime($content));
    }

    public function test_html_tags_are_not_counted_as_words(): void
    {
        $this->assertSame(
            1,
            $this->service->calculateReadingTime('<p>Привіт світ</p>')
        );
    }
}
