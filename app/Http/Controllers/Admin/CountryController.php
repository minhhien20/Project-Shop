<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Countries;
use App\Http\Requests\UpdateCountry;

class CountryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $countries = Countries::paginate(5);
        return view('admin.country.country', compact('countries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.country.add-country');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UpdateCountry $request)
    {
        Countries::create([
            'name' => $request->name,
        ]);
        return redirect()->route('admin.country')->with('success', 'Country added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $country = Countries::find($id);
        if (!$country) {
            return view('admin.country');
        }
        return view('admin.country.update-country', compact('country'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCountry $request, string $id)
    {
        $country = Countries::findOrFail($id);
        $country->update([
            'name' => $request->name,
        ]);
        return redirect()->route('admin.country')->with('success', 'Country updated successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $country = Countries::findOrFail($id);
        $country->delete();

        return redirect()->route('admin.country')->with('success', 'Country deleted successfully.');
    }
}
