<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Organization;

class OrganizationController extends Controller
{
	// Display a listing of organizations
	public function index()
	{
		$organizations = Organization::all();
		return view('organizations.index', compact('organizations'));
	}

	// Show the form for creating a new organization
	public function create()
	{
		return view('organizations.create');
	}

	// Store a newly created organization in storage
	public function store(Request $request)
	{
		$org = Organization::create($request->all());
		return redirect()->route('organizations.show', $org->id);
	}

	// Display the specified organization
	public function show($id)
	{
		$organization = Organization::findOrFail($id);
		return view('organizations.show', compact('organization'));
	}

	// Show the form for editing the specified organization
	public function edit($id)
	{
		$organization = Organization::findOrFail($id);
		return view('organizations.edit', compact('organization'));
	}

	// Update the specified organization in storage
	public function update(Request $request, $id)
	{
		$organization = Organization::findOrFail($id);
		$organization->update($request->all());
		return redirect()->route('organizations.show', $organization->id);
	}

	// Remove the specified organization from storage
	public function destroy($id)
	{
		$organization = Organization::findOrFail($id);
		$organization->delete();
		return redirect()->route('organizations.index');
	}
}

