<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Url;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        // Default values
        $companyName = $user->companyname ?? 'System';
        $totalUsers = 0;
        $totalLinks = 0;
        $totalHits  = 0;

        if ($user->role === 'superadmin') {

            $totalUsers = User::where('role', '!=', 'superadmin')->count();
            $totalLinks = Url::count();
            $totalHits  = Url::sum('clicks');

        } elseif ($user->role === 'admin') {

            // admin + members
            $userIds = $user->createdUsers()->pluck('id');
            $userIds->push($user->id);

            $totalUsers = $userIds->count();
            $totalLinks = Url::whereIn('user_id', $userIds)->count();
            $totalHits  = Url::whereIn('user_id', $userIds)->sum('clicks');

        } else { // member

            $totalUsers = 1;
            $totalLinks = $user->urls()->count();
            $totalHits  = $user->urls()->sum('clicks');
        }

        return view('dashboard.dashboard', compact(
            'companyName',
            'totalUsers',
            'totalLinks',
            'totalHits'
        ));
    }
}
