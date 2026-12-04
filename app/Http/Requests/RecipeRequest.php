<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class RecipeRequest extends FormRequest {
 public function authorize(): bool { $recipe=$this->route('recipe');return $this->user() && (!$recipe || $this->user()->is_admin || (int)$recipe->user_id===$this->user()->id); }
 public function rules(): array {return [
 'title'=>'required|string|max:150','description'=>'required|string|max:1000','category_ids'=>'required|array|min:1|max:8','category_ids.*'=>'required|integer|distinct|exists:categories,id',
 'ingredient_lines'=>'required|string|max:10000','instructions'=>'required|string|max:20000','minutes'=>'required|integer|min:1|max:1440','servings'=>'required|integer|min:1|max:100','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:4096'];}
 public function after(): array {return [function($validator){$value=$this->input('ingredient_lines');if(!is_string($value))return;$names=[];$lines=preg_split('/\R/u',$value,-1,PREG_SPLIT_NO_EMPTY);if(count($lines)>80)$validator->errors()->add('ingredient_lines','Use at most 80 ingredients.');foreach($lines as $line){if(!trim($line))continue;[$name,$amount]=\App\Support\IngredientLine::parse($line);if(!$name||mb_strlen($name)>150||mb_strlen($amount??'')>100||isset($names[$name])){$validator->errors()->add('ingredient_lines','Each ingredient needs a unique name (max 150 characters) and amount (max 100).');break;}$names[$name]=true;}if(!$names)$validator->errors()->add('ingredient_lines','Enter at least one ingredient.');}];}
}
