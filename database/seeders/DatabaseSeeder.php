<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\{Recipe,User,Category};
use App\Support\RecipeRelations;
class DatabaseSeeder extends Seeder {
 public function run():void {
  $admin=User::firstOrCreate(['email'=>'admin@lutongpinoy.test'],['name'=>'Lutong Pinoy Kitchen','password'=>Hash::make('DemoAdmin2026!')]);$admin->forceFill(['is_admin'=>true])->save();
  $user=User::firstOrCreate(['email'=>'cook@lutongpinoy.test'],['name'=>'Demo Cook','password'=>Hash::make('DemoCook2026!')]);
  foreach(json_decode(file_get_contents(__DIR__.'/recipes.json'),true,512,JSON_THROW_ON_ERROR) as $data){DB::transaction(function()use($data,$admin){$existing=Recipe::where('user_id',$admin->id)->where('title',$data['title'])->first();if($existing)return;$recipe=Recipe::whereNull('user_id')->where('title',$data['title'])->first()??new Recipe;if(!$recipe->exists)$recipe->fill($data);$recipe->user()->associate($admin);$recipe->save();$ids=Category::whereIn('name',[$recipe->category,$recipe->category==='Desserts'?'Merienda':'Main Dish'])->pluck('id')->all();if(!$recipe->categories()->exists())RecipeRelations::sync($recipe,$ids,$recipe->ingredients);});}
 }
}
