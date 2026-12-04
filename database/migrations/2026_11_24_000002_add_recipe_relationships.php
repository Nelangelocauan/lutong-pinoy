<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('users', fn(Blueprint $t)=>$t->boolean('is_admin')->default(false));
  Schema::create('categories',function(Blueprint $t){$t->id();$t->string('name')->unique();});
  Schema::create('ingredients',function(Blueprint $t){$t->id();$t->string('name')->unique();});
  Schema::create('category_recipe',function(Blueprint $t){$t->foreignId('category_id')->constrained()->cascadeOnDelete();$t->foreignId('recipe_id')->constrained()->cascadeOnDelete();$t->primary(['category_id','recipe_id']);$t->index('recipe_id');});
  Schema::create('ingredient_recipe',function(Blueprint $t){$t->foreignId('ingredient_id')->constrained()->cascadeOnDelete();$t->foreignId('recipe_id')->constrained()->cascadeOnDelete();$t->string('amount',100)->nullable();$t->unsignedInteger('position')->default(0);$t->primary(['ingredient_id','recipe_id']);$t->index('recipe_id');});
  Schema::create('favorites',function(Blueprint $t){$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->foreignId('recipe_id')->constrained()->cascadeOnDelete();$t->primary(['user_id','recipe_id']);$t->index('recipe_id');});
  foreach (['Chicken','Pork','Beef','Seafood','Vegetables','Desserts','Main Dish','Merienda'] as $name) DB::table('categories')->insert(['name'=>$name]);
  foreach(DB::table('recipes')->get() as $row){
   $ids=[]; foreach(array_unique([$row->category, $row->category==='Desserts'?'Merienda':'Main Dish']) as $name){$id=DB::table('categories')->where('name',$name)->value('id') ?? DB::table('categories')->insertGetId(['name'=>$name]); $ids[]=$id; DB::table('category_recipe')->insertOrIgnore(['category_id'=>$id,'recipe_id'=>$row->id]);}
   foreach(explode("\n",$row->ingredients) as $i=>$line){$line=trim($line);if(!$line)continue;[$name,$amount]=\App\Support\IngredientLine::parse($line);$id=DB::table('ingredients')->where('name',$name)->value('id') ?? DB::table('ingredients')->insertGetId(['name'=>$name]); DB::table('ingredient_recipe')->insertOrIgnore(['ingredient_id'=>$id,'recipe_id'=>$row->id,'amount'=>$amount,'position'=>$i]);}
  }
 }
 public function down(): void {foreach(['favorites','ingredient_recipe','category_recipe','ingredients','categories'] as $name)Schema::dropIfExists($name);Schema::table('users',fn(Blueprint $t)=>$t->dropColumn('is_admin'));}
};
