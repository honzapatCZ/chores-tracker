<?php
namespace App\Models;

/**
 * User Model - Represents a user entity with business logic.
 * DATA ACCESS is handled by UserRepository, NOT this class.
 */
class User
{
    public ?int $id = null;
    public string $email = '';
    public string $username = '';
    public string $password_hash = '';
    public string $role = 'user'; // 'user', 'manager', 'admin'
    public int $points = 0;
    public ?string $created_at = null;
    public bool $is_active = true;
    public ?string $profile_image = null;

    /**
     * @param array<string, mixed> $data
     */
    public function __construct(array $data = [])
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->email = $data['email'] ?? '';
        $this->username = $data['username'] ?? '';
        $this->password_hash = $data['password_hash'] ?? '';
        $this->role = $data['role'] ?? 'user';
        $this->points = (int) ($data['points'] ?? 0);
        $this->created_at = $data['created_at'] ?? null;
        $this->is_active = (bool) ($data['is_active'] ?? true);
        $this->profile_image = $data['profile_image'] ?? null;
    }

    // Getters (for backward compatibility)
    public function getId(): ?int { return $this->id; }
    public function getEmail(): string { return $this->email; }
    public function getUsername(): string { return $this->username; }
    public function getRole(): string { return $this->role; }
    public function getPoints(): int { return $this->points; }
    public function getCreatedAt(): ?string { return $this->created_at; }
    public function isActive(): bool { return $this->is_active; }
    public function getProfileImage(): ?string { return $this->profile_image; }

    // Setters with type hints
    public function setEmail(string $email): void { $this->email = $email; }
    public function setUsername(string $username): void { $this->username = $username; }
    public function setRole(string $role): void { $this->role = $role; }
    public function setPoints(int $points): void { $this->points = $points; }
    public function setActive(bool $active): void { $this->is_active = $active; }
    public function setProfileImage(?string $image): void { $this->profile_image = $image; }
    public function setPasswordHash(string $hash): void { $this->password_hash = $hash; }

    // Business Logic
    public function addPoints(int $amount): void
    {
        $this->points += $amount;
    }

    public function deductPoints(int $amount): bool
    {
        if ($this->points >= $amount) {
            $this->points -= $amount;
            return true;
        }
        return false;
    }

    public function hasEnoughPoints(int $requiredPoints): bool
    {
        return $this->points >= $requiredPoints;
    }

    public function isManager(): bool
    {
        return $this->role === 'manager' || $this->role === 'admin';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isRegularUser(): bool
    {
        return $this->role === 'user';
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'username' => $this->username,
            'role' => $this->role,
            'points' => $this->points,
            'is_active' => $this->is_active,
            'profile_image' => $this->profile_image,
            'password_hash' => $this->password_hash,
            'created_at' => $this->created_at
        ];
    }
}