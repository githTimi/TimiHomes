<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HouseRequest;

class HouseRequestController extends Controller
{
    public function store(Request $request, $id = null)
{
    HouseRequest::create([
        'house_id' => $id, // may be null for contact form
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'subject' => $request->subject,
        'message' => $request->message,
    ]);

    return back()->with('success', 'Your request has been sent successfully!');
}

public function destroy($id)
{
    $request = HouseRequest::findOrFail($id);
    $request->delete();

    return back()->with('success', 'Request deleted successfully.');
}
}
