<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormSubmission extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'form_type',
        'recipient_email',
        'name',
        'email',
        'phone',
        'subject',
        'enrollment_number',
        'batch',
        'year_of_leaving',
        'designation',
        'address',
        'message',
        'payload',
        'mail_status',
        'mail_error',
        'ip_address',
        'emailed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'year_of_leaving' => 'integer',
            'emailed_at' => 'datetime',
        ];
    }
}
