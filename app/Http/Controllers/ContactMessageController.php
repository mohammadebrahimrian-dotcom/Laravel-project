<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Support\TableQuery;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactMessageController extends Controller
{
    public function storePublic(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', Rule::in(['general', 'support', 'billing', 'complaint', 'suggestion'])],
            'message' => ['required', 'string', 'max:1900'],
        ]);

        $message = $validated['message'];
        if (filled($validated['phone'] ?? null)) {
            $message = 'Phone: '.$validated['phone'].PHP_EOL.PHP_EOL.$message;
        }

        ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $message,
            'status' => 'New',
        ]);

        return redirect()->route('contact')->with('success', __('ui.message_created'));
    }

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

        return redirect()->route('contact-messages.index')->with('success', __('ui.message_created'));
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

        return redirect()->route('contact-messages.index')->with('success', __('ui.message_updated'));
    }

    public function destroy(ContactMessage $contactMessage)
    {
        $contactMessage->delete();

        return redirect()->route('contact-messages.index')->with('success', __('ui.message_deleted'));
    }
}
