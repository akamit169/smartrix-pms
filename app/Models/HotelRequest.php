<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HotelRequest extends Model
{
    protected $fillable = [
        'name',
        'email',
        'mobile',
        'address',
        'rooms',
        'website',
    ];
}