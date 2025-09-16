<?php
namespace App\Models;

use App\Helpers\MediaHelper;
use App\Observers\CompanyObserver;
use App\Policies\CompanyPolicy;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

#[UsePolicy(CompanyPolicy::class)]
#[ObservedBy([CompanyObserver::class])]
class Company extends Model implements HasMedia
{
    use HasSlug, HasFactory, LogsActivity, InteractsWithMedia;

    protected $table = 'companies';

    protected $fillable = [
        'name',
        'slug',
        'unique_id',
        'address',
        'email',
        "url",
        'mobile',

        'contact_person_name',
        'contact_person_designation',
        'contact_person_email',
        'contact_person_mobile',

        'created_by_id',
        "is_active",
    ];

    protected $hidden = [];

    protected $appends = ['media_collection_name'];

    protected $casts = [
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
                'name',
                'slug',
                'unique_id',
                'address',
                'email',
                "url",
                'mobile',

                'contact_person_name',
                'contact_person_designation',
                'contact_person_email',
                'contact_person_mobile',
                "is_active",
            ])
            ->useLogName('Company')
            ->setDescriptionForEvent(fn(string $eventName) => "The record has been {$eventName}.")
            ->logOnlyDirty()
            ->logExcept([
                'id',
                'created_by_id',
                'created_at',
            ])
            ->dontSubmitEmptyLogs();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('Company');
    }

    public function registerMediaConversions($spatieMedia = null): void
    {
        $this->addMediaConversion('webp')
            ->format('webp')
            ->quality(80)
            ->performOnCollections('Company')
            ->queued();
    }

    public function getMediaCollectionNameAttribute(): string
    {
        return 'Company';
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function eWastes(): HasMany
    {
        return $this->hasMany(EWaste::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot('is_contact_person');
    }

    public function updatedBy(): ?User
    {
        $latestActivity = $this->activities()->latest()->first();
        return $latestActivity ? $latestActivity->causer : null;
    }

    public function thumbnailImage(): ?Media
    {
        $collectionName  = $this->media_collection_name;
        $customParameter = ['role' => MediaHelper::MEDIA_ROLE_THUMBNAIL_IMAGE];

        if ($this->hasMedia($collectionName)) {
            $imageMedia = $this->getMedia($collectionName, $customParameter)
                ->filter(fn($mediaItem) => stripos($mediaItem->mime_type, 'image/') === 0)
                ->first();

            return $imageMedia ?: null;
        }

        return null;
    }

    public function images(): ?MediaCollection
    {
        $images         = null;
        $collectionName = $this->media_collection_name;

        if ($this->hasMedia($collectionName)) {
            $imageMedia = $this->getMedia($collectionName)->filter(function ($mediaItem) {
                return stripos($mediaItem->mime_type, 'image/') === 0;
            });

            if ($imageMedia->isNotEmpty()) {
                $images = $imageMedia;
            }
        }

        return $images;
    }
}
