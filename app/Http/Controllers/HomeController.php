<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Company;
use App\Models\Job;
use App\Models\Package;

class HomeController extends Controller
{
    public function index()
    {
        $packages = Package::query()
            ->selling()
            ->orderByDesc('hien_thi_noi_bat')
            ->orderBy('gia', 'asc')
            ->get();

        $packageTypes = Package::TYPES;

        $stats = [
            'jobs'       => Job::count(),
            'companies'  => Company::count(),
            'candidates' => Candidate::count(),
        ];

        return view('home', compact('packages', 'packageTypes', 'stats'));
    }
}