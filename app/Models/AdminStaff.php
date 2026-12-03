<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminStaff extends Model
{
    protected $table = 'admin_staffs';

    protected $fillable = ['user_id', 'full_name', 'position', 'sub_role', 'removed_at', 'removed_by'
    ];

    protected function casts(): array
    {
        return [
            'removed_at' => 'datetime',
        ];
    }

    public function user() { return $this->belongsTo(User::class); }
}
