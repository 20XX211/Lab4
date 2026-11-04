<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreRegistrationRequest;

class RegistrationController extends Controller
{
    public function store(StoreRegistrationRequest $request)
    {
        $registration = $request->validated();

        return view('registrations.confirmation', [
            'registration' => $registration
        ]);
    }
}