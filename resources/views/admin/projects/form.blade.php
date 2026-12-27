<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('partials.theme-init')
    <title>{{ $project->exists ? 'Edit' : 'Add' }} Project | BASSIPROG Admin</title>
    <link rel="stylesheet" href="{{ asset('assets/styles.css') }}" />
    <script src="{{ asset('assets/admin.js') }}" defer></script>
  </head>
  <body class="admin-page">
    <div class="admin-shell">
      @include('admin.partials.sidebar', ['activePage' => 'projects'])
      <div class="admin-main">
        @include('admin.partials.topbar')
        <main class="admin-main-content">
          <div class="container admin-form-wrap">
            <a href="{{ route('admin.projects.index') }}">← Back to projects</a>
            <h1>{{ $project->exists ? 'Edit project' : 'Add project' }}</h1>
            <p>Use verified project facts and confirm publication permission before making a case study public.</p>
            @if ($errors->any())
              <div class="form-errors" role="alert"><p>Please review the highlighted fields.</p></div>
            @endif
            <form
              method="POST"
              action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
              enctype="multipart/form-data"
              class="admin-project-form"
              data-project-preview-form
              data-current-image="{{ $project->image_url ?? '' }}"
            >
              @csrf
              @if ($project->exists)
                @method('PUT')
              @endif
              <div class="field-row">
                <label>
                  <span>Project title</span>
                  <input name="title" value="{{ old('title', $project->title) }}" maxlength="180" required />
                  @error('title') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label>
                  <span>URL slug</span>
                  <input name="slug" value="{{ old('slug', $project->slug) }}" maxlength="200" required />
                  @error('slug') <span class="field-error">{{ $message }}</span> @enderror
                </label>
              </div>
              <div class="field-row">
                <label>
                  <span>Category</span>
                  <select name="category" required>
                    <option value="">Select a category</option>
                    @foreach ($categories as $category)
                      <option value="{{ $category }}" @selected(old('category', $project->category) === $category)>{{ $category }}</option>
                    @endforeach
                  </select>
                  @error('category') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label>
                  <span>Industry</span>
                  <input name="industry" value="{{ old('industry', $project->industry) }}" maxlength="120" />
                  @error('industry') <span class="field-error">{{ $message }}</span> @enderror
                </label>
              </div>
              <label>
                <span>Short overview</span>
                <textarea name="summary" rows="2" maxlength="300" required>{{ old('summary', $project->summary) }}</textarea>
                @error('summary') <span class="field-error">{{ $message }}</span> @enderror
              </label>
              <label>
                <span>Business challenge</span>
                <textarea name="challenge" rows="4" maxlength="5000" required>{{ old('challenge', $project->challenge) }}</textarea>
                @error('challenge') <span class="field-error">{{ $message }}</span> @enderror
              </label>
              <label>
                <span>Proposed solution</span>
                <textarea name="solution" rows="4" maxlength="5000" required>{{ old('solution', $project->solution) }}</textarea>
                @error('solution') <span class="field-error">{{ $message }}</span> @enderror
              </label>
              <label>
                <span>Development process</span>
                <textarea name="process" rows="4" maxlength="5000" required>{{ old('process', $project->process) }}</textarea>
                @error('process') <span class="field-error">{{ $message }}</span> @enderror
              </label>
              <label>
                <span>Technologies (comma separated)</span>
                <input name="technologies" value="{{ old('technologies', $project->technologies) }}" maxlength="1000" required />
                @error('technologies') <span class="field-error">{{ $message }}</span> @enderror
              </label>
              <label>
                <span>Verified results (optional)</span>
                <textarea name="results" rows="3" maxlength="5000">{{ old('results', $project->results) }}</textarea>
                @error('results') <span class="field-error">{{ $message }}</span> @enderror
              </label>
              <div class="field-row">
                <label>
                  <span>Live project URL (optional)</span>
                  <input type="url" name="live_url" value="{{ old('live_url', $project->live_url) }}" maxlength="2048" placeholder="https://example.com" />
                  @error('live_url') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label>
                  <span>Project status (optional)</span>
                  <select name="project_status">
                    <option value="">Not specified</option>
                    @foreach (['Live', 'Completed', 'In Development'] as $status)
                      <option value="{{ $status }}" @selected(old('project_status', $project->project_status) === $status)>{{ $status }}</option>
                    @endforeach
                  </select>
                  @error('project_status') <span class="field-error">{{ $message }}</span> @enderror
                </label>
              </div>
              <div class="field-row">
                <label>
                  <span>Display order</span>
                  <input type="number" name="display_order" value="{{ old('display_order', $project->display_order ?? 0) }}" min="0" max="10000" />
                  <small>Lower numbers appear first among projects with the same featured status.</small>
                  @error('display_order') <span class="field-error">{{ $message }}</span> @enderror
                </label>
                <label class="checkbox-label admin-featured-control">
                  <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured)) />
                  <span>Feature this project at the top of the portfolio</span>
                </label>
              </div>
              <label>
                <span>Cover image (JPG, PNG, or WebP; up to 5 MB and 3000 × 3000 px; optimized to WebP)</span>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" />
                @error('image') <span class="field-error">{{ $message }}</span> @enderror
              </label>
              @if ($project->image_path)
                <img class="admin-image-preview" src="{{ $project->image_url }}" alt="Current project cover image" />
                <label class="checkbox-label">
                  <input type="checkbox" name="remove_image" value="1" />
                  <span>Remove current image</span>
                </label>
              @endif
              <label>
                <span>Project gallery (up to 8 images; each up to 5 MB and 3000 × 3000 px)</span>
                <input type="file" name="gallery_images[]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple />
                <small>New images are added to the gallery. Selected files are optimized to WebP.</small>
                @error('gallery_images') <span class="field-error">{{ $message }}</span> @enderror
                @error('gallery_images.*') <span class="field-error">{{ $message }}</span> @enderror
              </label>
              @if ($project->gallery_images)
                <div class="admin-gallery-grid">
                  @foreach ($project->gallery_images as $galleryImage)
                    <label class="admin-gallery-image">
                      <img src="{{ asset('storage/'.$galleryImage) }}" alt="Current project gallery image {{ $loop->iteration }}" />
                      <span class="checkbox-label">
                        <input
                          type="checkbox"
                          name="remove_gallery_images[]"
                          value="{{ $galleryImage }}"
                          data-gallery-remove
                          data-gallery-preview-url="{{ asset('storage/'.$galleryImage) }}"
                        />
                        <span>Remove image {{ $loop->iteration }}</span>
                      </span>
                    </label>
                  @endforeach
                </div>
              @endif
              @error('remove_gallery_images') <span class="field-error">{{ $message }}</span> @enderror
              <label class="checkbox-label">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published)) />
                <span>Publish this case study (confirm publication permission first)</span>
              </label>
              @error('is_published') <span class="field-error">{{ $message }}</span> @enderror
              <div class="admin-form-actions">
                <button
                  class="button button-secondary"
                  type="button"
                  data-project-preview-toggle
                  aria-controls="admin-project-preview"
                  aria-expanded="false"
                >
                  Preview case study
                </button>
                <button class="button button-primary" type="submit">{{ $project->exists ? 'Save changes' : 'Create project' }}</button>
                <a href="{{ route('admin.projects.index') }}">Cancel</a>
              </div>
            </form>
            <section
              class="admin-project-preview"
              id="admin-project-preview"
              data-project-preview
              aria-labelledby="admin-project-preview-heading"
              tabindex="-1"
              hidden
            >
              <div class="admin-project-preview-toolbar">
                <div>
                  <h2 id="admin-project-preview-heading">Case study preview</h2>
                  <p>Preview only. This will not save or publish the project.</p>
                </div>
                <button class="text-button admin-project-preview-close" type="button" data-project-preview-close>
                  Close preview
                </button>
              </div>
              <div class="page-hero admin-project-preview-hero">
                <div class="container narrow">
                  <p class="eyebrow eyebrow-dark" data-preview-category>Project category</p>
                  <h2 data-preview-title>Project title</h2>
                  <p data-preview-summary>Project overview will appear here.</p>
                  <div class="case-study-hero-meta">
                    <span class="portfolio-status-badge" data-preview-status hidden></span>
                    <span class="portfolio-featured-badge" data-preview-featured hidden>Featured project</span>
                  </div>
                  <a
                    class="button button-primary"
                    data-preview-live-link
                    href="#"
                    target="_blank"
                    rel="noopener noreferrer"
                    hidden
                  >View live project</a>
                </div>
              </div>
              <div class="case-study-image admin-project-preview-image" data-preview-image-wrapper hidden>
                <div class="container">
                  <img data-preview-image alt="" />
                </div>
              </div>
              <section class="section case-study-gallery-section" data-preview-gallery-section hidden>
                <div class="container">
                  <h2>Project gallery</h2>
                  <div class="case-study-gallery" data-preview-gallery></div>
                </div>
              </section>
              <section class="section admin-project-preview-section">
                <div class="container case-study-content">
                  <article class="info-card">
                    <h2>Business challenge</h2>
                    <p class="case-study-copy" data-preview-challenge>Add the business challenge to see it here.</p>
                  </article>
                  <article class="info-card">
                    <h2>Proposed solution</h2>
                    <p class="case-study-copy" data-preview-solution>Add the proposed solution to see it here.</p>
                  </article>
                  <article class="info-card">
                    <h2>Development process</h2>
                    <p class="case-study-copy" data-preview-process>Add the development process to see it here.</p>
                  </article>
                  <article class="info-card">
                    <h2>Technologies used</h2>
                    <div class="technology-tags" data-preview-technologies></div>
                    <p class="admin-preview-placeholder" data-preview-technologies-empty>Technologies will appear here.</p>
                  </article>
                  <article class="info-card" data-preview-results-section hidden>
                    <h2>Verified results</h2>
                    <p class="case-study-copy" data-preview-results></p>
                  </article>
                </div>
              </section>
            </section>
          </div>
        </main>
      </div>
    </div>
  </body>
</html>
