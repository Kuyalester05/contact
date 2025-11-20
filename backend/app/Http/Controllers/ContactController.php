<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function store(Request $request){

        $validate = $request->validate([

            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:contacts,email',
            'contact_number' => 'required|string|max:20',

        ]);

        return Contact::create($validate);
    }

    public function index(){
        return Contact::all();
    }

    public function show($id){
        return Contact::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);

        // Only allow exactly 1 field
        if (count($request->all()) !== 1) {
            return response()->json([
                'error' => 'Only one field can be updated at a time.'
            ], 400);
        }

        $field = array_key_first($request->all());
        $value = $request->$field;

        // Correct validation rules
        $rules = [
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:contacts,email,' . $id,
            'contact_number' => 'nullable|string|max:20',
        ];

        // Validate the specific field only
        $request->validate([
            $field => $rules[$field]
        ]);

        // Update only one field
        $contact->$field = $value;
        $contact->save();

        return $contact;
    }

    // DELETE
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return response()->json(['message' => 'Contact deleted successfully']);
    }
}
