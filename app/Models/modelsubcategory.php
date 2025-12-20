<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class modelsubcategory extends Model
{
     use HasFactory,Notifiable;
    protected $fillable=[
        "category_id",
        "subcategory_name"
    ];
    protected $table="product_subcategory";
}
