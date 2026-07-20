import { buildRequestUrl, normalizeFilters } from './query.js';
import { pushTrackingEvent } from './tracking.js';

function createResourceCard(resource, position) {
  const item = document.createElement('li');
  item.className = 'content-portal__card';

  const link = document.createElement('a');
  link.className = 'content-portal__link';
  link.href = resource.url;
  link.textContent = resource.title;
  link.addEventListener('click', () => {
    pushTrackingEvent('content_portal_resource_clicked', {
      resource_position: position,
      resource_label: String(resource.label || 'unlabeled').slice(0, 40),
    });
  });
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
    resources.forEach((resource, index) => fragment.append(createResourceCard(resource, index + 1)));
    grid.append(fragment);

    const noun = total === 1 ? 'resource' : 'resources';
    setStatus(status, String(total) + ' ' + noun + ' available.');
    pushTrackingEvent('content_portal_results_loaded', {
      result_count: resources.length,
      total_results: total,
    });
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

  const submit = (trigger) => {
    const filters = normalizeFilters({
      topic: topic.value,
      search: search.value,
      page: 1,
      perPage,
    });
    pushTrackingEvent('content_portal_filter_applied', {
      trigger,
      topic: filters.topic || 'all',
      has_search: filters.search.length > 0,
      per_page: filters.perPage,
    });
    return loadResources(portal, filters);
  };

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    submit('form_submit');
  });

  topic.addEventListener('change', () => submit('topic_change'));
  const formEmbed = portal.querySelector('[data-portal-form-embed] iframe');
  formEmbed?.addEventListener('load', () => {
    pushTrackingEvent('content_portal_form_loaded');
  });
  submit('initial_load');
}

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-content-portal]').forEach(mountPortal);
});
