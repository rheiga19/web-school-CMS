<div class="main-sidebar sidebar-style-2 gc-sidebar">
  <aside id="sidebar-wrapper">

    <!-- Brand -->
    <div class="sidebar-brand">
      <a href="{{ route('dashboard') }}" class="gc-brand">
        <img src="{{ asset('asset/img/logo.png') }}" alt="Guna Cipta">
        <span>Guna Cipta</span>
      </a>
    </div>
    <div class="sidebar-brand sidebar-brand-sm">
      <a href="{{ route('dashboard') }}">
        <img src="{{ asset('asset/img/logo.png') }}" alt="GC">
      </a>
    </div>

    {{-- User info (name + role) --}}
    @if(auth()->check())
      <div class="gc-sidebar-user">
        <div class="gc-user-avatar">
          {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div class="gc-user-info">
          <strong>{{ auth()->user()->name }}</strong>
          <span>{{ ucfirst(auth()->user()->role ?? 'user') }}</span>
        </div>
      </div>
    @endif

    <!-- Menu -->
    <ul class="sidebar-menu">

      <!-- Dashboard -->
      <li class="menu-header">Menu Utama</li>
      <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
          <i class="fas fa-th-large"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <!-- Manajemen -->
      <li class="menu-header">Konten & Pengaturan</li>

      <li class="gc-menu-section">
        <ul class="gc-direct-menu">

          <!-- Manajemen Konten -->
          <li class="gc-menu-label">Pengguna & Konten</li>
          <li class="{{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.admin') }}">
              <i class="fas fa-user-shield"></i> Admin
            </a>
          </li>

          <li class="{{ request()->routeIs('dashboard.users*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.users') }}">
              <i class="fas fa-users"></i> Users
            </a>
          </li>

          <li class="{{ request()->routeIs('dashboard.roles.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.roles.index') }}">
              <i class="fas fa-user-tag"></i> Roles
            </a>
          </li>

          <li class="{{ request()->routeIs('dashboard.blog*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.blog') }}">
              <i class="fas fa-newspaper"></i> Blog
            </a>
          </li>

          <li class="{{ request()->routeIs('dashboard.event*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.event') }}">
              <i class="fas fa-calendar-alt"></i> Event
            </a>
          </li>
          <li class="{{ request()->routeIs('dashboard.extracurriculars.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.extracurriculars.index') }}">
              <i class="fas fa-people-group"></i> Ekstrakurikuler
            </a>
          </li>

          <!-- Media -->
          <li class="gc-menu-label">Media & Publikasi</li>
          <li class="{{ request()->routeIs('dashboard.galleryfoto*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.galleryfoto') }}">
              <i class="fas fa-images"></i> Gallery Foto
            </a>
          </li>

          <li class="{{ request()->routeIs('dashboard.video*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.video') }}">
              <i class="fas fa-video"></i> Video Gallery
            </a>
          </li>

          <!-- Pengaturan -->
          <li class="gc-menu-label">Integrasi</li>
          <li class="{{ request()->routeIs('dashboard.sosmed*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.sosmed') }}">
              <i class="fas fa-share-alt"></i> Sosial Media
            </a>
          </li>

          <li class="{{ request()->routeIs('dashboard.linkterkait') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboard.linkterkait') }}">
              <i class="fas fa-link"></i> Link Terkait
            </a>
          </li>

        </ul>
      </li>

    </ul>
  </aside>
</div>
