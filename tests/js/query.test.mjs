import assert from 'node:assert/strict';
import test from 'node:test';
import { buildRequestUrl, normalizeFilters } from '../../assets/query.js';

test('normalizes portal filter input', () => {
  assert.deepEqual(
    normalizeFilters({
      topic: ' Accessibility & Updates ',
      search: '  Keyboard   navigation ',
      page: 0,
      perPage: 99,
    }),
    {
      topic: 'accessibility-updates',
      search: 'Keyboard navigation',
      page: 1,
      perPage: 24,
    },
  );
});

test('builds a relative REST request with encoded filters', () => {
  assert.equal(
    buildRequestUrl('/wp-json/content-portal/v1/resources', {
      topic: 'how-to',
      search: 'Keyboard navigation',
      page: 2,
      perPage: 9,
    }),
    '/wp-json/content-portal/v1/resources?topic=how-to&search=Keyboard+navigation&page=2&per_page=9',
  );
});

test('preserves an absolute endpoint', () => {
  assert.equal(
    buildRequestUrl('https://example.test/resources', {
      page: 1,
      perPage: 6,
    }),
    'https://example.test/resources?page=1&per_page=6',
  );
});
