<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    protected $fillable = ['user_id', 'category_id', 'name', 'type', 'description', 'location', 'event_date', 'image', 'status', 'contact_phone'];
    protected function casts(): array
    {
        return ['event_date' => 'date'];
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class);
    }
}
