<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Cheque extends Model {
    protected $fillable = ['type','number','account','concept','issue_date','payment_date','status','amount'];
    protected $casts = ['issue_date' => 'date', 'payment_date' => 'date'];
}
