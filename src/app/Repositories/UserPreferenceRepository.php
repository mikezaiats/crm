<?php

namespace App\Repositories;

use App\Models\UserPreference;
use App\Repositories\Interfaces\UserPreferenceRepositoryInterface;
use App\Models\User;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

class UserPreferenceRepository extends BaseRepository implements UserPreferenceRepositoryInterface
{
    public $modelClass = UserPreference::class;

    public function getPreferencesByUser(int|User|Authenticatable $user): array
    {
        if (is_integer($user)) {
            $user = User::find($user);
        }

        if ($user->relationLoaded('preferences')) {
            return $user->userPreferences?->preferences;
        }

        $userPreferences = $this->query()
            ->where('user_id', $user->id)
            ->first();

        if (!$userPreferences) {
            return [];
        }

        return $userPreferences->preferences;
    }

    public function updateOrCreateByUser(int|User|Authenticatable $user, array $data): Model
    {
        if (is_integer($user)) {
            $user = User::find($user);
        }

        // Retrieve existing user preferences or create a new instance
        $userPreference = UserPreference::firstOrNew(['user_id' => $user->id]);

        // Get existing preferences or set to empty array if not exists
        $existingPreferences = $userPreference->preferences['global'] ?? [];

        // Loop through each key in new global preferences
        foreach ($data as $key => $value) {
            // Update the existing preferences with new values
            $existingPreferences[$key] = $value;
        }

        // Assign the updated global preferences back to the user preferences
        $userPreference->preferences = ['global' => $existingPreferences];

        // Save the updated preferences
        $userPreference->save();

        return $userPreference;
    }
}
