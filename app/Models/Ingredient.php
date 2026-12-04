<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Ingredient extends Model { public $timestamps=false; protected $fillable=['name']; public function recipes(){return $this->belongsToMany(Recipe::class)->withPivot('amount','position');} }
