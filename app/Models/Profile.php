<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    // protected $fillable = [
    //     'user_id',
    //     'phone_number',
    //     'address',
    //     'birthdate',
    //     'bio',
    // ];

    // or can use garded instead of fillable
    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
