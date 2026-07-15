import { buildRequestUrl, normalizeFilters } from './query.js';

function createResourceCard(resource) {
  const item = document.createElement('li');
  item.className = 'content-portal__card';

  const link = document.createElement('a');
  link.className = 'content-portal__link';
  link.href = resource.url;
  link.textContent = resource.title;
  item.append(link);

  if (resource.label) {
    const label = document.createElement('span');
    label.className = 'content-portal__label';
    label.textContent = resource.label;
    item.append(label);
  }

  if (resource.summary) {
    const summary = document.createElement('p');
    summary.className = 'content-portal__summary';
    summary.textContent = resource.summary;
    item.append(summary);
  }

  if (Array.isArray(resource.topics) && resource.topics.length > 0) {
    const topics = document.createElement('p');
    topics.className = 'content-portal__topics';
    topics.textContent = resource.topics.join(' · ');
    item.append(topics);
  }

  return item;
}

function setStatus(status, message, isError = false) {
  status.textContent = message;
  status.classList.toggle('content-portal__status--error', isError);
}

async function loadResources(portal, filters) {
  const grid = portal.querySelector('[data-portal-results]');
  const status = portal.querySelector('[data-portal-status]');
  const requestUrl = buildRequestUrl(portal.dataset.endpoint, filters);

  setStatus(status, 'Loading resources…');
  grid.replaceChildren();

  try {
    const response = await fetch(requestUrl, {
      headers: { Accept: 'application/json' },
    });

    if (!response.ok) {
      throw new Error('The resource library could not be loaded.');
    }

    const payload = await response.json();
    const resources = Array.isArray(payload.resources) ? payload.resources : [];
    const total = Number(payload.total) || 0;

    if (resources.length === 0) {
      setStatus(status, 'No resources matched those filters.');
      return;
    }

    const fragment = document.createDocumentFragment();
    resources.forEach((resource) => fragment.append(createResourceCard(resource)));
    grid.append(fragment);

    const noun = total === 1 ? 'resource' : 'resources';
    setStatus(status, String(total) + ' ' + noun + ' available.');
  } catch (error) {
    setStatus(
      status,
      error instanceof Error ? error.message : 'The resource library could not be loaded.',
      true,
    );
  }
}

function mountPortal(portal) {
  const form = portal.querySelector('[data-portal-form]');
  const topic = portal.querySelector('[data-portal-topic]');
  const search = portal.querySelector('[data-portal-search]');
  const perPage = Number(portal.dataset.perPage) || 9;

  const submit = () =>
    loadResources(
      portal,
      normalizeFilters({
        topic: topic.value,
        search: search.value,
        page: 1,
        perPage,
      }),
    );

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    submit();
  });

  topic.addEventListener('change', submit);
  submit();
}

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-content-portal]').forEach(mountPortal);
});
