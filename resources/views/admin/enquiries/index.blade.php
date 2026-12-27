<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('partials.theme-init')
    <title>Enquiries | BASSIPROG Admin</title>
    <link rel="stylesheet" href="{{ asset('assets/styles.css') }}" />
    <script src="{{ asset('assets/admin.js') }}" defer></script>
  </head>
  <body class="admin-page">
    <div class="admin-shell">
      @include('admin.partials.sidebar', ['activePage' => 'enquiries'])
      <div class="admin-main">
        @include('admin.partials.topbar')
        <main class="admin-main-content">
          <div class="container">
            <div class="admin-heading">
              <div><p class="eyebrow eyebrow-dark">Contact form</p><h1>Project enquiries</h1></div>
              <a class="button button-secondary" href="{{ route('admin.projects.index') }}">Manage projects</a>
            </div>
            @if (session('success'))
              <p class="form-status" role="status">{{ session('success') }}</p>
            @endif
            <div class="admin-stats" aria-label="Workspace overview">
              <article><span>Total enquiries</span><strong>{{ $dashboardCounts['enquiries'] }}</strong></article>
              <article><span>New enquiries</span><strong>{{ $statusCounts['new'] }}</strong></article>
              <article><span>Published projects</span><strong>{{ $dashboardCounts['published_projects'] }}</strong></article>
              <article><span>Total projects</span><strong>{{ $dashboardCounts['projects'] }}</strong></article>
            </div>
            <div class="admin-table-wrap">
              <table class="admin-table">
                <thead><tr><th>Received</th><th>Contact</th><th>Service</th><th>Workflow</th><th>Message</th></tr></thead>
                <tbody>
                  @forelse ($enquiries as $enquiry)
                    <tr>
                      <td>{{ $enquiry->created_at->format('M j, Y H:i') }}</td>
                      <td><strong>{{ $enquiry->name }}</strong><small>{{ $enquiry->company ?: 'No company' }}</small><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></td>
                      <td>{{ $enquiry->service ?: 'Not specified' }}</td>
                      <td>
                        <form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}" class="enquiry-workflow">
                          @csrf
                          @method('PATCH')
                          <label>
                            <span>Status</span>
                            <select name="status" aria-label="Enquiry status">
                              <option value="new" @selected($enquiry->status === 'new')>New</option>
                              <option value="in_progress" @selected($enquiry->status === 'in_progress')>In progress</option>
                              <option value="follow_up" @selected($enquiry->status === 'follow_up')>Follow up</option>
                              <option value="closed" @selected($enquiry->status === 'closed')>Closed</option>
                            </select>
                          </label>
                          <label>
                            <span>Assignee</span>
                            <select name="assigned_to" aria-label="Enquiry assignee">
                              <option value="">Unassigned</option>
                              @foreach ($administrators as $administrator)
                                <option value="{{ $administrator->id }}" @selected($enquiry->assigned_to === $administrator->id)>{{ $administrator->name }}</option>
                              @endforeach
                            </select>
                          </label>
                          <label>
                            <span>Follow-up</span>
                            <input type="datetime-local" name="follow_up_at" value="{{ $enquiry->follow_up_at?->format('Y-m-d\TH:i') }}" />
                          </label>
                          <label>
                            <span>Internal note</span>
                            <textarea name="internal_notes" rows="2" maxlength="5000" placeholder="Private follow-up note">{{ $enquiry->internal_notes }}</textarea>
                          </label>
                          <button type="submit" class="button button-primary">Save</button>
                        </form>
                      </td>
                      <td class="enquiry-message">{{ $enquiry->message }}</td>
                    </tr>
                  @empty
                    <tr><td colspan="5">No enquiries received yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
            {{ $enquiries->links() }}
          </div>
        </main>
      </div>
    </div>
  </body>
</html>
