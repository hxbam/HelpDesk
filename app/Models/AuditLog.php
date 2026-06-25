<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AuditLog extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'action', 'model', 'old_value', 'new_value', 'ip_address', 'user_agent'
    ];

    protected $casts = [
        'old_value' => 'array',
        'new_value' => 'array',
    ];

    // Relation avec l'utilisateur
    public function user() {
        return $this->belongsTo(User::class);
    }
}