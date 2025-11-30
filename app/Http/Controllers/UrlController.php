<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Url;

class UrlController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

       
        if ($user->hasRole('SuperAdmin')) {
            $urls = Url::with('company', 'user')->latest()->get();
        }
      
        elseif ($user->hasRole('Admin')) {
            $urls = Url::with('company', 'user')
                ->where('company_id', $user->company_id)
                ->latest()
                ->get(); 
        }
        
        elseif ($user->hasRole('Member')) {
            
            $urls = Url::with('company', 'user')
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        } else {
            abort(403, 'Role not allowed.');
        }

        return view('urls.index', compact('urls'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = auth()->user();

        
        if ($user->hasRole('SuperAdmin')) {
            abort(403, 'SuperAdmin cannot create short urls.');
        }

        
        return view('urls.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

       
        if (! $user->hasAnyRole(['Admin', 'Member'])) {
            abort(403, 'Only Admin and Member can create short urls.');
        }

        
        $data = $request->validate([
            'original_url' => 'required|url',
        ]);

        
        $shortCode = $this->generateUniqueShortCode();
       
        Url::create([
            'original_url' => $data['original_url'],
            'short_code'   => $shortCode,
            'company_id'   => $user->company_id,
            'user_id'      => $user->id,
        ]);

        return redirect()
            ->route('urls.index')
            ->with('success', 'Short URL created successfully.');
    }


     public function redirect(string $code)
    {
        $url = Url::where('short_code', $code)->firstOrFail();

        
        $url->increment('clicks');

        return redirect()->away($url->original_url);
    }


    private function generateUniqueShortCode($length = 8, $maxAttempts = 10)
    {
        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {

            $code = Str::random($length);

            if (! Url::where('short_code', $code)->exists()) {
                return $code;
            }
        }

        throw new \Exception("Unable to generate unique short URL after {$maxAttempts} attempts.");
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
