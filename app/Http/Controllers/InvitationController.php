<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class InvitationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('invitations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $authUser = auth()->user();

        $baseRules = [
            'name'     => 'required|string',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ];

        if ($authUser->hasRole('SuperAdmin')) {

            $data = $request->validate($baseRules + [
                'company_name' => 'required|string',
            ]);

            $company = Company::create([
                'name'   => $data['company_name'],
               
            ]);
           
            $user = User::create([
                'name'       => $data['name'],
                'email'      => $data['email'],
                'password'   => Hash::make($data['password']),
                'company_id' => $company->id,
            ]);
           
            $user->assignRole('Admin');

            return redirect()->route('clients.index')
            ->with('success', 'Invitation sent successfully.');
                }

        if ($authUser->hasRole('Admin')) {

            $data = $request->validate($baseRules + [
                'role' => 'required|in:Admin,Member',
            ]);

            $user = User::create([
                'name'       => $data['name'],
                'email'      => $data['email'],
                'password'   => Hash::make($data['password']),
                'company_id' => $authUser->company_id,
            ]);

            $user->assignRole($data['role']);

            return redirect()->route('clients.index')
            ->with('success', 'Invitation sent successfully.');
                }

        abort(403, 'You are not allowed to invite users.');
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
