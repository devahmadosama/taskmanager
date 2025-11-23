<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function getCategoryTasks(int $id){
        $tasks = Category::findOrFail($id)->tasks;
        return response()->json($tasks);
    }
}
