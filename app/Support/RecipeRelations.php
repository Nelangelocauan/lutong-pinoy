<?php
namespace App\Support;
use App\Models\Ingredient;
use App\Models\Recipe;
class RecipeRelations {
 public static function sync(Recipe $recipe,array $categoryIds,string $lines):void {
  $recipe->categories()->sync($categoryIds);$pivot=[];
  foreach(preg_split('/\R/u',$lines,-1,PREG_SPLIT_NO_EMPTY) as $i=>$line){if(!trim($line))continue;[$name,$amount]=IngredientLine::parse($line);$ingredient=Ingredient::firstOrCreate(['name'=>$name]);$pivot[$ingredient->id]=['amount'=>$amount,'position'=>$i];}
  $recipe->ingredientItems()->sync($pivot);
 }
}
