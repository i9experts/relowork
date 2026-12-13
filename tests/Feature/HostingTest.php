<?php

it('redirects www to the bare domain, keeping path and query', function () {
    $this->get('https://www.reliowork.com/login?subdomain=acme')
        ->assertStatus(301)
        ->assertRedirect('https://reliowork.com/login?subdomain=acme');
});

it('keeps https in the www redirect behind the hosting proxy', function () {
    $this->withHeaders([
        'X-Forwarded-Proto' => 'https',
        'X-Forwarded-Port' => '443',
    ])->get('http://www.reliowork.com/')
        ->assertStatus(301)
        ->assertRedirect('https://reliowork.com/');
});

it('builds https asset links when the proxy says the request was https', function () {
    \App\Models\Organization::create([
        'registration_number' => 'REG-H1',
        'organization_name' => 'Hosted Org',
        'email' => 'hosted@example.com',
        'domain' => 'hosted',
    ]);

    $this->withHeaders([
        'X-Forwarded-Proto' => 'https',
        'X-Forwarded-Host' => 'reliowork.com',
        'X-Forwarded-Port' => '443',
    ])->get('http://reliowork.com/login')
        ->assertOk()
        ->assertSee('https://reliowork.com/assets/css/style.css', false);
});
