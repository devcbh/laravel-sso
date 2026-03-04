<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Tests\TestCase;
use Mockery;

class SocialiteAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_redirects_to_github()
    {
        $response = $this->get(route('social.redirect', ['provider' => 'github']));

        $response->assertStatus(302);
        $this->assertStringContainsString('github.com/login/oauth/authorize', $response->getTargetUrl());
    }

    public function test_it_authenticates_a_github_user()
    {
        $this->mockSocialiteUser('github', '12345', 'test@example.com', 'Test User');

        $response = $this->get(route('social.callback', ['provider' => 'github']));

        $response->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'name' => 'Test User',
            'provider_id' => '12345',
            'provider_name' => 'github',
        ]);

        $this->assertAuthenticated();
    }

    public function test_it_authenticates_a_facebook_user()
    {
        $this->mockSocialiteUser('facebook', 'fb-123', 'fb@example.com', 'Facebook User');

        $response = $this->get(route('social.callback', ['provider' => 'facebook']));

        $response->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', [
            'email' => 'fb@example.com',
            'name' => 'Facebook User',
            'provider_id' => 'fb-123',
            'provider_name' => 'facebook',
        ]);

        $this->assertAuthenticated();
    }

    public function test_it_authenticates_an_apple_user()
    {
        $this->mockSocialiteUser('apple', 'apple-123', 'apple@example.com', 'Apple User');

        $response = $this->get(route('social.callback', ['provider' => 'apple']));

        $response->assertRedirect('/dashboard');

        $this->assertDatabaseHas('users', [
            'email' => 'apple@example.com',
            'name' => 'Apple User',
            'provider_id' => 'apple-123',
            'provider_name' => 'apple',
        ]);

        $this->assertAuthenticated();
    }

    protected function mockSocialiteUser(string $providerName, string $id, string $email, string $name)
    {
        $abstractUser = Mockery::mock('Laravel\Socialite\Two\User');
        $abstractUser->shouldReceive('getId')->andReturn($id)
            ->shouldReceive('getEmail')->andReturn($email)
            ->shouldReceive('getName')->andReturn($name)
            ->shouldReceive('getNickname')->andReturn($name)
            ->shouldReceive('getAvatar')->andReturn('https://example.com/avatar.jpg');

        $abstractUser->token = 'fake-token';
        $abstractUser->refreshToken = 'fake-refresh-token';

        $provider = Mockery::mock('Laravel\Socialite\Two\AbstractProvider');
        $provider->shouldReceive('user')->andReturn($abstractUser);

        Socialite::shouldReceive('driver')->with($providerName)->andReturn($provider);
    }
}
