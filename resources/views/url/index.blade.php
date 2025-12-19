@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="table-wrapper">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
            <h3 class="section-title">Genarete Urls</h3>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Original URL</th>
                    <th>Short URL</th>
                    <th>Clicks</th>
                    @if (auth()->user()->role === 'superadmin')
                        <th>Company</th>
                    @endif
                    <th>Created By</th>
                </tr>
            </thead>

            <tbody>
                @forelse($urls as $url)
                    <tr>
                        <td class="truncate">
                            {{ $url->original_url }}
                        </td>

                        <td>
                            <a href="{{ url($url->short_url) }}" target="_blank">
                                {{ url($url->short_url) }}
                            </a>
                        </td>

                        <td>{{ $url->clicks }}</td>
                        @if (auth()->user()->role === 'superadmin')

                            <td>{{ $url->user->companyname }}</td>
                        @endif

                        <td>{{ $url->user->name }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            No URLs found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection