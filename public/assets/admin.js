(() => {
  const passwordToggle = document.querySelector('[data-password-toggle]');
  const passwordInput = document.querySelector('#admin-login-password');

  if (passwordToggle && passwordInput) {
    passwordToggle.addEventListener('click', () => {
      const isPasswordVisible = passwordInput.type === 'text';

      passwordInput.type = isPasswordVisible ? 'password' : 'text';
      passwordToggle.textContent = isPasswordVisible ? 'Show' : 'Hide';
      passwordToggle.setAttribute('aria-label', isPasswordVisible ? 'Show password' : 'Hide password');
      passwordToggle.setAttribute('aria-pressed', String(!isPasswordVisible));
    });
  }

  const previewForm = document.querySelector('[data-project-preview-form]');

  if (previewForm) {
    const preview = document.querySelector('[data-project-preview]');
    const previewToggle = document.querySelector('[data-project-preview-toggle]');
    const previewClose = document.querySelector('[data-project-preview-close]');
    const imageInput = previewForm.querySelector('[name="image"]');
    const galleryInput = previewForm.querySelector('[name="gallery_images[]"]');
    const removeImageInput = previewForm.querySelector('[name="remove_image"]');
    let previewFile = null;
    let previewFileUrl = '';
    const galleryFileUrls = new Map();

    if (preview && previewToggle && previewClose && imageInput) {
      const fieldValue = (name) => {
        const field = previewForm.querySelector(`[name="${name}"]`);

        return field ? field.value.trim() : '';
      };

      const updatePreview = () => {
        const category = fieldValue('category') || 'Project category';
        const industry = fieldValue('industry');

        preview.querySelector('[data-preview-category]').textContent = industry
          ? `${category} · ${industry}`
          : category;
        preview.querySelector('[data-preview-title]').textContent = fieldValue('title') || 'Project title';
        preview.querySelector('[data-preview-summary]').textContent =
          fieldValue('summary') || 'Project overview will appear here.';
        preview.querySelector('[data-preview-challenge]').textContent =
          fieldValue('challenge') || 'Add the business challenge to see it here.';
        preview.querySelector('[data-preview-solution]').textContent =
          fieldValue('solution') || 'Add the proposed solution to see it here.';
        preview.querySelector('[data-preview-process]').textContent =
          fieldValue('process') || 'Add the development process to see it here.';

        const statusInput = previewForm.querySelector('[name="project_status"]');
        const previewStatus = preview.querySelector('[data-preview-status]');
        previewStatus.textContent = statusInput ? statusInput.value : '';
        previewStatus.hidden = previewStatus.textContent.length === 0;
        preview.querySelector('[data-preview-featured]').hidden =
          !previewForm.querySelector('[name="is_featured"]')?.checked;

        const liveLink = preview.querySelector('[data-preview-live-link]');
        const liveUrl = fieldValue('live_url');
        let safeLiveUrl = '';

        if (liveUrl) {
          try {
            const parsedUrl = new URL(liveUrl);

            if (parsedUrl.protocol === 'https:' || parsedUrl.protocol === 'http:') {
              safeLiveUrl = parsedUrl.href;
            }
          } catch {
            safeLiveUrl = '';
          }
        }

        liveLink.hidden = safeLiveUrl.length === 0;

        if (safeLiveUrl) {
          liveLink.href = safeLiveUrl;
        } else {
          liveLink.removeAttribute('href');
        }

        const technologies = fieldValue('technologies')
          .split(',')
          .map((technology) => technology.trim())
          .filter(Boolean);
        const technologyTags = preview.querySelector('[data-preview-technologies]');
        technologyTags.replaceChildren();

        technologies.forEach((technology) => {
          const tag = document.createElement('span');
          tag.textContent = technology;
          technologyTags.append(tag);
        });

        preview.querySelector('[data-preview-technologies-empty]').hidden = technologies.length > 0;

        const results = fieldValue('results');
        const resultsSection = preview.querySelector('[data-preview-results-section]');
        resultsSection.hidden = results.length === 0;
        preview.querySelector('[data-preview-results]').textContent = results;

        const selectedFile = imageInput.files[0];
        let imageUrl = '';

        if (selectedFile) {
          if (selectedFile.type.startsWith('image/')) {
            if (selectedFile !== previewFile) {
              if (previewFileUrl) {
                URL.revokeObjectURL(previewFileUrl);
              }

              previewFile = selectedFile;
              previewFileUrl = URL.createObjectURL(selectedFile);
            }

            imageUrl = previewFileUrl;
          }
        } else {
          if (previewFileUrl) {
            URL.revokeObjectURL(previewFileUrl);
            previewFile = null;
            previewFileUrl = '';
          }

          if (!removeImageInput || !removeImageInput.checked) {
            imageUrl = previewForm.dataset.currentImage || '';
          }
        }

        const imageWrapper = preview.querySelector('[data-preview-image-wrapper]');
        const image = preview.querySelector('[data-preview-image]');
        imageWrapper.hidden = imageUrl.length === 0;

        if (imageUrl) {
          image.src = imageUrl;
          image.alt = `${fieldValue('title') || 'Project'} project interface`;
        } else {
          image.removeAttribute('src');
          image.alt = '';
        }

        const selectedGalleryFiles = galleryInput ? Array.from(galleryInput.files) : [];

        for (const [file, url] of galleryFileUrls) {
          if (!selectedGalleryFiles.includes(file)) {
            URL.revokeObjectURL(url);
            galleryFileUrls.delete(file);
          }
        }

        const existingGalleryUrls = Array.from(previewForm.querySelectorAll('[data-gallery-remove]:not(:checked)'))
          .map((input) => input.dataset.galleryPreviewUrl)
          .filter(Boolean);
        const uploadedGalleryUrls = selectedGalleryFiles
          .filter((file) => file.type.startsWith('image/'))
          .map((file) => {
            if (!galleryFileUrls.has(file)) {
              galleryFileUrls.set(file, URL.createObjectURL(file));
            }

            return galleryFileUrls.get(file);
          });
        const galleryUrls = [...existingGalleryUrls, ...uploadedGalleryUrls].slice(0, 8);
        const gallerySection = preview.querySelector('[data-preview-gallery-section]');
        const gallery = preview.querySelector('[data-preview-gallery]');
        gallerySection.hidden = galleryUrls.length === 0;
        gallery.replaceChildren();

        galleryUrls.forEach((url, index) => {
          const figure = document.createElement('figure');
          const galleryImage = document.createElement('img');
          galleryImage.src = url;
          galleryImage.alt = `${fieldValue('title') || 'Project'} gallery preview ${index + 1}`;
          figure.append(galleryImage);
          gallery.append(figure);
        });
      };

      const closePreview = () => {
        preview.hidden = true;
        previewToggle.setAttribute('aria-expanded', 'false');
        previewToggle.focus();
      };

      previewToggle.addEventListener('click', () => {
        updatePreview();
        preview.hidden = false;
        previewToggle.setAttribute('aria-expanded', 'true');
        preview.focus();
      });

      previewClose.addEventListener('click', closePreview);

      preview.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
          closePreview();
        }
      });

      previewForm.addEventListener('input', () => {
        if (!preview.hidden) {
          updatePreview();
        }
      });

      previewForm.addEventListener('change', () => {
        if (!preview.hidden) {
          updatePreview();
        }
      });
    }
  }

  const sidebar = document.querySelector('[data-admin-sidebar]');
  const toggle = document.querySelector('[data-admin-sidebar-toggle]');
  const closeButton = document.querySelector('[data-admin-sidebar-close]');
  const mobileViewport = window.matchMedia('(max-width: 980px)');

  if (!sidebar || !toggle || !closeButton) {
    return;
  }

  const setSidebarOpen = (isOpen) => {
    const shouldOpen = isOpen && mobileViewport.matches;

    document.body.classList.toggle('admin-sidebar-open', shouldOpen);
    toggle.setAttribute('aria-expanded', String(shouldOpen));
    toggle.setAttribute('aria-label', shouldOpen ? 'Close admin navigation' : 'Open admin navigation');

    if (shouldOpen) {
      const firstLink = sidebar.querySelector('.admin-sidebar-nav a');

      if (firstLink) {
        firstLink.focus();
      }

      return;
    }

    toggle.focus();
  };

  toggle.addEventListener('click', () => {
    setSidebarOpen(!document.body.classList.contains('admin-sidebar-open'));
  });

  closeButton.addEventListener('click', () => setSidebarOpen(false));

  sidebar.addEventListener('click', (event) => {
    if (mobileViewport.matches && event.target instanceof Element && event.target.closest('a, button')) {
      setSidebarOpen(false);
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && document.body.classList.contains('admin-sidebar-open')) {
      setSidebarOpen(false);
    }
  });

  const resetSidebar = () => {
    if (!mobileViewport.matches) {
      document.body.classList.remove('admin-sidebar-open');
      toggle.setAttribute('aria-expanded', 'false');
      toggle.setAttribute('aria-label', 'Open admin navigation');
    }
  };

  if (typeof mobileViewport.addEventListener === 'function') {
    mobileViewport.addEventListener('change', resetSidebar);
  } else {
    mobileViewport.addListener(resetSidebar);
  }
})();
