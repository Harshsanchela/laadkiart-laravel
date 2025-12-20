<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class modelcategory extends Model
{
     use HasFactory,Notifiable;
    protected $fillable=[
        "category_name"
    ];
    protected $table="product_category";
}
