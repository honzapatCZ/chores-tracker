<?php

namespace Tests\Unit\Models;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    public function test_user_creation_with_default_values(): void
    {
        $user = new User();

        $this->assertNull($user->getId());
        $this->assertEquals('', $user->getEmail());
        $this->assertEquals('', $user->getUsername());
        $this->assertEquals('user', $user->getRole());
        $this->assertEquals(0, $user->getPoints());
        $this->assertTrue($user->isActive());
        $this->assertNull($user->getProfileImage());
    }

    public function test_user_creation_with_data(): void
    {
        $data = [
            'id' => 1,
            'email' => 'test@example.com',
            'username' => 'testuser',
            'password_hash' => 'hashed_password',
            'role' => 'admin',
            'points' => 100,
            'is_active' => true,
            'profile_image' => 'profile.jpg'
        ];

        $user = new User($data);

        $this->assertEquals(1, $user->getId());
        $this->assertEquals('test@example.com', $user->getEmail());
        $this->assertEquals('testuser', $user->getUsername());
        $this->assertEquals('admin', $user->getRole());
        $this->assertEquals(100, $user->getPoints());
        $this->assertTrue($user->isActive());
        $this->assertEquals('profile.jpg', $user->getProfileImage());
    }

    public function test_setters_and_getters(): void
    {
        $user = new User();

        $user->setEmail('new@example.com');
        $user->setUsername('newuser');
        $user->setRole('manager');
        $user->setPoints(50);

        $this->assertEquals('new@example.com', $user->getEmail());
        $this->assertEquals('newuser', $user->getUsername());
        $this->assertEquals('manager', $user->getRole());
        $this->assertEquals(50, $user->getPoints());
    }

    public function test_user_role_validation(): void
    {
        $user = new User(['role' => 'invalid_role']);
        
        // The model should accept any role string
        $this->assertEquals('invalid_role', $user->getRole());
        
        // Test with valid roles
        $user->setRole('user');
        $this->assertEquals('user', $user->getRole());
        
        $user->setRole('admin');
        $this->assertEquals('admin', $user->getRole());
    }
}