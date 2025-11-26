<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function index(Certificate $certificate)
    {
        if (!Storage::disk('public')->exists($certificate->file)) {
            abort(404);
        }
        return Storage::download($certificate->file);
    }
}
