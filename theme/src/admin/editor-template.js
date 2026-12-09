// inc/Admin/Editor.php — in Gutenberg, choosing a fields-only template (templates/*.php
// without "Editor: yes") saves the page and reloads it into the fields screen.
// Plain script, not built by Vite: it runs only in the admin.

(function (wp, config) {
  if (!wp || !wp.data || !config) return;

  const { select, subscribe, dispatch } = wp.data;
  let current = select('core/editor').getEditedPostAttribute('template');
  let reloading = false;

  subscribe(() => {
    const template = select('core/editor').getEditedPostAttribute('template');
    if (reloading || template === current) return;
    current = template;
    if (!config.fieldsOnly.includes(template)) return;

    reloading = true;
    dispatch('core/notices').createInfoNotice(config.message, { id: 'boilerplate-template', isDismissible: false });
    Promise.resolve(dispatch('core/editor').savePost()).then(() => window.location.reload());
  });
})(window.wp, window.boilerplateEditor);
