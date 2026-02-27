<?php

namespace App\Http\Controllers;

use App\Http\Requests\CallbackUrlRequest;
use App\Models\CallbackUrls;
use Illuminate\Http\Request;

class CallbackUrlController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
		return CallbackUrls::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CallbackUrlRequest $request)
    {
        //
        $validated = $request->validated();
        $callback_url =  CallbackUrls::create([
            'merchant_reference_number' => $validated['merchant_reference_number'],
            'url' => $validated['url'],
            "ipn" => $validated['ipn']
        ]);

        return response()->json([
            'message' => "url saved!",
            'url_data' => $callback_url
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $callback_url = CallbackUrls::where("merchant_reference_number", $id)->firstOrFail();
        return $callback_url;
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
