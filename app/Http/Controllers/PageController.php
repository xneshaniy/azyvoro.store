<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('storefront.pages.about');
    }

    public function contact()
    {
        return view('storefront.pages.contact');
    }

    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:2500'],
        ]);

        ContactMessage::create($data);

        return back()->with('success', 'Thank you. Your inquiry has been received by our engineering desk.');
    }

    public function privacy()
    {
        return view('storefront.pages.privacy');
    }

    public function terms()
    {
        return view('storefront.pages.terms');
    }

    public function returns()
    {
        return view('storefront.pages.returns');
    }
}
