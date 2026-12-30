<?php

namespace Consilience\Laravel\MessageFlow\Tests\Unit;

use Consilience\Laravel\MessageFlow\Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    function a_test_will_pass()
    {
        $this->assertTrue(true);
    }
}
