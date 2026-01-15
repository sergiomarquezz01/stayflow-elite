<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
   
    public function index(Request $request)
    {
        $query = Property::query();

       
        if ($request->has('city') && $request->city != '') {
            $query->where('city', $request->city);
        }

       
        $properties = $query->orderBy('created_at', 'desc')->get();

        return response()->json($properties);
    }


    public function store(Request $request) 
    {
      
        $property = Property::create($request->only([
            'title', 'description', 'city', 'address', 'price_per_night', 'capacity'
        ]));
        
        return response()->json($property, 201);
    }

    
    public function update(Request $request, $id) 
    {
        $property = Property::findOrFail($id);
        
        $property->update($request->only([
            'title', 'price_per_night', 'description'
        ]));

        return response()->json($property);
    }

    public function destroy($id)
    {
        $property = Property::findOrFail($id);
        $property->delete();

        return response()->json(['message' => 'Propiedad eliminada con éxito']);
    }
}