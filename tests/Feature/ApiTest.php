<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class ApiTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->withHeaders([
            'Accept' => "application/json"
        ])->postJson("/api/feriados", [
            'nome' => "dia do pastel",
            'data' => '26-02-2004',
        ]);

        $response->assertStatus(201);

        $response->json();
    }
}
