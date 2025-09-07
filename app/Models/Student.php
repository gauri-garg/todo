<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
  public function items()
{
    return $this->hasMany(Item::class, 'owner_id');
}

protected $fillable = ['name','email', 'password'];

}

