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

        <!-- Notification -->
        <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-2">
            <a class="nav-link dropdown-toggle hide-arrow d-inline-flex align-items-center justify-content-center p-1"
                href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                title="Thông báo">
                <span class="position-relative d-inline-flex align-items-center justify-content-center">
                    <i class="icon-base bx bx-bell icon-md"></i>
                    @if (!empty($unreadNotificationsCount) && $unreadNotificationsCount > 0)
                    <span
                        class="position-absolute rounded-pill bg-danger text-white d-inline-flex align-items-center justify-content-center fw-semibold"
                        style="top: -5px; right: -6px; min-width: 18px; height: 18px; padding: 0 5px; font-size: 0.65rem; line-height: 1; border: 2px solid #fff;">
                        {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                    </span>
                    @endif
                </span>
            </a>

            <ul class="dropdown-menu dropdown-menu-end p-0" style="width: 370px; max-width: 92vw;">
                <li class="dropdown-menu-header border-bottom">
                    <div class="dropdown-header d-flex align-items-center py-3 px-3">
                        <h6 class="mb-0 me-auto fw-bold">
                            Thông báo
                            @if (!empty($unreadNotificationsCount) && $unreadNotificationsCount > 0)
                            <span class="badge bg-label-danger rounded-pill ms-1">{{ $unreadNotificationsCount }}
                                mới</span>
                            @endif
                        </h6>

                        @if (!empty($unreadNotificationsCount) && $unreadNotificationsCount > 0)
                        <form method="POST" action="{{ route('employer.notifications.read-all') }}">
                            @csrf
                            <button type="submit" class="btn btn-icon btn-sm text-heading"
                                title="Đánh dấu tất cả đã đọc">
                                <i class="icon-base bx bx-envelope-open icon-sm"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </li>

                <li class="dropdown-notifications-list" style="max-height: 360px; overflow-y: auto;">
                    <ul class="list-group list-group-flush">
                        @forelse ($recentNotifications ?? [] as $noti)
                        @php $meta = $noti->type_meta; @endphp
                        <li
                            class="list-group-item list-group-item-action px-3 py-2 {{ $noti->da_doc ? '' : 'bg-label-primary bg-opacity-10' }}">
                            <a href="{{ route('employer.notifications.open', $noti->id) }}"
                                class="d-flex align-items-start gap-3 text-decoration-none">
                                <div class="flex-shrink-0 mt-1">
                                    <span
                                        class="avatar-initial rounded-circle d-inline-flex align-items-center justify-content-center {{ $meta['bg'] }}"
                                        style="width: 38px; height: 38px;">
                                        <i class="bx {{ $meta['icon'] }} fs-5"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1 overflow-hidden">
                                    <h6 class="small mb-1 text-heading {{ $noti->da_doc ? 'fw-medium' : 'fw-bold' }}">
                                        {{ $noti->tieu_de }}
                                    </h6>
                                    @if ($noti->noi_dung)
                                    <small class="mb-1 d-block text-body text-truncate">
                                        {{ $noti->noi_dung }}
                                    </small>
                                    @endif
                                    <small class="text-muted">
                                        {{ $noti->created_at?->diffForHumans() }}
                                    </small>
                                </div>
                                @if (! $noti->da_doc)
                                <div class="flex-shrink-0 mt-2">
                                    <span class="badge badge-dot bg-primary"></span>
                                </div>
                                @endif
                            </a>
                        </li>
                        @empty
                        <li class="list-group-item text-center py-4 text-muted small">
                            <i class="bx bx-bell-off fs-2 d-block mx-auto mb-2 opacity-50"></i>
                            Chưa có thông báo nào.
                        </li>
                        @endforelse
                    </ul>
                </li>

                <li class="border-top">
                    <div class="d-grid p-2">
                        <a class="btn btn-primary btn-sm d-flex justify-content-center align-items-center"
                            href="{{ route('employer.notifications.index') }}">
                            <span>Xem tất cả thông báo</span>
                        </a>
                    </div>
                </li>
            </ul>
        </li>
        <!--/ Notification -->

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