<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CurrentAccount extends Model {
    protected $fillable = ['name', 'curp_rfc', 'balance'];
}
