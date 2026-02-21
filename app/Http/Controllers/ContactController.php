<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): \Inertia\Response
    {

        $contacts = Auth::user()->contacts()
            ->with('category')
            ->search($request->search)
            ->category($request->category)
            ->latest()
            ->paginate(6);
        $categories = Auth::user()->categories()->get();

        return inertia('contacts/ContactsIndex', [
            'contacts' => $contacts,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): \Inertia\Response
    {
        $categories = Auth::user()->categories()->get();

        return inertia('contacts/ContactsCreate', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ContactRequest $request): RedirectResponse
    {
        Auth::user()->contacts()->create($request->validated());
        Inertia::flash('success', 'Contact created successfully');

        return redirect()->route('contacts.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contact $contact): \Inertia\Response
    {
        Gate::authorize('manageContacts', $contact);
        $categories = Auth::user()->categories()->get();

        return inertia('contacts/ContactsEdit', ['contact' => $contact, 'categories' => $categories]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ContactRequest $request, Contact $contact): RedirectResponse
    {
        Gate::authorize('manageContacts', $contact);
        $contact->update($request->validated());
        Inertia::flash('success', 'Contact updated successfully');

        return redirect()->route('contacts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact): RedirectResponse
    {
        Gate::authorize('manageContacts', $contact);
        $contact->delete();
        Inertia::flash('success', 'Contact deleted successfully');

        return redirect()->route('contacts.index');
    }
}
