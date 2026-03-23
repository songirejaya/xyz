<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['image', 'category'];

    // ✅ ADD THIS
   public function getImageAttribute($value)
{
    return asset('storage/' . $value);
}
}