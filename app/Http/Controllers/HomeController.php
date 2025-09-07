<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;


use App\Models\Item; 

class HomeController extends Controller
{
    public function home()
    {
        $items = Auth::user()->items;
        return view('home', compact('items'));
    }

    public function posthome(Request $request) 
    {
        $id = $request->input('id');  
        $item = Item::findOrFail($id);
        $studentsId = Auth::user()->id;

        if($item->owner_id == $studentsId)
        $item->mark();     
        
        return Redirect::route('home');
    }

    public function getnew()
    {
        return view('new');
    }
    public function postnew(Request $request)
    {
        $rules = [
            'name' => 'required|min:3|max:255',
             'deadline' => 'nullable|date',
              'priority' => 'required|in:Low,Medium,High'
        ];
           $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return Redirect::route('getnew')
                ->withErrors($validator)
                ->withInput();
        }
        $item = new Item;
        $studentsId = Auth::user()->id;
        $item->name = $request->input('name');
        $item->deadline = $request->input('deadline');
        $item->priority = $request->input('priority');
        $item->owner_id = $studentsId;
        $item->done = 0;
        $item->save();
         return Redirect::route('home')->with('success', 'Task added successfully!');

    }
    public function postdelete($id)
    {
       $item = Item::findorfail($id);
        $studentsId = Auth::user()->id;
       if($id->owner_id == $studentsId)
       {
           $item->delete();
       }
       return Redirect::route('home')->with('success', 'Task deleted successfully!');
    }
}
