<?php

namespace App\Http\Controllers;


use App\Models\Category;
use Illuminate\Support\Str; 

use Illuminate\Http\Request;



class CategoryController extends Controller
{
    
    public function index(){
    $categories = Category::all();  // Show all category
    return view('admin.category.index', compact('categories'));
  
}


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),  //   auto slug
        ]);

        return redirect('/admin/add-category')->with('message', 'Category added successfully!');

    }



    public function edit($id){
 
    $category = Category::findOrFail($id);  // Find category by id
    $categories = Category::all(); //  still show the list
    return view('admin.category.index', compact('category', 'categories'));
}


public function update(Request $request, $id) {
    // Find category by id
    $category = Category::findOrFail($id);

    // Validate, ignore current category's name
    $request->validate([
        'name' => 'required|unique:categories,name,' . $category->id,
    ]);

    // Update the category
    $category->update([
        'name' => $request->name,
        'slug' => \Illuminate\Support\Str::slug($request->name),
    ]);

    return redirect('/admin/add-category')->with('message', 'Category updated successfully!');

}





public function destroy($id){
    $category = Category::findOrFail($id);
    $category->delete();

    return redirect()->back()->with('message', 'Category deleted successfully!');
}


    
}