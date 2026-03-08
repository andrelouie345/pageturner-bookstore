<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\EmailVerificationNotification;
use App\Notifications\PasswordResetNotification;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'two_factor_enabled',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_enabled' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    // ===== RELATIONSHIPS =====

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function loginLogs()
    {
        return $this->hasMany(LoginLog::class);
    }

    public function twoFactorSecret()
    {
        return $this->hasOne(TwoFactorSecret::class);
    }

    // ===== EMAIL VERIFICATION =====

    /**
     * Check if user has verified their email
     */
    public function hasVerifiedEmail(): bool
    {
        return $this->email_verified_at !== null;
    }

    /**
     * Mark email as verified
     */
    public function markEmailAsVerified(): bool
    {
        return $this->forceFill([
            'email_verified_at' => $this->freshTimestamp(),
        ])->save();
    }

    /**
     * Send email verification notification
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new EmailVerificationNotification());
    }

    // ===== PASSWORD RESET =====

    /**
     * Send password reset notification
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new PasswordResetNotification($token));
    }

    // ===== TWO-FACTOR AUTHENTICATION =====

    /**
     * Enable 2FA for this user
     */
    public function enableTwoFactor(): void
    {
        $this->update(['two_factor_enabled' => true]);
    }

    /**
     * Disable 2FA for this user
     */
    public function disableTwoFactor(): void
    {
        $this->update(['two_factor_enabled' => false]);
        $this->twoFactorSecret()->delete();
    }

    /**
     * Check if 2FA is enabled
     */
    public function isTwoFactorEnabled(): bool
    {
        return $this->two_factor_enabled && $this->twoFactorSecret()->exists();
    }

    // ===== ROLE-BASED CHECKS =====

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is a customer
     */
    public function isCustomer(): bool
    {
        return $this->role === 'customer' || $this->role === null;
    }

    // ===== LOGIN TRACKING =====

    /**
     * Log a login attempt
     */
    public function logLogin(string $ipAddress, string $userAgent, string $status = 'success'): void
    {
        LoginLog::create([
            'user_id' => $this->id,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'login_at' => now(),
            'status' => $status,
        ]);

        $this->update(['last_login_at' => now()]);
    }

    /**
     * Get recent login logs
     */
    public function getRecentLogins($limit = 10)
    {
        return $this->loginLogs()->latest()->limit($limit)->get();
    }
}
