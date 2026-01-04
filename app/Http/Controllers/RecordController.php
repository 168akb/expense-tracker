<?php

namespace App\Http\Controllers;

use App\Models\Record;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RecordController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $records = Record::with('category')
            ->orderBy('date', 'desc')
            ->get()
            ->groupBy(function($item) {
                return Carbon::parse($item->date)->format('d F Y');
            });

        return view('record', compact('categories', 'records'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'type' => 'required',
            'amount' => 'required|numeric',
            'date' => 'required|date',
        ]);

        Record::create($request->all());
        return response()->json(['success' => true]);
    }

    public function filter(Request $request)
    {
        $query = Record::with('category')->orderBy('date', 'desc');

        $period = $request->period;

        if ($period == 'daily') {
            $query->whereDate('date', Carbon::today());
        } elseif ($period == 'monthly' && $request->has('month')) {
            $month = Carbon::parse($request->month);
            $query->whereYear('date', $month->year)->whereMonth('date', $month->month);
        } elseif ($period == 'yearly' && $request->has('year')) {
            $query->whereYear('date', $request->year);
        } elseif ($period == 'custom' && $request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        $records = $query->get()->groupBy(function($item) {
            return Carbon::parse($item->date)->format('d F Y');
        });

        return response()->json($records);
    }

    public function show($id)
        {
            $record = Record::with('category')->find($id);
            return response()->json($record);
        }

    public function update(Request $request, $id)
        {   
            $record = Record::find($id);
            $record->update([
                'category_id' => $request->category_id,
                'type' => $request->type,
                'amount' => $request->amount,
                'note' => $request->note,
                'date' => $request->date,
            ]);

            return response()->json(['success' => true]);
        }

    public function destroy($id)
    {
        $record = Record::findOrFail($id);
        $record->delete();

        return response()->json(['success' => true]);
    }

}
