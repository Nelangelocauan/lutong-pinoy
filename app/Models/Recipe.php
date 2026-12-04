<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Recipe extends Model {
 protected $fillable=['title','description','category','ingredients','instructions','minutes','servings','image_path'];
 public function user(){return $this->belongsTo(User::class);}
 public function categories(){return $this->belongsToMany(Category::class);}
 public function ingredientItems(){return $this->belongsToMany(Ingredient::class)->withPivot('amount','position')->orderByPivot('position');}
 public function favoritedBy(){return $this->belongsToMany(User::class,'favorites');}
 public function getImagePathAttribute($value){if(is_string($value)&&preg_match('~^images/recipes/[a-z0-9-]+\.svg$~D',$value)){ $photo=substr($value,0,-4).'.webp';if(is_file(public_path($photo)))return $photo;}return $value;}
 public function getPhotoUrlAttribute(){return asset($this->image_path?:'images/recipe-placeholder.svg');}
}
