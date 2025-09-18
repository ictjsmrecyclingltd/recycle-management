<?php
namespace App\Models;

use App\Observers\MetalCompositionObserver;
use App\Policies\MetalCompositionPolicy;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

#[UsePolicy(MetalCompositionPolicy::class)]
#[ObservedBy([MetalCompositionObserver::class])]
class MetalComposition extends Model
{
    use HasSlug, HasFactory, LogsActivity;

    protected $table = 'metal_compositions';

    protected $fillable = [
        'date',
        'slug',
        'uuid',
        'company_id',
        'e_waste_id',

        'created_by_id',
        "is_active",
    ];

    protected $hidden = [];

    protected $appends = [];

    protected $casts = [
        'date'       => "date",
        "is_active"  => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(function ($model) {
                $mainSlug     = Str::uuid();
                $randomString = Str::random(11);
                $createdAt    = $model->created_at ?? now();
                $createdAt    = $createdAt->format('HisdmY');
                return "{$createdAt}-{$randomString}-{$mainSlug}";
            })
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate()
            ->slugsShouldBeNoLongerThan(255);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'date',
                'slug',
                'uuid',
                'company_id',
                'e_waste_id',

                "is_active",
            ])
            ->useLogName('Metal Composition')
            ->setDescriptionForEvent(fn(string $eventName) => "The record has been {$eventName}.")
            ->logOnlyDirty()
            ->logExcept([
                'id',
                'created_by_id',
                'created_at',
            ])
            ->dontSubmitEmptyLogs();
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function eWaste(): BelongsTo
    {
        return $this->belongsTo(EWaste::class);
    }

    public function metalCompositions(): HasMany
    {
        return $this->hasMany(MetalCompositionItem::class);
    }

    public function updatedBy(): ?User
    {
        $latestActivity = $this->activities()->latest()->first();
        return $latestActivity ? $latestActivity->causer : null;
    }

}
