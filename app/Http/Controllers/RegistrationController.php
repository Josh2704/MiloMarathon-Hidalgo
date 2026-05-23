<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;

class RegistrationController extends Controller
{

    public function create()
    {
        return view('register');
    }


    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'age' => 'required|integer',
            'gender' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
            'address' => 'required',
            'marathon_category' => 'required',
            'registration_date' => 'required',
            'emergency_contact' => 'required',
            'tshirt_size' => 'required',
        ], [
            'full_name.required' => 'Full Name is required.',
            'age.required' => 'Age is required.',
            'gender.required' => 'Gender is required.',
            'phone.required' => 'Phone Number is required.',
            'email.required' => 'Email is required.',
            'address.required' => 'Address is required.',
            'marathon_category.required' => 'Please select marathon category.',
            'registration_date.required' => 'Registration date is required.',
            'emergency_contact.required' => 'Emergency contact is required.',
            'tshirt_size.required' => 'Please select shirt size.',
        ]);


        Registration::create($request->all());


        return redirect('/registrations')->with('success', 'Participant Registered Successfully!');
    }


    public function index()
    {

        $registrations = Registration::all();

        return view('registrations', compact('registrations'));
    }


    public function search(Request $request)
    {
        $search = $request->search;


        if (empty(trim($search))) {
            return redirect('/registrations');
        }

        $registrations = Registration::where('full_name', 'LIKE', "%$search%")
            ->orWhere('marathon_category', 'LIKE', "%$search%")
            ->get();

        return view('registrations', compact('registrations'));
    }
}
