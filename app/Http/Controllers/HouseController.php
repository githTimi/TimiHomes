<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\House;

class HouseController extends Controller
{
     
    public function home()
{
    $totalHouses = \App\Models\House::count();
    $totalRequests = \App\Models\HouseRequest::count();

    return view('admin.home', compact('totalHouses', 'totalRequests'));
}

     
    // Show the add house form
    public function create()
    {
        return view('admin.add_house');
    }
// show houses to users
public function explore()
{
    $houses = House::latest()->get();
    return view('home.houses', compact('houses'));
}
// show house detail to user
public function showPublic($id)
{
    $house = \App\Models\House::findOrFail($id);
    return view('home.house', compact('house'));
}

public function showRequests()
{
    $requests = \App\Models\HouseRequest::latest()->get();
    return view('admin.request', compact('requests'));
}


 public function store(Request $request)
{
    // handle image upload
   // dd($request->all(), $request->file('image'));
 /*
    $filename = null;
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $filename = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('images'), $filename);
    }
        */
    // image storage logic
      $image= $request->image;
      $imagename = time().'.'.$image->getClientOriginalExtension();
      $request->image->move('images', $imagename);
    // create record
    House::create([
        'title' => $request->input('title'),
        'description' => $request->input('description'),
        'price' => $request->input('price'),
        'image' => $imagename,
        'bathrooms' => $request->input('bathrooms'),
        'bedrooms' => $request->input('bedrooms'),
        'contact' => $request->input('contact'),
        'location' => $request->input('location'),
    ]);

    return redirect()->route('house')->with('success', 'House added successfully!');
}


public function index()
{
    $houses = House::latest()->get();
    return view('admin.house', compact('houses'));
}

public function edit(House $house)
{
    return view('admin.edit', compact('house'));
}
public function update(Request $request, $id)
{
    $house = House::findOrFail($id);

    $data = [
        'title' => $request->title,
        'description' => $request->description,
        'price' => $request->price,
        'bathrooms' => $request->bathrooms,
        'bedrooms' => $request->bedrooms,
        'contact' => $request->contact,
        'location' => $request->location,
    ];

    // Only handle image if user uploaded one
    if ($request->hasFile('image')) {
        $image = $request->image;
        $imagename = time().'.'.$image->getClientOriginalExtension();
        $request->image->move('images', $imagename);
        $data['image'] = $imagename;
    }
 
    $house->update($data);

    return redirect()->route('house')->with('success', 'House updated successfully!');
}



public function destroy(House $house)
{
    $house->delete();
    return redirect()->route('house')->with('success', 'House deleted successfully!');
}


}
