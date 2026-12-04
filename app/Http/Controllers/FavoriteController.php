<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Recipe;
class FavoriteController extends Controller {
 public function index(Request $request){return view('recipes.index',['recipes'=>$request->user()->favorites()->with('categories')->orderBy('recipes.id')->paginate(12),'categories'=>collect(),'heading'=>'Your saved recipes']);}
 public function store(Request $request,Recipe $recipe){$request->user()->favorites()->syncWithoutDetaching([$recipe->id]);return back()->with('success','Recipe saved.');}
 public function destroy(Request $request,Recipe $recipe){$request->user()->favorites()->detach($recipe->id);return back()->with('success','Recipe removed from favorites.');}
}
