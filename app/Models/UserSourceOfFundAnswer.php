<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserSourceOfFundAnswer extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sourceOfFundQuestion()
    {
        return $this->belongsTo(SourceOfFundQuestion::class);
    }

    public function getTranslatedSourceOfFundQuestion()
    {
        return SourceOfFundQuestion::getTranslatedContent($this->sourceOfFundQuestion()->get(), session('locale'));
    }

    public function getTranslatedSourceOfFundAnswer()
    {
        return SourceOfFundAnswer::getTranslatedContent($this->sourceOfFundAnswer()->get(), session('locale'));
    }

    public function sourceOfFundAnswer()
    {
        return $this->belongsTo(SourceOfFundAnswer::class);
    }
}
