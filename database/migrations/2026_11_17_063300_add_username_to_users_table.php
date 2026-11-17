<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    private const MAX_USERNAME_LENGTH = 255;

    private const STAFF_ROLES = ['manajer', 'kasir'];

    public function up(): void
    {
        $hasUsernameColumn = Schema::hasColumn('users', 'username');

        if ($hasUsernameColumn) {
            $this->assertExistingUsernamesAreUnique();
        }

        $staffUsers = DB::table('users')
            ->whereIn('role', self::STAFF_ROLES)
            ->when($hasUsernameColumn, function ($query): void {
                $query->where(function ($query): void {
                    $query->whereNull('username')
                        ->orWhere('username', '');
                });
            })
            ->orderBy('id')
            ->get(['id', 'email']);

        $maximumSuffix = max(2, DB::table('users')->count() + 1);
        $maximumBaseLength = self::MAX_USERNAME_LENGTH - strlen('-'.$maximumSuffix);
        $backfill = [];

        foreach ($staffUsers as $staffUser) {
            $baseUsername = $this->usernameBase($staffUser->email, $staffUser->id);

            if (strlen($baseUsername) > $maximumBaseLength) {
                throw new RuntimeException(
                    "Cannot generate a username within the reserved length for staff account ID: {$staffUser->id}."
                );
            }

            $backfill[] = [
                'id' => $staffUser->id,
                'base' => $baseUsername,
            ];
        }

        if (!$hasUsernameColumn) {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('username')->nullable();
            });
        }

        $usedUsernames = $this->existingUsernameKeys();

        foreach ($backfill as $staffUser) {
            $currentUsername = DB::table('users')
                ->where('id', $staffUser['id'])
                ->value('username');

            if ($currentUsername !== null && $currentUsername !== '') {
                continue;
            }

            $username = $staffUser['base'];
            $suffix = 2;

            while (
                isset($usedUsernames[strtolower($username)]) ||
                $this->usernameExistsInDatabase($username)
            ) {
                $username = $staffUser['base'].'-'.$suffix;
                $suffix++;

                if (strlen($username) > self::MAX_USERNAME_LENGTH) {
                    throw new RuntimeException(
                        "Cannot generate a unique username within 255 characters for staff user ID {$staffUser['id']}."
                    );
                }
            }

            $updated = DB::table('users')
                ->where('id', $staffUser['id'])
                ->whereIn('role', self::STAFF_ROLES)
                ->where(function ($query): void {
                    $query->whereNull('username')
                        ->orWhere('username', '');
                })
                ->update(['username' => $username]);

            if ($updated === 1) {
                $usedUsernames[strtolower($username)] = $staffUser['id'];
            }
        }

        if (!Schema::hasIndex('users', ['username'], 'unique')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->unique('username');
            });
        }
    }

    public function down(): void
    {
        // Ownership cannot be distinguished safely without persisted migration metadata.
    }

    private function usernameBase(string $email, int|string $userId): string
    {
        $atPosition = strpos($email, '@');

        if ($atPosition === false || $atPosition === 0) {
            throw new RuntimeException(
                "Cannot generate a username from the email for staff user ID {$userId}."
            );
        }

        $asciiLocalPart = Str::ascii(substr($email, 0, $atPosition));
        $normalized = strtolower($asciiLocalPart);
        $username = preg_replace('/[^a-z0-9]+/', '-', $normalized);
        $username = trim($username ?? '', '-');

        if ($username === '') {
            throw new RuntimeException(
                "Cannot generate a valid username from the email for staff user ID {$userId}."
            );
        }

        return $username;
    }

    private function existingUsernameKeys(): array
    {
        $usernames = DB::table('users')
            ->whereNotNull('username')
            ->get(['id', 'username']);

        $keys = [];

        foreach ($usernames as $user) {
            if ($user->username !== '') {
                $keys[strtolower((string) $user->username)] = $user->id;
            }
        }

        return $keys;
    }

    private function assertExistingUsernamesAreUnique(): void
    {
        $usernames = DB::table('users')
            ->whereNotNull('username')
            ->orderBy('id')
            ->get(['id', 'username']);

        $seen = [];

        foreach ($usernames as $user) {
            $username = (string) $user->username;

            if (Str::length($username) > self::MAX_USERNAME_LENGTH) {
                throw new RuntimeException(
                    "Existing username for user ID {$user->id} exceeds 255 characters."
                );
            }

            $key = strtolower($username);
            $previousId = $seen[$key] ?? null;

            if ($previousId === null) {
                $previousId = DB::table('users')
                    ->where('id', '<', $user->id)
                    ->where('username', $username)
                    ->orderBy('id')
                    ->value('id');
            }

            if ($previousId !== null) {
                throw new RuntimeException(
                    "Existing usernames for user IDs {$previousId} and {$user->id} collide."
                );
            }

            $seen[$key] = $user->id;
        }
    }

    private function usernameExistsInDatabase(string $username): bool
    {
        return DB::table('users')
            ->where('username', $username)
            ->exists();
    }
};
