<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ticket extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'tech_id', 'title', 'description', 'status', 'priority'];

    public function user() { return $this->belongsTo(User::class); }
    public function tech() { return $this->belongsTo(User::class, 'tech_id'); }
 public function history() {
    return $this->hasMany(TicketHistory::class)->onDelete('cascade');
}
}