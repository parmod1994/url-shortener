<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Url;
use App\Models\User;
class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
     {
        $user = auth()->user();

        if ($user->hasRole('SuperAdmin')) {
             $companies = Company::where('id', '!=', $user->company_id)
                ->withCount(['users', 'urls'])
                ->withSum('urls', 'clicks')
                ->get();

            return view('clients.index', [
                'companies'    => $companies,
                'teamMembers'  => collect(),
            ]);
        }

        if ($user->hasRole('Admin')) {
            $teamMembers = User::where('company_id', $user->company_id)
                ->withCount('urls')
                ->withSum('urls', 'clicks')
                ->get();

            return view('clients.index', [
                'companies'    => collect(),
                'teamMembers'  => $teamMembers,
            ]);
        }

        abort(403);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
