@extends('layouts.app')

@section('title','Companies')

@section('content')

<h3 class="section-title">All Companies</h3>

<div class="invite-box" style="max-width:100%;">

<table style="width:100%; border-collapse:collapse;">
    <thead>
        <tr style="background:#f2f3f5;">
            <th style="border:2px solid #000; padding:8px;">Company Name</th>
            <th style="border:2px solid #000; padding:8px;">Total Users</th>
            <th style="border:2px solid #000; padding:8px;">Total URLs</th>
            <th style="border:2px solid #000; padding:8px;">Total Hits</th>
        </tr>
    </thead>

    <tbody>
        @forelse($companies as $company)
            <tr>
                <td style="border:2px solid #000; padding:8px;">
                    {{ $company['company_name'] }}
                </td>
                <td style="border:2px solid #000; padding:8px; text-align:center;">
                    {{ $company['total_users'] }}
                </td>
                <td style="border:2px solid #000; padding:8px; text-align:center;">
                    {{ $company['total_urls'] }}
                </td>
                <td style="border:2px solid #000; padding:8px; text-align:center;">
                    {{ $company['total_hits'] }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="padding:15px; text-align:center;">
                    No companies found
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

</div>

@endsection
