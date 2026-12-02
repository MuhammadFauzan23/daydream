<?php

namespace Tests\Feature;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class JournalBalancingTest extends TestCase
{
    #[Test] public function project_boots_and_login_route_is_available(): void
    {
        $response = $this->get('/login');
        $response->assertOk();
    }
}
