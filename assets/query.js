export function normalizeFilters(input = {}) {
  const normalizeInteger = (value, fallback, maximum) => {
    const parsed = Number.parseInt(value, 10);

    if (!Number.isFinite(parsed)) {
      return fallback;
    }

    return Math.min(Math.max(parsed, 1), maximum);
  };

  const topic = String(input.topic ?? '')
    .toLowerCase()
    .trim()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '');

  const search = String(input.search ?? '')
    .replace(/[\u0000-\u001f\u007f]+/g, ' ')
    .trim()
    .replace(/\s+/g, ' ')
    .slice(0, 80);

  return {
    topic,
    search,
    page: normalizeInteger(input.page, 1, 100),
    perPage: normalizeInteger(input.perPage, 9, 24),
  };
}

export function buildRequestUrl(endpoint, input = {}) {
  const filters = normalizeFilters(input);
  const isAbsolute = /^https?:\/\//i.test(endpoint);
  const url = new URL(
    endpoint,
    isAbsolute ? undefined : 'https://content-portal.invalid',
  );

  if (filters.topic) {
    url.searchParams.set('topic', filters.topic);
  }
  if (filters.search) {
    url.searchParams.set('search', filters.search);
  }

  url.searchParams.set('page', String(filters.page));
  url.searchParams.set('per_page', String(filters.perPage));

  return isAbsolute ? url.toString() : url.pathname + url.search;
}
