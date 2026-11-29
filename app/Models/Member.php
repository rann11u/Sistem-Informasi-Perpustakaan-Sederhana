<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Member extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'user_id',
        'member_code',
        'name',
        'email',
        'password',
        'phone',
        'address',
        'photo',
        'joined_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'joined_at' => 'date',
            'password' => 'hashed',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Memungkinkan pemanggilan $member->member agar kompatibel jika kode memanggil auth()->user()->member
     */
    public function getMemberAttribute()
    {
        return $this;
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }
}
