<?php

afterEach(function (): void {
    if (app()->maintenanceMode()->active()) {
        $this->artisan('up');
    }
});

test('maintenance mode without prerender returns branded 503 page', function (): void {
    $this->artisan('down');

    $response = $this->get('/');

    $response->assertStatus(503);
    $response->assertSee('Service Unavailable', false);
    $response->assertSee(config('app.name'), false);
});

test('maintenance mode with prerender returns maintenance page', function (): void {
    $this->artisan('down', [
        '--render' => 'errors.maintenance',
    ]);

    $response = $this->get('/');

    $response->assertStatus(503);
    $response->assertSeeText("We'll be back soon");
});

test('health check is reachable during maintenance mode', function (): void {
    $this->artisan('down');

    $this->get('/up')->assertOk();
});
