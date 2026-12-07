<?php

namespace App\Http\Controllers;

use App\Models\Major;
use Illuminate\Contracts\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        return view('pages.profile.index', [
            'majors' => Major::active()->get(),
        ]);
    }

    public function principal(): View
    {
        return view('pages.profile.principal');
    }

    public function accreditation(): View
    {
        $accreditation = config('school.accreditation');
        $pdfPath = $accreditation['certificate_pdf'] ?? null;
        $hasCertificatePdf = $pdfPath && file_exists(public_path($pdfPath));

        return view('pages.profile.accreditation', [
            'accreditation' => $accreditation,
            'hasCertificatePdf' => $hasCertificatePdf,
        ]);
    }
}
