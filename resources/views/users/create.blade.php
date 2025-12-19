@extends('layouts.app')

@section('title', 'Users')

@section('content')
    <h3 class="section-title">Invite New Client</h3>

    <div class="invite-box">

        @if (session('success'))
            <div style="color: green; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('create') }}" method="post">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label>Name</label>
                    <input name="name" type="text">
                    @error('name') <div style="color:red">{{ $message }}</div> @enderror
                </div>

                @if(auth()->user()->role === 'superadmin')
                    <div class="form-group">
                        <label>Company Name</label>
                        <input name="companyname" type="text">
                    </div>
                @endif
                @if(auth()->user()->role === 'admin')
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role">
                            <option value="member">Member</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                @endif
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Email</label>
                    <input name="email" type="email">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input name="password" type="password">
                </div>
            </div>

            <button class="invite-btn">Create</button>
        </form>
    </div>
@endsection