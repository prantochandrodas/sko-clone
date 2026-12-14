<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    public const array STATUSES = ['new', 'read', 'archived'];

    protected $fillable = ['name', 'phone', 'email', 'subject_id', 'subject_bn', 'subject_en', 'message'];
}
