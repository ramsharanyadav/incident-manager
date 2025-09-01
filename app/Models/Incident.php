<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Incident extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'incident_id',
        'type',
        'reporter_name',
        'incident_details',
        'reported_at',
        'priority',
        'status',
    ];

    protected $dates = ['reported_at'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'reported_at' => 'datetime'
        ];
    }

    // Allow route model binding by incident_id (string) instead of numeric id
    public function getRouteKeyName(): string
    {
        return 'incident_id';
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function (Incident $incident) {
            $incident->incident_id = self::generateIncidentId();
            $incident->reported_at = Carbon::now();
            $incident->status = 'Open';
        });
    }

    public static function generateIncidentId()
    {
        do {
            $randomNumber = rand(10000, 99999);
            $year = Carbon::now()->year;
            $id = "RMG{$randomNumber}{$year}";
        } while (self::where('incident_id', $id)->exists());

        return $id;
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
