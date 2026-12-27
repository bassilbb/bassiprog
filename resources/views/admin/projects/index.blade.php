<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('partials.theme-init')
    <title>Manage Projects | BASSIPROG Admin</title>
    <link rel="stylesheet" href="{{ asset('assets/styles.css') }}" />
    <script src="{{ asset('assets/admin.js') }}" defer></script>
  </head>
  <body class="admin-page">
    <div class="admin-shell">
      @include('admin.partials.sidebar', ['activePage' => 'projects'])
      <div class="admin-main">
        @include('admin.partials.topbar')
        <main class="admin-main-content">
          <div class="container">
            <div class="admin-heading">
              <div>
                <p class="eyebrow eyebrow-dark">Portfolio</p>
                <h1>Manage projects</h1>
                <p>Draft projects stay private. Publish only verified work that is approved for release.</p>
              </div>
              <a class="button button-primary" href="{{ route('admin.projects.create') }}">Add project</a>
            </div>
            @if (session('success'))
              <p class="form-status" role="status">{{ session('success') }}</p>
            @endif
            @if (session('warning'))
              <p class="form-status" role="alert">{{ session('warning') }}</p>
            @endif
            <div class="admin-table-wrap">
              <table class="admin-table">
                <thead>
                  <tr><th>Project</th><th>Category</th><th>Status</th><th>Updated</th><th>Actions</th></tr>
                </thead>
                <tbody>
                  @forelse ($projects as $project)
                    <tr>
                      <td>
                        <strong>{{ $project->title }}</strong>
                        <small>{{ $project->slug }}</small>
                        @if ($project->is_featured)
                          <small class="admin-featured-label">Featured · order {{ $project->display_order }}</small>
                        @endif
                      </td>
                      <td>{{ $project->category }}</td>
                      <td>
                        {{ $project->is_published ? 'Published' : 'Draft' }}
                        @if ($project->project_status)
                          <small>{{ $project->project_status }}</small>
                        @endif
                      </td>
                      <td>{{ $project->updated_at->format('M j, Y') }}</td>
                      <td class="table-actions">
                        <a href="{{ route('admin.projects.edit', $project) }}">Edit</a>
                        @if ($project->is_published)
                          <a href="{{ route('portfolio.show', ['project' => $project->slug]) }}" target="_blank" rel="noopener">View</a>
                        @endif
                        <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Delete this project?');">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="text-button danger-text">Delete</button>
                        </form>
                      </td>
                    </tr>
                  @empty
                    <tr><td colspan="5">No projects yet. Add a verified project to get started.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
            {{ $projects->links() }}
          </div>
        </main>
      </div>
    </div>
  </body>
</html>
