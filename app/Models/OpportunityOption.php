<?php

namespace App\Models;

use App\Models\Scopes\OpportunityOptionScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

class OpportunityOption extends TranslationModel
{
    use SoftDeletes;
    use OpportunityOptionScopes;
    use TimezoneAware;
    use ActivityLog;

    public const DO_NOT_CONTACT = 'do-not-contact';

    public static $statuses = [
        '0' => 'Inactive',
        '1' => 'Active',
    ];

    protected $guarded = ['id'];

    protected $translatable = ['display_name'];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($option) {
            $option->appOpportunityOptions()->delete();
        });
    }

    public static function getOpportunityOptions()
    {
        return self::getTranslatedContent(self::query()->where('active', '1')->with(['translations'])->get(), session('locale'))->pluck('display_name', 'id');
    }

    /**
     * Get active opportunity options with their comment_required flag.
     *
     * @return Collection
     */
    public static function getOpportunityOptionsWithCommentRequired(): Collection
    {
        $options = self::query()
            ->where('active', '1')
            ->with(['translations'])
            ->get();

        $translated = self::getTranslatedContent($options, session('locale'));

        return $translated->mapWithKeys(function ($option) {
            return [
                $option->id => [
                    'display_name' => $option->display_name,
                    'comment_required' => (bool) $option->comment_required,
                ],
            ];
        });
    }

    public function appOpportunityOptions()
    {
        return $this->hasMany(AppOpportunityOption::class);
    }
}
