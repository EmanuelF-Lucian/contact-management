<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contact extends Model
{
    /** @use HasFactory<\Database\Factories\ContactFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',

    ];

    public function scopeSearch(Builder $query, ?string $search): Builder
    {

        if ($search) {
            $search = strtolower($search);
            $searchTerm = "%{$search}%";
            $query->where(function (Builder $query) use ($searchTerm) {
                $query->whereRaw('LOWER(first_name) LIKE ?', [$searchTerm])
                    ->orWhereRaw('LOWER(last_name) LIKE ?', [$searchTerm])
                    ->orWhereRaw('LOWER(email) LIKE ?', [$searchTerm])
                    ->orWhereRaw('LOWER(phone) LIKE ?', [$searchTerm])
                    ->orWhereRaw('LOWER(address) LIKE ?', [$searchTerm])
                    ->orWhereRaw('LOWER(company) LIKE ?', [$searchTerm]);
            });
        }

        return $query;
    }

    public function scopeCategory($query, $categoryId)
    {
        return $query->when(
            $categoryId,
            fn ($q) => $q->where('category_id', $categoryId)
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
