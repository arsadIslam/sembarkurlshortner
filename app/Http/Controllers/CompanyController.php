<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Url;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = User::where('role', 'admin')
            ->get()
            ->groupBy('companyname')
            ->map(function ($admins, $companyName) {

                // Admin IDs for this company
                $adminIds = $admins->pluck('id');

                // Member IDs created by these admins
                $memberIds = User::whereIn('created_by', $adminIds)->pluck('id');

                // All users of this company (admins + members)
                $allUserIds = $adminIds->merge($memberIds);

                return [
                    'company_name' => $companyName,
                    'total_users' => $allUserIds->count(),
                    'total_urls' => Url::whereIn('user_id', $allUserIds)->count(),
                    'total_hits' => Url::whereIn('user_id', $allUserIds)->sum('clicks'),
                ];
            })
            ->values(); // reset keys for Blade

        return view('companies.index', compact('companies'));
    }
}
