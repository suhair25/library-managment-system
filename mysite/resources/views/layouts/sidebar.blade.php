@php $role = auth()->user()->role; @endphp
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="bi bi-book-half"></i>
        <span>Library ERP</span>
    </div>
    <ul class="sidebar-nav">
        <li>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>

        <li class="nav-section">Catalogue</li>
        <li>
            <a href="{{ route('book.index') }}" class="{{ request()->routeIs('book.*') ? 'active' : '' }}">
                <i class="bi bi-book"></i> Books
            </a>
        </li>

        @if(auth()->user()->hasRole(['admin', 'librarian']))
        <li class="nav-section">Management</li>
        <li>
            <a href="{{ route('member.index') }}" class="{{ request()->routeIs('member.index') || request()->routeIs('member.create') || request()->routeIs('member.edit') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Members
            </a>
        </li>
        <li>
            <a href="{{ route('borrowing.index') }}" class="{{ request()->routeIs('borrowing.index') || request()->routeIs('borrowing.issue') || request()->routeIs('borrowing.returnPage') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i> Borrow & Return
            </a>
        </li>
        <li>
            <a href="{{ route('fine.index') }}" class="{{ request()->routeIs('fine.*') ? 'active' : '' }}">
                <i class="bi bi-currency-rupee"></i> Fines
            </a>
        </li>
        @endif

        @if($role === 'member')
        <li class="nav-section">My Account</li>
        <li>
            <a href="{{ route('member.history') }}" class="{{ request()->routeIs('member.history') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> My History
            </a>
        </li>
        <li>
            <a href="{{ route('borrowing.reserve') }}" class="{{ request()->routeIs('borrowing.reserve') ? 'active' : '' }}">
                <i class="bi bi-bookmark-plus"></i> Reserve Book
            </a>
        </li>
        <li>
            <a href="{{ route('fine.index') }}" class="{{ request()->routeIs('fine.*') ? 'active' : '' }}">
                <i class="bi bi-currency-rupee"></i> My Fines
            </a>
        </li>
        @endif

        @if(auth()->user()->hasRole(['admin', 'librarian']))
        <li class="nav-section">Reports</li>
        <li>
            <a href="{{ route('report.index') }}" class="{{ request()->routeIs('report.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i> Reports
            </a>
        </li>
        @endif
    </ul>
</aside>
