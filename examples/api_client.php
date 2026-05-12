<?php
/**
 * Chores Tracker API Client
 * 
 * Example PHP CLI client for the Chores Tracker API.
 * Demonstrates basic API operations: list, take, complete, reject.
 * 
 * @package Examples
 * @version 1.0
 */

class ChoresTrackerApiClient
{
    private string $baseUrl;
    private string $cookieFile;

    /**
     * Constructor.
     * 
     * @param string $baseUrl The base URL of the API
     */
    public function __construct(string $baseUrl = 'http://localhost:8082')
    {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->cookieFile = tempnam(sys_get_temp_dir(), 'chores_tracker_cookies_');
    }

    /**
     * Destructor - cleanup cookie file.
     */
    public function __destruct()
    {
        if (file_exists($this->cookieFile)) {
            unlink($this->cookieFile);
        }
    }

    /**
     * Login to the API.
     * 
     * @param string $email User email
     * @param string $password User password
     * @return bool True if login successful, false otherwise
     */
    public function login(string $email, string $password): bool
    {
        $ch = curl_init($this->baseUrl . '/login');
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'email' => $email,
                'password' => $password,
                'csrf_token' => $this->getCsrfToken()
            ]),
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_COOKIEFILE => $this->cookieFile,
            CURLOPT_HEADER => true,
            CURLOPT_FOLLOWLOCATION => false
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return $httpCode === 302 || $httpCode === 200;
    }

    /**
     * Get CSRF token from the login page.
     * 
     * @return string The CSRF token
     */
    private function getCsrfToken(): string
    {
        $ch = curl_init($this->baseUrl . '/login');
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_COOKIEFILE => $this->cookieFile
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        // Extract CSRF token from HTML
        if (preg_match('/<input[^>]*name="csrf_token"[^>]*value="([^"]*)"/', $response, $matches)) {
            return $matches[1];
        }

        return '';
    }

    /**
     * Get all chores.
     * 
     * @param array<string, mixed> $filters Optional filters (search, category, limit, offset)
     * @return array<string, mixed> The API response
     */
    public function getChores(array $filters = []): array
    {
        $url = $this->baseUrl . '/api/chores';
        
        if (!empty($filters)) {
            $url .= '?' . http_build_query($filters);
        }

        $ch = curl_init($url);
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_COOKIEFILE => $this->cookieFile
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return json_decode($response, true) ?? [];
    }

    /**
     * Get a specific chore.
     * 
     * @param int $choreId The chore ID
     * @return array<string, mixed> The API response
     */
    public function getChore(int $choreId): array
    {
        $ch = curl_init($this->baseUrl . "/api/chores/{$choreId}");
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_COOKIEFILE => $this->cookieFile
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return json_decode($response, true) ?? [];
    }

    /**
     * Take a chore.
     * 
     * @param int $choreId The chore ID
     * @return array<string, mixed> The API response
     */
    public function takeChore(int $choreId): array
    {
        $ch = curl_init($this->baseUrl . "/api/chores/{$choreId}/take");
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_COOKIEFILE => $this->cookieFile
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return json_decode($response, true) ?? [];
    }

    /**
     * Complete a chore.
     * 
     * @param int $choreId The chore ID
     * @return array<string, mixed> The API response
     */
    public function completeChore(int $choreId): array
    {
        $ch = curl_init($this->baseUrl . "/api/chores/{$choreId}/complete");
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_COOKIEFILE => $this->cookieFile
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return json_decode($response, true) ?? [];
    }

    /**
     * Reject a chore.
     * 
     * @param int $choreId The chore ID
     * @return array<string, mixed> The API response
     */
    public function rejectChore(int $choreId): array
    {
        $ch = curl_init($this->baseUrl . "/api/chores/{$choreId}/reject");
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_COOKIEFILE => $this->cookieFile
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return json_decode($response, true) ?? [];
    }

    /**
     * Get leaderboard.
     * 
     * @return array<string, mixed> The API response
     */
    public function getLeaderboard(): array
    {
        $ch = curl_init($this->baseUrl . '/api/leaderboard');
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_COOKIEJAR => $this->cookieFile,
            CURLOPT_COOKIEFILE => $this->cookieFile
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true) ?? [];
    }
}

// Example usage
if (php_sapi_name() === 'cli') {
    echo "=== Chores Tracker API Client ===\n\n";

    // Create client
    $client = new ChoresTrackerApiClient('http://localhost:8082');

    // Login
    echo "1. Logging in...\n";
    $email = readline('Email (default: user@example.com): ');
    $email = $email ?: 'user@example.com';
    
    $password = readline('Password (default: password): ');
    $password = $password ?: 'password';

    if ($client->login($email, $password)) {
        echo "✓ Login successful\n\n";
    } else {
        echo "✗ Login failed\n\n";
        exit(1);
    }

    // Get all chores
    echo "2. Getting all chores...\n";
    $chores = $client->getChores();
    if ($chores['success']) {
        echo "✓ Found " . count($chores['data']) . " chores\n";
        foreach ($chores['data'] as $chore) {
            echo "  - [{$chore['id']}] {$chore['title']} ({$chore['points']} points)\n";
        }
    } else {
        echo "✗ Failed to get chores\n";
    }
    echo "\n";

    // Get specific chore
    echo "3. Getting chore details...\n";
    if (!empty($chores['data'])) {
        $choreId = $chores['data'][0]['id'];
        $chore = $client->getChore($choreId);
        if ($chore['success']) {
            echo "✓ Chore: {$chore['data']['title']}\n";
            echo "  Description: {$chore['data']['description']}\n";
            echo "  Points: {$chore['data']['points']}\n";
        } else {
            echo "✗ Failed to get chore details\n";
        }
    }
    echo "\n";

    // Take a chore
    echo "4. Taking a chore...\n";
    if (!empty($chores['data'])) {
        $choreId = $chores['data'][0]['id'];
        $result = $client->takeChore($choreId);
        if ($result['success']) {
            echo "✓ Chore taken successfully\n";
        } else {
            echo "✗ Failed to take chore: {$result['error']}\n";
        }
    }
    echo "\n";

    // Complete a chore
    echo "5. Completing a chore...\n";
    if (!empty($chores['data'])) {
        $choreId = $chores['data'][0]['id'];
        $result = $client->completeChore($choreId);
        if ($result['success']) {
            echo "✓ Chore completed successfully\n";
            echo "  Points earned: {$result['data']['points_earned']}\n";
            echo "  Total points: {$result['data']['total_points']}\n";
        } else {
            echo "✗ Failed to complete chore: {$result['error']}\n";
        }
    }
    echo "\n";

    // Get leaderboard
    echo "6. Getting leaderboard...\n";
    $leaderboard = $client->getLeaderboard();
    if ($leaderboard['success']) {
        echo "✓ Leaderboard:\n";
        foreach ($leaderboard['data']['leaderboard'] as $index => $user) {
            echo "  " . ($index + 1) . ". {$user['username']} - {$user['points']} points\n";
        }
    } else {
        echo "✗ Failed to get leaderboard\n";
    }
    echo "\n";

    echo "=== Example completed ===\n";
}
