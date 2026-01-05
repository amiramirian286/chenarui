<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\City;
use App\Models\Neighbourhood;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function user_addresses()
    {
        $provinces = Province::all();
        $cities = City::all();
        $neighbourhoods = Neighbourhood::all();
        return view('user.user-addresses', compact('provinces', 'cities', 'neighbourhoods'));
    }

    public function user_address_edit($id)
    {
        $provinces = Province::all();
        $cities = City::all();
        $neighbourhoods = Neighbourhood::all();
        $address = Address::findOrFail($id);
        return view('user.user-address-edit', compact('provinces', 'cities', 'neighbourhoods', 'address'));
    }


    public function user_address_create(Request $request)
    {
        $request->validate([
            'address' => 'required|max:225',
            'city_id' => 'required|exists:cities,id',
            'neighbourhood_id' => 'required|exists:neighbourhoods,id',
            'province_id' => 'required|exists:provinces,id',
            'description' => 'nullable|string|max:225',
            'name' => 'required|string|max:70',
            'fname' => 'required|string|max:70',
            'lname' => 'required|string|max:70',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'number' => 'required|numeric',
            'phone' => 'required|digits:11',
            'postcode' => 'required|digits:10',
            'unit' => 'required|numeric',
        ]);

        $address = new Address;
        $user_id = Auth::user()->id;
        $address->user_id = $user_id;
        $address->address = $request->address;
        $address->postcode = $request->postcode;
        $address->city_id = $request->city_id;
        $address->neighbourhood_id = $request->neighbourhood_id;
        $address->province_id = $request->province_id;
        $address->description = $request->description;
        $address->name = $request->name;
        $address->fname = $request->fname;
        $address->lname = $request->lname;
        $address->lat = $request->lat;
        $address->lng = $request->lng;
        $address->number = $request->number;
        $address->phone = $request->phone;
        $address->unit = $request->unit;
        $address->save();
        return response()->json('ok');
    }
    
    
    public function delete_address($id)
    {
        $address = Address::findOrFail($id);
        $address->delete();
        return redirect()->back()->with('success', 'آدرس با موفقیت حذف شد.');
    }


    public function user_address_update(Request $request)
    {

        $request->validate([
            'address' => 'required|max:225',
            'city_id' => 'required|exists:cities,id',
            'neighbourhood_id' => 'required|exists:neighbourhoods,id',
            'province_id' => 'required|exists:provinces,id',
            'description' => 'nullable|string|max:225',
            'name' => 'required|string|max:70',
            'fname' => 'required|string|max:70',
            'lname' => 'required|string|max:70',
            'lat' => 'required|string|max:255',
            'lng' => 'required|string|max:255',
            'number' => 'required',
            'phone' => 'required|digits:11',
            'postcode' => 'required|digits:10',
            'unit' => 'required',
        ]);

        $address = Address::find($request->id);
        $user_id = Auth::user()->id;
        $address->user_id = $user_id;
        $address->address = $request->address;
        $address->postcode = $request->postcode;
        $address->city_id = $request->city_id;
        $address->neighbourhood_id = $request->neighbourhood_id;
        $address->province_id = $request->province_id;
        $address->description = $request->description;
        $address->name = $request->name;
        $address->fname = $request->fname;
        $address->lname = $request->lname;
        $address->lat = $request->lat;
        $address->lng = $request->lng;
        $address->number = $request->number;
        $address->phone = $request->phone;
        $address->unit = $request->unit;
        $address->save();
        return response()->json('ok');
    }
}
