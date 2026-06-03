<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role_id',
        'status',
        'otp_code',
        'google_id',
        'email_verified_at',
        'fcm_token',
        'phone',
        'address',
        'avatar',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class);
    }

    public function tutorProfile()
    {
        return $this->hasOne(TutorProfile::class, 'user_id', 'id');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'tutor_id');
    }

    // Fungsi pintar (Helper) untuk mengecek apakah user ini adalah tutor
    public function isTutor()
    {
        // Mengecek apakah user punya profil DAN statusnya sudah disetujui (opsional)
        return $this->tutorProfile()->exists();
    }

    public function hasAppliedTutor()
    {
        return $this->tutorProfile()->exists();
    }

    // Cek apakah dia TUTOR RESMI (sudah di-approve admin)
    public function isApprovedTutor()
    {
        return $this->tutorProfile()->where('status', 'approved')->exists();
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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

    protected $appends = ['avatar_url'];

    public function getAvatarUrlAttribute()
    {
        $avatar = $this->avatar ?? $this->tutorProfile?->avatar;

        if ($avatar) {
            return asset('storage/'.$avatar);
        }

        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=8B5CF6&color=fff';
    }
}
