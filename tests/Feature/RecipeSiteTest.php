<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\{User,Recipe,Category,Ingredient};
class RecipeSiteTest extends TestCase {
 use RefreshDatabase;
 private function data():array{return ['title'=>'Test Adobo','description'=>'A home-cooked dish','category_ids'=>Category::take(2)->pluck('id')->all(),'ingredient_lines'=>"garlic | 4 cloves\nsoy sauce | 2 tbsp",'instructions'=>"Mix ingredients.\nCook thoroughly.",'minutes'=>30,'servings'=>4];}
 public function test_catalog_seed_and_relations():void {$this->seed();$this->assertDatabaseCount('recipes',116);$this->assertDatabaseCount('category_recipe',232);$this->assertGreaterThan(1,Ingredient::where('name','garlic')->firstOrFail()->recipes()->count());$this->get('/')->assertOk();$this->get('/recipes?ingredient=garlic')->assertOk()->assertSee('Chicken Adobo');$this->get(route('recipes.show',Recipe::first()))->assertOk();}
 public function test_ajax_recipe_filter_returns_only_results():void {
  $this->seed();
  $this->get('/recipes?q=Leche%20Flan',['X-Requested-With'=>'XMLHttpRequest','Accept'=>'application/json, text/html'])->assertOk()->assertSee('Leche Flan')->assertDontSee('Chicken Adobo')->assertDontSee('site-header')->assertSee('1 recipe found');
  $this->get('/recipes',['X-Requested-With'=>'XMLHttpRequest'])->assertOk()->assertSee('116 recipes found')->assertSee('Page 1 of 10');
  $this->get('/recipes?q=Leche%20Flan')->assertOk()->assertSee('recipe-filter');
 }
 public function test_guest_cannot_create_or_favorite():void {$this->seed();$this->get('/recipes/create')->assertRedirect('/login');$this->post('/recipes',$this->data())->assertRedirect('/login');$this->post(route('favorites.store',Recipe::first()))->assertRedirect('/login');}
 public function test_registration_and_login():void {$this->post('/register',['name'=>'Test Cook','email'=>'cook@example.test','password'=>'password123','password_confirmation'=>'password123','is_admin'=>1])->assertRedirect('/');$user=User::where('email','cook@example.test')->firstOrFail();$this->assertFalse((bool)$user->is_admin);$this->assertTrue(\Illuminate\Support\Facades\Hash::check('password123',$user->password));$this->post('/logout')->assertRedirect('/');$this->assertGuest();$this->post('/login',['email'=>$user->email,'password'=>'password123'])->assertRedirect('/');$this->assertAuthenticatedAs($user);}
 public function test_validation_rejects_empty_form():void {$user=User::factory()->create();$this->actingAs($user)->from('/recipes/create')->post('/recipes',[])->assertRedirect('/recipes/create')->assertSessionHasErrors(['title','category_ids','ingredient_lines','minutes']);}
 public function test_owner_crud_and_shared_ingredients():void {$u=User::factory()->create();$data=$this->data();$this->actingAs($u)->post('/recipes',$data+['user_id'=>999])->assertRedirect();$r=Recipe::where('title','Test Adobo')->firstOrFail();$this->assertEquals($u->id,$r->user_id);$this->assertCount(2,$r->categories);$this->assertCount(2,$r->ingredientItems);$this->actingAs($u)->put(route('recipes.update',$r),array_replace($data,['title'=>'Edited Adobo','ingredient_lines'=>'garlic | 2 cloves']))->assertRedirect();$this->assertEquals('Edited Adobo',$r->fresh()->title);$this->assertCount(1,$r->fresh()->ingredientItems);$this->actingAs($u)->get('/my-recipes')->assertOk()->assertSee('Edited Adobo');$this->actingAs($u)->delete(route('recipes.destroy',$r))->assertRedirect('/recipes');$this->assertDatabaseMissing('recipes',['id'=>$r->id]);$this->assertDatabaseMissing('ingredient_recipe',['recipe_id'=>$r->id]);}
 public function test_non_owner_denied_and_admin_allowed():void {$this->seed();$r=Recipe::first();$user=User::where('email','cook@lutongpinoy.test')->first();$admin=User::where('email','admin@lutongpinoy.test')->first();$this->actingAs($user)->get(route('recipes.edit',$r))->assertForbidden();$this->put(route('recipes.update',$r),$this->data())->assertForbidden();$this->delete(route('recipes.destroy',$r))->assertForbidden();$this->get('/admin')->assertForbidden();$this->actingAs($admin)->get('/admin')->assertOk();$this->get(route('recipes.edit',$r))->assertOk();}
 public function test_favorites_are_many_to_many_and_unique():void {$this->seed();$a=User::factory()->create();$b=User::factory()->create();$r=Recipe::first();$other=Recipe::skip(1)->first();$this->actingAs($a)->post(route('favorites.store',$r));$this->post(route('favorites.store',$r));$this->post(route('favorites.store',$other));$this->actingAs($b)->post(route('favorites.store',$r));$this->assertDatabaseCount('favorites',3);$this->assertCount(2,$r->favoritedBy);$this->get('/favorites')->assertOk()->assertSee($r->title);$this->delete(route('favorites.destroy',$r));$this->assertDatabaseHas('favorites',['user_id'=>$a->id,'recipe_id'=>$r->id]);$this->assertDatabaseMissing('favorites',['user_id'=>$b->id,'recipe_id'=>$r->id]);}
 public function test_research_sources_and_repeat_seed():void {
  $this->seed();
  $recipe=Recipe::where('title','Igado')->firstOrFail();
  $this->get(route('recipes.show',$recipe))->assertOk()->assertSee('Recipe reference')->assertSee('https://www.kawalingpinoy.com/igado/');
  $this->seed();
  $this->assertDatabaseCount('recipes',116);
  $this->assertDatabaseCount('category_recipe',232);
 }
}
