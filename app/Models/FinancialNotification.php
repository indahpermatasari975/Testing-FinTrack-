<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancialNotification extends Model
{
    protected $table = 'notifications';

    protected $fillable = ['user_id', 'title', 'message', 'is_read', 'fingerprint'];

    protected $casts = ['is_read' => 'boolean'];
}
