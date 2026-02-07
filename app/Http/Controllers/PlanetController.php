<?php

namespace App\Http\Controllers;

use App\Models\Planet;
use Illuminate\Http\Request;

class PlanetController extends Controller
{
    public function index()
    {
        $planets = Planet::all();
        return view('admin.planets.index', compact('planets'));
    }

    public function create()
    {
        return view('admin.planets.create');
    }

    public function store(Request $request)
    {
        Planet::create($request->all());
        return redirect('/admin/planets')->with('success','Planet added');
    }

    public function edit($id)
    {
        $planet = Planet::findOrFail($id);
        return view('admin.planets.edit', compact('planet'));
    }

    public function update(Request $request, $id)
    {
        $planet = Planet::findOrFail($id);
        $planet->update($request->all());
        return redirect('/admin/planets')->with('success','Planet updated');
    }

    public function destroy($id)
    {
        Planet::findOrFail($id)->delete();
        return back()->with('success','Planet deleted');
    }

    public function userIndex()
    {
        $planets = Planet::all();
        return view('planets.index', compact('planets'));
    }

    public function show($id)
    {
        $planet = Planet::findOrFail($id);
        return view('planets.show', compact('planet'));
    }

}
