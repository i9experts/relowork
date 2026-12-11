<?php

use App\Models\Organization;

beforeEach(function () {
    Organization::create([
        'registration_number' => 'REG-0001',
        'organization_name' => 'Test Org',
        'email' => 'org@example.com',
        'domain' => 'testorg',
        'active_status' => true,
    ]);
});

it('shows the landing page to guests on the base address', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Reliowork')
        ->assertSee(route('organization.register'), false)
        ->assertSee(route('login'), false);
});

it('sends guests on an organization address straight to login', function () {
    $this->get('/?subdomain=testorg')
        ->assertRedirect(route('login', ['subdomain' => 'testorg']));
});

it('still sends a fresh install with no organizations to registration', function () {
    Organization::query()->forceDelete();

    $this->get('/')->assertRedirect(route('organization.register'));
});

it('renders every guest page through the shared layout', function (string $url) {
    $this->get($url)
        ->assertOk()
        ->assertSee('assets/css/style.css', false)
        ->assertSee('gradient-header', false);
})->with([
    'landing' => ['/'],
    'login' => ['/login'],
    'forgot password' => ['/forgot-password'],
    'reset password' => ['/password/reset/some-token?email=a@example.com'],
    'organization register' => ['/organization/register'],
]);

it('shows the real organization address on the registration form', function () {
    config(['app.url' => 'https://api.reliowork.com']);

    $this->get('/organization/register')
        ->assertOk()
        ->assertSee('.api.reliowork.com')
        ->assertDontSee('relowork.com');
});

it('spells the brand Reliowork on guest pages', function (string $url) {
    $this->get($url)->assertOk()->assertDontSee('ReloWork');
})->with(['/', '/login', '/forgot-password', '/organization/register']);
