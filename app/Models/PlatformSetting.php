<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatformSetting extends Model
{
    protected $fillable = [
        'platform_name',
        'default_role',
        'enable_public_registration',
        'require_course_review',
        'sender_name',
        'sender_address',
        'payment_gateway',
        'currency',
        'webhook_secret',
        'primary_color',
        'logo_path',
        'cert_template_path',
        'cert_signature_path',
        'cert_accent_color',
    ];

    protected $casts = [
        'enable_public_registration' => 'boolean',
        'require_course_review'      => 'boolean',
    ];
}
