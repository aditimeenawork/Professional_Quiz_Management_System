<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function adminUser(array $attributes = []): User
    {
        return User::factory()->admin()->create($attributes);
    }

    protected function studentUser(array $attributes = []): User
    {
        return User::factory()->student()->create($attributes);
    }

    protected function actingAsAdmin(array $attributes = []): User
    {
        $user = $this->adminUser($attributes);
        $this->actingAs($user);

        return $user;
    }

    protected function actingAsStudent(array $attributes = []): User
    {
        $user = $this->studentUser($attributes);
        $this->actingAs($user);

        return $user;
    }
}
