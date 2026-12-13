<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Toneflix\LaravelPayPocket\Interfaces\WalletOperations;
use Toneflix\LaravelPayPocket\Traits\HandlesDeposit;
use Toneflix\LaravelPayPocket\Traits\HandlesPayment;
use Toneflix\LaravelPayPocket\Traits\HasWallet;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements WalletOperations
{
    /** @use HasFactory<UserFactory> */
    use HandlesDeposit, HandlesPayment, HasFactory, HasWallet, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
