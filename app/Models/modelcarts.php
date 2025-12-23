<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class modelcarts extends Model
{
     use HasFactory,Notifiable;
    protected $table = 'carts';
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'status'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
   

}
