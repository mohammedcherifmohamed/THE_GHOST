<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function unternehmen(): View
    {
        return view('pages.unternehmen');
    }

    public function bewerber(): View
    {
        return view('pages.bewerber');
    }

    public function aerzte(): View
    {
        return view('pages.aerzte');
    }

    public function academy(): View
    {
        return view('pages.academy');
    }

    public function ueberUns(): View
    {
        return view('pages.ueber-uns');
    }

    public function kontakt(): View
    {
        return view('pages.kontakt');
    }

    public function impressum(): View
    {
        return view('pages.impressum');
    }

    public function datenschutz(): View
    {
        return view('pages.datenschutz');
    }

    public function kontaktDanke(): View
    {
        return view('pages.kontakt-danke');
    }
}
