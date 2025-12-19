@extends('layouts.app')

@section('title','Dashboard')

@section('content')

    @if (session('success'))
        <div style="color: green; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('short') }}" method="POST">
        @csrf

        <div class="form-row">
            <div class="form-group">
                <label>URL</label>
                <input 
                    type="url" 
                    name="original_url" 
                    placeholder="https://example.com"
                    required
                >
            </div>

            <div class="form-group" style="align-self: flex-end;">
                <button type="submit" class="invite-btn">
                    Generate
                </button>
            </div>
        </div>
    </form>

@endsection
