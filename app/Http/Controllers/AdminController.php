<?php
namespace App\Http\Controllers;
use App\Models\{Recipe,User,Category,Ingredient};
class AdminController extends Controller {public function index(){return view('admin.index',['recipes'=>Recipe::with('user')->latest('id')->paginate(15),'counts'=>[Recipe::count(),User::count(),Category::count(),Ingredient::count()]]);}}
