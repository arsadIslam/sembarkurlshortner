@extends('layouts.app')

@section('title','Users')

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
    <h3 class="section-title">Users</h3>

    <a href="{{ route('createview') }}" class="invite-btn">
        + Create User
    </a>
</div>

<div class="invite-box" style="max-width:100%;">

    <table style="width:100%; border-collapse:collapse;">
        <thead>
            <tr style="background:#f2f3f5;">
                <th style="border:2px solid #000; padding:8px;">Name</th>
                <th style="border:2px solid #000; padding:8px;">Company</th>
                <th style="border:2px solid #000; padding:8px;">Email</th>
                <th style="border:2px solid #000; padding:8px;">Role</th>

            </tr>
        </thead>

        <tbody>
            @forelse($users as $user)
                <tr>
                    <td style="border:2px solid #000; padding:8px;">
                        {{ $user->name }}
                    </td>

                    <td style="border:2px solid #000; padding:8px;">
                        {{ $user->companyname ?? '-' }}
                    </td>

                    <td style="border:2px solid #000; padding:8px;">
                        {{ $user->email }}
                    </td>

                    <td style="border:2px solid #000; padding:8px; text-transform:capitalize;">
                        {{ $user->role }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="padding:15px; text-align:center;">
                        No users found
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
