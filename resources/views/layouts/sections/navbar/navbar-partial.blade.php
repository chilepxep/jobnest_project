@php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
@endphp

@php
$navAvatarUrl = Auth::user()?->avatar_full_url ?? asset('images/default-avatar.png');
@endphp

<!--  Brand demo (display only for navbar-full and hide on below xl) -->
@if(isset($navbarFull))

<div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-4">

    <a href="{{ route('employer.dashboard') }}" class="app-brand-link gap-2">
        <span class="app-brand-logo demo">
            @include('_partials.macros')
        </span>

        <span class="app-brand-text demo menu-text fw-bold text-heading">
            {{ config('variables.templateName') }}
        </span>
    </a>

</div>

@endif

<!-- ! Not required for layout-without-menu -->
@if(!isset($navbarHideToggle))
<div
    class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 {{ isset($contentNavbar) ?' d-xl-none ' : '' }}">
    <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
        <i class="icon-base bx bx-menu icon-md"></i>
    </a>
</div>
@endif

<div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
    <!-- Search -->
    <!-- <div class="navbar-nav align-items-center">
        <div class="nav-item d-flex align-items-center">
            <i class="icon-base bx bx-search icon-md"></i>
            <input type="text" class="form-control border-0 shadow-none ps-1 ps-sm-2" placeholder="Search..."
                aria-label="Search...">
        </div>
    </div> -->
    <!-- /Search -->
    <ul class="navbar-nav flex-row align-items-center ms-auto">
        <!-- Button -->
        <h6 class="mb-0 m-lg-3">{{auth()->user()->employer?->company?->ten_cong_ty ?? 'Nhà tuyển dụng'}}</h6>
        <!-- User -->
        <li class="nav-item navbar-dropdown dropdown-user dropdown">
            <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                <div class="avatar avatar-online">
                    <img src="{{ $navAvatarUrl }}" alt="Avatar" class="w-px-40 h-px-40 rounded-circle object-fit-cover">
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="javascript:void(0);">
                        <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <div class="avatar avatar-online">
                                    <img src="{{ $navAvatarUrl }}" alt="Avatar"
                                        class="w-px-40 h-px-40 rounded-circle object-fit-cover">
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0">{{ auth()->user()->employer?->ho_ten ?? 'HR' }}</h6>
                                <small
                                    class="text-muted">{{ auth()->user()->employer?->chuc_vu ?? 'Quản lý Nhân sự' }}</small>
                            </div>
                        </div>
                    </a>
                </li>
                <li>
                    <div class="dropdown-divider my-1"></div>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ url('/employer/profile') }}">
                        <i class="icon-base bx bx-user icon-md me-3"></i>
                        <span>Chỉnh sửa hồ sơ cá nhân</span>
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ url('/employer/packages/my-packages') }}">
                        <i class="icon-base bx bx-receipt icon-md me-3"></i>
                        <span>Đơn hàng</span>
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ url('/employer/company') }}">
                        <i class="icon-base bx bx-buildings icon-md me-3"></i>
                        <span>Thông tin công ty</span>
                    </a>
                </li>
                <li>
                    <div class="dropdown-divider my-1"></div>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="icon-base bx bx-power-off icon-md me-3"></i>
                            <span>Đăng xuất</span>
                        </button>
                    </form>
                </li>
            </ul>
        </li>
        <!--/ User -->
    </ul>
</div>