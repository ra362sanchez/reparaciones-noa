<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CashRegister extends Model {
    protected $fillable = ['user_id', 'branch_id', 'status', 'opened_at', 'closed_at', 'opening_amount', 'closing_amount', 'notes'];
    protected $casts = ['opened_at' => 'datetime', 'closed_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function branch() { return $this->belongsTo(Branch::class); }

    public static function currentOpen() { return static::where('status', 'abierta')->latest()->first(); }
}
