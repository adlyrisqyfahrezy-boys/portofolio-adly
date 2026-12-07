<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Major;
use Illuminate\Contracts\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        return view('pages.facilities.index', [
            'facilities' => Facility::active()->with('major')->get(),
        ]);
    }

    public function show(Facility $facility): View
    {
        abort_unless($facility->is_active, 404);

        $facility->load('major');

        $otherFacilities = Facility::active()
            ->whereKeyNot($facility->getKey())
            ->get();

        $relatedMajors = $facility->major
            ? collect([$facility->major])
            : Major::active()->get();

        return view('pages.facilities.show', [
            'facility' => $facility,
            'otherFacilities' => $otherFacilities,
            'relatedMajors' => $relatedMajors,
        ]);
    }
}
