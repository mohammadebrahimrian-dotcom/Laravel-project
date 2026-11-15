<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Support\TableQuery;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $messages = TableQuery::paginate(
            ContactMessage::query(),
            $request,
            ['name', 'email', 'subject', 'message'],
            ['status' => ['New', 'Read', 'Replied']],
            'id',
            ['id', 'name', 'email', 'subject', 'status', 'created_at'],
        );

        return view('contact-messages.index', compact('messages'));
    }

    public function create()
    {
        return view('contact-messages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['New', 'Read', 'Replied'])],
        ]);
        ContactMessage::create($validated);

        return redirect()->route('contact-messages.index')->with('success', 'Message saved successfully.');
    }

    public function show(ContactMessage $contactMessage)
    {
        return view('contact-messages.show', ['message' => $contactMessage]);
    }

    public function edit(ContactMessage $contactMessage)
    {
        return view('contact-messages.edit', ['message' => $contactMessage]);
    }

    public function update(Request $request, ContactMessage $contactMessage)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['New', 'Read', 'Replied'])],
        ]);
        $contactMessage->update($validated);

        return redirect()->route('contact-messages.index')->with('success', 'Message updated successfully.');
    }

    public function destroy(ContactMessage $contactMessage)
    {
        $contactMessage->delete();

        return redirect()->route('contact-messages.index')->with('success', 'Message deleted successfully.');
    }
}
