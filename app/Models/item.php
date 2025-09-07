<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    public function mark()
        {
            $this->done = $this->done ? false:true;
            $this->save();
        }
   protected $fillable = ['title', 'deadline', 'priority'];
 
}
