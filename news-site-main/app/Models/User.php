<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Booking; // Подключаем модель бронирования

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Поля, которые можно заполнять массово.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'login',
        'password',
        'role_id',
    ];

    /**
     * Поля, которые скрыты при сериализации.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Связь: Пользователь принадлежит одной роли.
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Связь: У пользователя может быть много статей.
     */
    public function texts()
    {
        return $this->hasMany(Text::class);
    }

    /**
     * Связь: У пользователя может быть много броней.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}