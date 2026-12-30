(() => {
  const bulk = document.getElementById('askme-bulk');
  const progress = document.getElementById('askme-progress');
  const buttons = [...document.querySelectorAll('.askme-run')];
  async function run(list) {
    if (!list.length) { progress.textContent = 'All entries are current or manual.'; return; }
    if (list.length > 1 && !confirm('Generate summaries for ' + list.length + ' posts using OpenAI credits?')) return;
    [bulk,...buttons].forEach(b => b.disabled = true);
    let done = 0, pending = 0;
    for (const button of list) {
      const row = button.closest('tr');
      const status = button.previousElementSibling;
      progress.textContent = 'Processing ' + (++done) + ' of ' + list.length;
      status.textContent = 'Generating…';
      button.nextElementSibling.textContent = '';
      try {
        const body = new URLSearchParams({action:'goat_askme_generate_summary',nonce:askmeCatalogue.nonce,id:button.dataset.id});
        const response = await fetch(ajaxurl,{method:'POST',body});
        const result = await response.json();
        if (!result.success) throw new Error();
        const data = result.data;
        status.textContent = data.status;
        if (['Generated','Current','Manual'].includes(data.status)) {
          row.cells[1].textContent = data.value;
          button.hidden = true;
        } else pending++;
      } catch {
        status.textContent = 'Request failed. Refresh and retry.';
        pending++;
      }
    }
    progress.textContent = done + ' processed, ' + pending + ' need attention.';
    [bulk,...buttons].forEach(b => b.disabled = false);
  }
  buttons.forEach(b => b.onclick = () => run([b]));
  bulk.onclick = () => run(buttons.filter(b => !b.hidden));
})();
