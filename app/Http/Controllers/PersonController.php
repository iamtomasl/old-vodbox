<?php

namespace App\Http\Controllers;

use App\Enums\VideoStatus;
use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PersonController extends Controller
{
    public function show(Person $person): View
    {
        $videos = $person->videos()
            ->with('category')
            ->where('status', VideoStatus::Ready)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('public.people.show', compact('person', 'videos'));
    }
}
