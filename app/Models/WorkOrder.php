<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkOrder extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'client_id',
        'equipment_id',
        'branch_id',
        'priority',
        'status',
        'area',
        'job',
        'general_description',
        'diagnostic',
        'warranty',
        'password',
        'accessories',
        'promised_date',
        'budget',
        'advance',
        'task_template',
        'responsible',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
