<style>
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 16px;
        background: #fff;
        border-bottom: 2px solid orange;
    }

    .left {
        display: flex;
        align-items: center;
    }

    .logo-box {
        border: 2px solid orange;
        padding: 4px 8px;
        margin-right: 10px;
        font-weight: bold;
        color: orange;
    }

    .navbar {
        display: flex;
        gap: 20px;
        margin-left: 20px;
    }

    .nav-link {
        text-decoration: none;
        font-size: 14px;
        color: #000;
        padding-bottom: 2px;
    }

    .nav-link:hover {
        color: #0057ff;
    }

    .nav-link.active {
        font-weight: 600;
        border-bottom: 2px solid #0057ff;
    }

    .logout {
        text-decoration: none;
        font-size: 14px;
        color: #000;
    }

    .user-area {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .user-info {
        text-align: right;
        line-height: 1.1;
    }

    .user-name {
        font-size: 13px;
        font-weight: 600;
    }

    .user-role {
        font-size: 11px;
        color: #555;
    }
</style>

<div class="header">
    <div class="left">
        <span class="logo-box">&gt;URL&lt;</span>

        <nav class="navbar">
            <a href="{{ route('dashboard') }}" class="nav-link">
                Dashboard
            </a>
            @if (auth()->user()->role === 'superadmin')
                <a href="{{ route('companies.index') }}" class="nav-link">
                    Company
                </a>
            @endif
            @if (auth()->user()->role!=='member')
            <a href="{{ route('usersview') }}" class="nav-link">
                Users
            </a>
            @endif
            @if (auth()->user()->role !== 'superadmin')
                <a href="{{ route('urlgen') }}" class="nav-link">
                    Generate URL
                </a>

            @endif
        </nav>
    </div>

    <div class="right user-area">
        <div class="user-info">
            <span class="user-name">{{ auth()->user()->name }}</span>
            <span class="user-role">({{ auth()->user()->role }})</span>
        </div>
        <a href="{{ route('logout') }}" class="logout">Logout →</a>
    </div>

</div>