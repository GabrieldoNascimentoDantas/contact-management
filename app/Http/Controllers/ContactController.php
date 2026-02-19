<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    
    public function index()
    {
        $contacts = Contact::withTrashed()->get();
        return view('contacts.index', compact('contacts'));
    }

    
    public function create()
    {
        return view('contacts.create');
    }

    
    public function store(Request $request)
    {

    /*dd($request->all());*/
        $request->validate([
            'name' => 'required|min:6',
            'contact' => 'required|digits:9|unique:contacts,contact',
            'email' => 'required|email|unique:contacts,email',
        ]);

        Contact::create($request->all());

        return redirect()->route('contacts.index');
                         
    }


    public function show(Contact $contact)
    {
        return view('contacts.show', compact('contact'));
    }

    
    public function edit(Contact $contact)
    {
        return view('contacts.edit', compact('contact'));
    }

   
    public function update(Request $request, Contact $contact)
    {
        $request->validate([
            'name' => 'required|min:6',
            'contact' => 'required|digits:9|unique:contacts,contact,' . $contact->id,
            'email' => 'required|email|unique:contacts,email,' . $contact->id,
        ]);

        $contact->update($request->all());

        return redirect()->route('contacts.index'); 
    }

   
    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('contacts.index'); 
    }

    public function restore($id)
    {
        $contact = Contact::withTrashed()->findOrFail($id);
        $contact->restore();
        return redirect()->route('contacts.index'); 
    }
}
