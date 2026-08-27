<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'city_id',
        'category_id',
        'description',
        'price',
        'user_id',
        'size',
        'gender',
        'offer_type',
        'condition',
        'status'
    ];

    public function category(): BelongsTo{
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function city(): BelongsTo{
        return $this->belongsTo(City::class, 'city_id');
    }

    public function user(): BelongsTo{
        return $this->belongsTo(User::class, 'user_id');
    }

    // В этих связях можно не указывать поле fk
    /////////////////////////////////////////////////

    public function photos(): HasMany{
        return $this->hasMany(ListingPhoto::class);
    }

    public function favoritedBy(): BelongsToMany{
        return $this->belongsToMany(User::class,'favorites');
    }
}
