<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CashMovement extends Model {
    protected $fillable = ['user_id','date','description','type','amount','cumulative_amount'];
    protected $casts = ['date' => 'datetime'];
    public function user() { return $this->belongsTo(User::class); }
}
