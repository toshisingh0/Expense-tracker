<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;


class Lead extends Model
{
    protected $fillable = ['name','email','phone','status','source','notes'];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
