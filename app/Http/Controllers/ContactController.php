<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CUSTOMER PAGE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view('customer.contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email',
            'subject' => 'required|max:255',
            'message' => 'required',
        ]);

        // simpan contact + status default
        $contact = Contact::create(array_merge($validated, [
            'status' => 'unread'
        ]));

        // kirim email ke admin
        Mail::raw(
            "Nama: {$request->name}\nEmail: {$request->email}\n\nPesan:\n{$request->message}",
            function ($message) use ($request) {
                $message->to('agniseptianasr0@gmail.com')
                        ->subject($request->subject);
            }
        );

        return back()->with('success', 'Pesan berhasil dikirim!');
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN PAGE
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $contacts = Contact::latest()->get();

        $unreadCount = Contact::where('status', 'unread')->count();

        return view('admin.contacts.index', compact('contacts', 'unreadCount'));
    }

    public function show($id)
    {
        $contact = Contact::findOrFail($id);

        // update status jadi read
        if ($contact->status !== 'read') {

            $contact->update([
                'status' => 'read'
            ]);

        }

        return view('admin.contacts.show', compact('contact'));
    }

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return back()->with('success', 'Pesan berhasil dihapus');
    }

    public function reply($id)
    {
        $contact = Contact::findOrFail($id);

        return view('admin.contacts.reply', compact('contact'));
    }

    public function sendReply(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);

        $request->validate([
            'reply' => 'required'
        ]);

        Mail::raw($request->reply, function ($message) use ($contact) {
            $message->to($contact->email)
                    ->subject('Reply: ' . $contact->subject);
        });
        $contact->update([
            'status' => 'read'
        ]);

        return redirect()
            ->route('admin.contacts.index')
            ->with('success', 'Reply berhasil dikirim!');
    }
}