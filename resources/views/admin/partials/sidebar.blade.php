<aside class="admin-sidebar" id="admin-sidebar" data-admin-sidebar aria-label="Administrator navigation">
  <a class="admin-sidebar-brand" href="{{ route('admin.projects.index') }}" aria-label="BASSIPROG admin home">
    <img src="{{ asset('assets/images/brand/bassiprog-logo.png') }}" alt="" />
  </a>

  <div class="admin-sidebar-section">
    <p class="admin-sidebar-label">Workspace</p>
    <nav class="admin-sidebar-nav" aria-label="Admin sections">
      <a
        href="{{ route('admin.projects.index') }}"
        class="{{ $activePage === 'projects' ? 'active' : '' }}"
        @if ($activePage === 'projects') aria-current="page" @endif
      >
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none">
          <rect x="3" y="3" width="8" height="8" rx="2" stroke="currentColor" stroke-width="1.7" />
          <rect x="13" y="3" width="8" height="8" rx="2" stroke="currentColor" stroke-width="1.7" />
          <rect x="3" y="13" width="8" height="8" rx="2" stroke="currentColor" stroke-width="1.7" />
          <rect x="13" y="13" width="8" height="8" rx="2" stroke="currentColor" stroke-width="1.7" />
        </svg>
        <span>Projects</span>
      </a>
      <a
        href="{{ route('admin.enquiries.index') }}"
        class="{{ $activePage === 'enquiries' ? 'active' : '' }}"
        @if ($activePage === 'enquiries') aria-current="page" @endif
      >
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none">
          <path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H7l-4 2v-5.5a7.5 7.5 0 1 1 17-4Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
          <path d="M8 11h8m-8 3h5" stroke="currentColor" stroke-linecap="round" stroke-width="1.7" />
        </svg>
        <span>Enquiries</span>
      </a>
    </nav>
  </div>

  <div class="admin-sidebar-footer">
    <a class="admin-sidebar-utility" href="{{ route('home') }}">
      <svg aria-hidden="true" viewBox="0 0 24 24" fill="none">
        <path d="M14 4h6v6m-1-5-9 9" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
        <path d="M18 13v5a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h5" stroke="currentColor" stroke-linecap="round" stroke-width="1.7" />
      </svg>
      <span>View website</span>
    </a>
    <form method="POST" action="{{ route('admin.logout') }}">
      @csrf
      <button class="admin-sidebar-utility" type="submit">
        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none">
          <path d="M10 17l5-5-5-5m5 5H3" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
          <path d="M12 3h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
        </svg>
        <span>Sign out</span>
      </button>
    </form>
  </div>
</aside>

<button
  class="admin-sidebar-backdrop"
  type="button"
  data-admin-sidebar-close
  aria-label="Close admin navigation"
  tabindex="-1"
></button>
