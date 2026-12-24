<?php

declare(strict_types=1);

use App\Models\User;

it('shows the authentication code form on the two-factor challenge', function (): void {
    $this->withSession(['login.id' => User::factory()->withTwoFactor()->create()->id]);

    $page = visit('/two-factor-challenge');

    $page->assertSee('Enter the authentication code provided by your authenticator application.')
        ->assertPresent('#otp')
        ->assertNoJavaScriptErrors();
});

it('switches the two-factor challenge to the recovery code form', function (): void {
    $this->withSession(['login.id' => User::factory()->withTwoFactor()->create()->id]);

    $page = visit('/two-factor-challenge');

    $page->click('login using a recovery code')
        ->assertSee('Please confirm access to your account by entering one of your emergency recovery codes.')
        ->assertPresent('input[name="recovery_code"]')
        ->assertNoJavaScriptErrors();
});
