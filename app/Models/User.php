<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes; 

use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles; 
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use App\Services\ThirdPartyMailService;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'company_id', 'branch_id', 'is_active'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('user_management')
            ->setDescriptionForEvent(fn(string $eventName) => "User account has been {$eventName}");
    }

    protected static function booted()
    {
        static::deleting(function ($user) {
            if (!$user->isForceDeleting() && !str_contains($user->email, '.deleted.')) {
                $user->email = $user->email . '.deleted.' . time();
                $user->saveQuietly();
            }
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_id',
        'branch_id',
        'name',
        'email',
        'password',
        'is_active',
    ];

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
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function tasks()
    {
        return $this->belongsToMany(Task::class, 'task_user', 'user_id', 'task_id')
            ->withTimestamps();
    }

    /**
     * Send the password reset notification using the external mail service.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token): void
    {
        $relativeUrl = route('password.reset', [
            'token' => $token,
            'email' => $this->getEmailForPasswordReset(),
        ], false);

        $baseUrl = request()->hasHeader('host')
            ? request()->getSchemeAndHttpHost()
            : config('app.url', 'http://127.0.0.1:8000');

        $resetUrl = rtrim($baseUrl, '/') . $relativeUrl;

        $appName = config('app.name', 'Service Management System');
        $recipientName = $this->name ?: 'Valued User';
        $recipientEmail = $this->getEmailForPasswordReset();
        $expireMinutes = config('auth.passwords.users.expire', 60);

        $timeCode = date('h:i A');
        $subject = "Reset Password Notification - {$appName} [{$timeCode}]";

        $plainMessage = "Hello {$recipientName},\n\n"
            . "You are receiving this email because a password reset request was received for your account.\n\n"
            . "To reset your password, please click the link below or copy and paste it into your browser:\n"
            . "{$resetUrl}\n\n"
            . "This link will expire in {$expireMinutes} minutes.\n\n"
            . "If you did not request a password reset, no further action is required.\n\n"
            . "Regards,\n"
            . "{$appName}";

        $message = "Hello {$recipientName},<br /><br />\r\n"
            . "You are receiving this email because a password reset request was received for your account.<br /><br />\r\n"
            . "To reset your password, click the link below:<br /><br />\r\n"
            . "<a href=\"{$resetUrl}\" style=\"display:inline-block;padding:12px 24px;background-color:#2563eb;color:#ffffff;text-decoration:none;border-radius:5px;font-weight:bold;\">Reset Password</a><br /><br />\r\n"
            . "Or copy and paste this URL into your browser:<br />\r\n"
            . "<a href=\"{$resetUrl}\">{$resetUrl}</a><br /><br />\r\n"
            . "This link will expire in {$expireMinutes} minutes.<br /><br />\r\n"
            . "If you did not request a password reset, no further action is required.<br /><br />\r\n"
            . "Regards,<br />\r\n"
            . "{$appName}";

        if (session()->isStarted()) {
            session()->flash('reset_url', $resetUrl);
        }

        // Primary path: the configured Laravel mailer (SMTP etc.), sent as
        // multipart HTML + plain text so the body is never empty.
        try {
            \Illuminate\Support\Facades\Mail::send([], [], function ($mail) use ($recipientEmail, $recipientName, $subject, $message, $plainMessage) {
                $mail->to($recipientEmail, $recipientName)
                     ->subject($subject)
                     ->html($message)
                     ->text($plainMessage);
            });
            \Illuminate\Support\Facades\Log::info("Password reset email sent via mailer '" . config('mail.default') . "' to {$recipientEmail}");
            return;
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error("Password reset email failed via mailer '" . config('mail.default') . "' to {$recipientEmail}: " . $e->getMessage());
        }

        // Optional last resort (disabled by default, see config/mail.php).
        if (config('mail.external_fallback')) {
            $sent = app(ThirdPartyMailService::class)->send(
                $recipientName,
                $recipientEmail,
                $subject,
                $message,
                $plainMessage
            );

            if (! $sent) {
                \Illuminate\Support\Facades\Log::error("Password reset email could not be delivered to {$recipientEmail} (mailer and external fallback both failed)");
            }
        }
    }
}
