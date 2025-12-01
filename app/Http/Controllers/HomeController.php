<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Record;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{

    public function index()
    {
        $data['totalExpense'] = Record::where('type', 'expense')->sum('amount');
        $data['totalIncome'] = Record::where('type', 'income')->sum('amount');
        // CHART - Group per Category
        $expense = Record::where('type', 'expense')
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        $income = Record::where('type', 'income')
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        $categories = Category::pluck('name', 'id');

        return view('welcome', compact('expense', 'income', 'categories', 'data'));
    }

};
