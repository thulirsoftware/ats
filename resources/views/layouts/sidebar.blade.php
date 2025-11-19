<aside>
    <ul class="sidebar-menu">
        <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}">
                <i class="fa fa-tachometer-alt"></i> Dashboard
            </a>
        </li>

        @if(Auth::user()->hasPermission('Roles'))
            <li class="{{ request()->routeIs('roles.*') ? 'active' : '' }}">
                <a href="{{ route('roles.index') }}">
                    <i class="fa fa-user-shield"></i> Roles
                </a>
            </li>
        @endif
        

        @if(Auth::user()->hasPermission('Add User'))
            <li class="{{ request()->routeIs('users.*') ? 'active' : '' }}"> 
                <a href="{{ route('users.index') }}">
                    <i class="fa fa-user-plus"></i> Add User
                </a>
            </li>
        @endif

        @if(Auth::user()->hasPermission('Candidates'))
            <li class="{{ request()->routeIs('candidates.*') ? 'active' : '' }}">
                <a href="{{ route('candidates.index') }}">
                    <i class="fa fa-file-alt"></i> Candidates
                </a>
            </li>
        @endif

        @if(Auth::user()->hasPermission('Jobs'))
            <li class="{{ request()->routeIs('jobs.*') ? 'active' : '' }}">
                <a href="{{ route('jobs.index') }}">
                    <i class="fa fa-file-alt"></i> Jobs
                </a>
            </li>
        @endif
        @if(Auth::user()->hasPermission('Interview Rounds'))
            <li class="{{ request()->routeIs('interview_rounds.*') ? 'active' : '' }}">
                <a href="{{ route('interview_rounds.index') }}">
                    <i class="fa fa-chart-line"></i> Interview Rounds
                </a>
            </li>
        @endif

        @if(Auth::user()->hasPermission('Reports'))
            <li>
                <a href="">
                    <i class="fa fa-users"></i> Reports
                </a>
            </li>
        @endif

        @if(Auth::user()->hasPermission('Analytics'))
            <li>
                <a href="">
                    <i class="fa fa-chart-line"></i> Analytics
                </a>
            </li>
        @endif
    </ul>
</aside>
