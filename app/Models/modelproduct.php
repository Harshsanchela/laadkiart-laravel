<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class modelproduct extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        "category_id",
        "subcategory_id",
        "product_name",
        "price",
        "quantity",
        "description",
        "image"
    ];

    protected $table = "product";
}
