<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use DataTables;

class CategoryController extends Controller
{
    public function index(){
    	return view('category');
    }

    public function getData(){

        $categories = Category::select(['id', 'image', 'type', 'name', 'created_at']);

        return DataTables::of($categories)
            ->addColumn('image', function ($row) {
                return '<img src="'.asset('storage/'.$row->image).'" width="50" height="50">';
            })
            ->addColumn('action', function ($row) {
                $editBtn = '<button class="btn btn-sm btn-warning edit-btn" data-id="'.$row->id.'">Edit</button>';
                $deleteBtn = '<button class="btn btn-sm btn-danger delete-btn" id="edit-btn" data-id="'.$row->id.'">Delete</button>';
                return $editBtn . ' ' . $deleteBtn;
            })
            ->rawColumns(['image', 'action'])
            ->addColumn('created_at', function($row){
			    return $row->created_at->format('d M Y H:i');
			})
            ->make(true);
    }

    public function store(Request $request)
	{
	    $request->validate([
	        'name' => 'required|string|max:255',
	        'image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
	    ]);

	    $path = $request->file('image')->store('categories', 'public');

	    $category = new Category();
	    $category->name = $request->name;
	    $category->type = $request->type;
	    $category->image = $path;
	    $category->save();

	    return response()->json(['success' => true]);
	}


    public function show($id)
		{
		    $category = Category::findOrFail($id);
		    return response()->json($category);
		}

	public function update(Request $request, $id)
		{
		    $category = Category::findOrFail($id);

		    $request->validate([
		        'name' => 'required|string|max:255',
		        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
		    ]);

		    $category->type = $request->type;
		    $category->name = $request->name;

		    if ($request->hasFile('image')) {
		        $path = $request->file('image')->store('categories', 'public');
		        $category->image = $path;
		    }

		    $category->save();

		    return response()->json(['success' => true]);
		}


    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json(['success' => true]);
    }
}
