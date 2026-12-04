<?php
namespace App\Http\Controllers;
use App\Models\{Recipe,Category,User};
use App\Http\Requests\RecipeRequest;
use App\Support\RecipeRelations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
class RecipeController extends Controller {
 public function home(){return view('home',['recipes'=>Recipe::with('categories')->orderBy('id')->limit(6)->get(),'categories'=>Category::orderBy('id')->get(),'count'=>Recipe::count()]);}
 public function index(Request $request)
 {
  $filters=$request->validate(['q'=>'nullable|string|max:100','category'=>'nullable|integer|exists:categories,id','ingredient'=>'nullable|string|max:100','page'=>'nullable|integer|min:1']);
  $recipes=Recipe::with(['categories','user'])
   ->when($filters['q']??null,fn($q,$v)=>$q->where('title','like','%'.$v.'%'))
   ->when($filters['category']??null,fn($q,$v)=>$q->whereHas('categories',fn($c)=>$c->where('categories.id',$v)))
   ->when($filters['ingredient']??null,fn($q,$v)=>$q->whereHas('ingredientItems',fn($c)=>$c->where('ingredients.name','like','%'.$v.'%')))
   ->orderBy('id')->paginate(12)->withQueryString();
  if($request->ajax()) return response()->view('recipes.results',compact('recipes'))->header('Cache-Control','no-store')->header('Vary','X-Requested-With');
  return view('recipes.index',['recipes'=>$recipes,'categories'=>Category::orderBy('id')->get(),'heading'=>'The recipe collection']);
 }
 public function show(Recipe $recipe){$recipe->load(['categories','ingredientItems','user']);$saved=auth()->check()&&auth()->user()->favorites()->where('recipes.id',$recipe->id)->exists();return view('recipes.show',compact('recipe','saved'));}
 public function create(){return view('recipes.form',['recipe'=>new Recipe,'categories'=>Category::orderBy('id')->get(),'selected'=>[],'lines'=>'']);}
 private function owner(Recipe $recipe):void {abort_unless(auth()->user()->is_admin || ($recipe->user_id!==null && (int)$recipe->user_id===auth()->id()),403);}
 public function edit(Recipe $recipe){$this->owner($recipe);return view('recipes.form',['recipe'=>$recipe,'categories'=>Category::orderBy('id')->get(),'selected'=>$recipe->categories()->pluck('categories.id')->all(),'lines'=>$recipe->ingredientItems->map(fn($i)=>$i->name.($i->pivot->amount?' | '.$i->pivot->amount:''))->implode("\n")]);}
 private function save(RecipeRequest $request,Recipe $recipe):Recipe {
  $data=$request->validated();$ids=$data['category_ids'];$lines=$data['ingredient_lines'];$old=$recipe->image_path;$new=null;
  if($request->hasFile('image')){$file=$request->file('image');$name=$file->hashName();$file->move(public_path('images/uploads'),$name);$new='images/uploads/'.$name;}
  try {DB::transaction(function()use($recipe,$data,$ids,$lines,$new,$request){$recipe->fill(collect($data)->only(['title','description','instructions','minutes','servings'])->all());$recipe->category=Category::findOrFail($ids[0])->name;$recipe->ingredients=$lines;if($new)$recipe->image_path=$new;if(!$recipe->exists)$recipe->user()->associate($request->user());$recipe->save();RecipeRelations::sync($recipe,$ids,$lines);});}catch(\Throwable $e){if($new)$this->removeUpload($new);throw $e;}
  if($new&&$old)$this->removeUpload($old);return $recipe;
 }
 private function removeUpload(?string $path):void {if($path&&preg_match('~^images/uploads/[a-zA-Z0-9]+\.(jpg|jpeg|png|webp)$~iD',$path)&&is_file(public_path($path))) @unlink(public_path($path));}
 public function store(RecipeRequest $request){return redirect()->route('recipes.show',$this->save($request,new Recipe))->with('success','Recipe published.');}
 public function update(RecipeRequest $request,Recipe $recipe){$this->owner($recipe);return redirect()->route('recipes.show',$this->save($request,$recipe))->with('success','Recipe updated.');}
 public function destroy(Recipe $recipe){$this->owner($recipe);$path=$recipe->image_path;$recipe->delete();$this->removeUpload($path);return redirect()->route('recipes.index')->with('success','Recipe deleted.');}
 public function author(User $user){return view('recipes.index',['recipes'=>$user->recipes()->with('categories')->latest('id')->paginate(12),'categories'=>collect(),'heading'=>'Recipes by '.$user->name]);}
 public function mine(Request $request){return $this->author($request->user());}
}
