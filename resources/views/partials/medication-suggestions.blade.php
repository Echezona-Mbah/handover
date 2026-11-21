<script>
  document.querySelectorAll('.medication-name-input').forEach((input, index) => {
    const list = document.createElement('div');
    list.id = `medication-suggestions-${index}-${Date.now()}`;
    list.className = 'list-group medication-suggestions-dropdown';
    list.setAttribute('role', 'listbox');
    list.hidden = true;
    list.style.cssText = 'position:absolute;top:100%;left:0;right:0;z-index:1050;max-height:16rem;overflow-y:auto;';
    input.setAttribute('autocomplete', 'off');
    input.setAttribute('aria-autocomplete', 'list');
    input.setAttribute('aria-controls', list.id);
    input.parentElement.style.position = 'relative';
    input.insertAdjacentElement('afterend', list);

    let timer;
    let controller;
    const clearSuggestions = () => {
      list.replaceChildren();
      list.hidden = true;
      input.setAttribute('aria-expanded', 'false');
    };

    input.addEventListener('input', () => {
      clearTimeout(timer);
      if (controller) controller.abort();
      const query = input.value.trim();
      if (query.length < 2) {
        clearSuggestions();
        return;
      }

      timer = setTimeout(async () => {
        controller = new AbortController();
        const url = new URL(input.dataset.suggestionsUrl, window.location.origin);
        url.searchParams.set('q', query);
        try {
          const response = await fetch(url, {headers: {'Accept': 'application/json'}, signal: controller.signal});
          if (!response.ok) throw new Error('Medication suggestions could not be loaded.');
          const names = await response.json();
          if (input.value.trim() !== query) return;

          list.replaceChildren(...names.map((name) => {
            const option = document.createElement('button');
            option.type = 'button';
            option.className = 'list-group-item list-group-item-action';
            option.setAttribute('role', 'option');
            option.textContent = name;
            option.addEventListener('mousedown', (event) => event.preventDefault());
            option.addEventListener('click', () => {
              input.value = name;
              clearSuggestions();
              input.focus();
            });
            return option;
          }));
          list.hidden = names.length === 0;
          input.setAttribute('aria-expanded', String(names.length > 0));
        } catch (error) {
          if (error.name !== 'AbortError') {
            clearSuggestions();
            console.error(error);
          }
        }
      }, 200);
    });

    input.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        clearSuggestions();
      } else if (event.key === 'ArrowDown' && !list.hidden) {
        event.preventDefault();
        list.querySelector('button')?.focus();
      }
    });

    list.addEventListener('keydown', (event) => {
      const options = Array.from(list.querySelectorAll('button'));
      const currentIndex = options.indexOf(document.activeElement);
      if (event.key === 'ArrowDown' && currentIndex < options.length - 1) {
        event.preventDefault();
        options[currentIndex + 1].focus();
      } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        if (currentIndex <= 0) input.focus();
        else options[currentIndex - 1].focus();
      } else if (event.key === 'Escape') {
        clearSuggestions();
        input.focus();
      }
    });

    input.addEventListener('blur', () => {
      setTimeout(() => {
        if (!list.contains(document.activeElement)) clearSuggestions();
      }, 150);
    });
  });
</script>
