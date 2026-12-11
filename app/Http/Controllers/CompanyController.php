<?php

namespace App\Http\Controllers;
use App\Http\Requests\CompanyCreateRequest;
use App\Http\Requests\CompanyUpdateRequest;
use App\Models\Company;

use App\Models\JobApplication;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;


class CompanyController extends Controller
{
    public $industries = ['Technology', 'Finance', 'Healthcare', 'Education', 'Manufacturing', 'Retail', 'Other'];
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //Active
        $query = Company::latest();
            
        //Archived
        if ($request->input("archived") == "true") {
            $query->onlyTrashed();
        }
        $companies = $query->paginate(10)->onEachSide(1);
        return view("company.index", compact("companies"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $industries = $this->industries;
        return view("company.create", compact("industries"));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CompanyCreateRequest $request)
    {
        $validated = $request->validated();
        // Create Owner
        $owner = User::create([
            "name" => $validated["owner_name"],
            "email" => $validated["owner_email"],
            "password" => Hash::make($validated["owner_password"]),
            "role" => "company-owner",
        ]);
        // Return error if owner creation fails
        if (!$owner) {
            return redirect()->route('companies.create')->with('error', 'Failed to create owner!');
        }
        // Create company
        Company::create([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'industry' => $validated['industry'],
            'website' => $validated['website'],
            "ownerId" => $owner->id,
        ]);
        return redirect()->route("companies.index")->with("success", "Company has been created successfully");
    }

    /**
     * Display the specified resource.
     */
    public function show(?string $id = null)
    {
        if ($id) {
            $company = Company::findOrFail($id);
        } else {
            $company = Company::where("ownerId", auth()->user()->id)->first();
        }
        return view("company.show", compact("company"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(?string $id = null)
    {
        if ($id) {
            $company = Company::findOrFail($id);
        } else {
            $company = Company::where("ownerId", auth()->user()->id)->first();
        }
        $industries = $this->industries;
        return view("company.edit", compact("company", "industries"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CompanyUpdateRequest $request, ?string $id = null)
    {
        $validated = $request->validated();
        $company = $id !== null
            ? Company::findOrFail($id)
            : Company::where("ownerId", auth()->id())->firstOrFail();

        $company->update([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'industry' => $validated['industry'],
            'website' => $validated['website'],
        ]);

        $ownerData = [];
        $ownerData["name"] = $validated["owner_name"];

        if (!empty($validated["owner_password"])) {
            $ownerData["password"] = Hash::make($validated["owner_password"]);
        }

        $company->owner->update($ownerData);

        if (auth()->user()->role === "company-owner") {
            return redirect()->route("my-company.show")->with("success", "Company updated successfully");
        }

        if (!empty($validated["owner_password"]) || $request->query("redirectToList") == "false") {
            return redirect()->route("companies.show", $company->id)
                ->with("success", "Company updated successfully");
        }

        return redirect()->route("companies.index")->with("success", "Company updated successfully");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $company = Company::findOrFail($id);
        $company->delete();
        return redirect()->route("companies.index")->with("success", "Company archived successfully");
    }

    public function restore(string $id)
    {
        $company = Company::withTrashed()->findOrFail($id);
        $company->restore();
        return redirect()->route("companies.index", ["archived" => "true"])->with("success", "Company restored successfully");
    }
}
