<div class="main-sidebar sidebar-style-2">
  <aside id="sidebar-wrapper">

    <!-- Brand -->
    <div class="sidebar-brand">
      <a href="{{ route('dashboard') }}">Guna Cipta</a>
    </div>
    <div class="sidebar-brand sidebar-brand-sm">
      <a href="{{ route('dashboard') }}">GC</a>
    </div>

    <!-- Menu -->
    <ul class="sidebar-menu">

      <!-- Dashboard -->
      <li class="menu-header">Dashboard</li>
      <li class="nav-item">
        <a href="{{ route('dashboard') }}" class="nav-link">
          <i class="fas fa-rocket"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <!-- Dropdown Manajemen -->
      <li class="menu-header">Manajemen</li>

      <li class="nav-item dropdown">
        <a href="#" class="nav-link has-dropdown" data-toggle="dropdown">
          <i class="fas fa-cogs"></i>
          <span>Manajemen & Pengaturan</span>
        </a>

        <ul class="dropdown-menu">

          <!-- Manajemen Konten -->
          <li>
            <a class="nav-link" href="{{ route('dashboard.admin') }}">
              <i class="fas fa-user-shield"></i> Admin
            </a>
          </li>

          <li>
            <a class="nav-link" href="{{ route('dashboard.blog') }}">
              <i class="fas fa-newspaper"></i> Blog
            </a>
          </li>

          <li>
            <a class="nav-link" href="{{ route('dashboard.event') }}">
              <i class="fas fa-calendar-alt"></i> Event
            </a>
          </li>

          <li class="dropdown-divider"></li>

          <!-- Media -->
          <li>
            <a class="nav-link" href="{{ route('dashboard.galleryfoto') }}">
              <i class="fas fa-images"></i> Gallery Foto
            </a>
          </li>

          <li>
            <a class="nav-link" href="{{ route('dashboard.video') }}">
              <i class="fas fa-video"></i> Video Gallery
            </a>
          </li>

          <li class="dropdown-divider"></li>

          <!-- Pengaturan -->
          <li>
            <a class="nav-link" href="{{ route('dashboard.sosmed') }}">
              <i class="fas fa-share-alt"></i> Sosial Media
            </a>
          </li>

          <li>
            <a class="nav-link" href="{{ route('dashboard.linkterkait') }}">
              <i class="fas fa-link"></i> Link Terkait
            </a>
          </li>

        </ul>
      </li>

      <!-- Data Siswa -->
      <li class="menu-header">Data Siswa</li>

      <li class="nav-item {{ request()->routeIs('ppdb.*') ? 'active' : '' }}">
          <a href="{{ route('ppdb.admin.index') }}" class="nav-link">
              <i class="fas fa-user-graduate"></i>
              <span>Data PPDB</span>
          </a>
      </li>

    </ul>
  </aside>
</div>
