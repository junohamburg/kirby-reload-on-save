panel.plugin('junohamburg/reload-on-save', {
  created(app) {
    if (!('BroadcastChannel' in window)) return;

    const bc = new BroadcastChannel(app.$panel.urls.site);

    const events = [
      'model.update',
      'page.create',
      'page.changeTitle',
      'page.changeSlug',
      'page.changeStatus',
      'page.sort',
      'page.changeTemplate',
      'page.duplicate',
      'page.move',
      'page.delete',
      'file.changeName',
      'file.sort',
      'file.changeTemplate',
      'file.delete',
      'site.changeTitle',
      'language.delete'
    ];

    for (const event of events) {
      app.$panel.events.on(event, () => {
        bc.postMessage('content/saved');
      });
    }
  }
});
