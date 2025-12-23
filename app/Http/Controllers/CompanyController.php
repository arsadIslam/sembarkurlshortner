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


                $adminIds = $admins->pluck('id');

            
                $memberIds = User::whereIn('created_by', $adminIds)->pluck('id');

            
                $allUserIds = $adminIds->merge($memberIds);

                $urldata= Url::wherein('user_id', $allUserIds);
                return [
                    'company_name' => $companyName,
                    'total_users' => $allUserIds->count(),
                    'total_urls' => $urldata->count(),
                    'total_hits' => $urldata->sum('clicks'),
                ];
            })
            ->values(); 

        return view('companies.index', compact('companies'));
    }
}
