import assert from 'node:assert/strict';
import test from 'node:test';
import { buildTrackingEvent, pushTrackingEvent } from '../../assets/tracking.js';

test('builds an allowlisted analytics event', () => {
  assert.deepEqual(
    buildTrackingEvent('content_portal_filter_applied', {
      topic: 'legal-ai',
      has_search: true,
      per_page: 9,
      nested: { ignored: true },
      'invalid-key': 'ignored',
    }),
    {
      event: 'content_portal_filter_applied',
      component: 'content_portal',
      topic: 'legal-ai',
      has_search: true,
      per_page: 9,
    },
  );
});

test('rejects analytics events outside the component namespace', () => {
  assert.throws(
    () => buildTrackingEvent('purchase', { value: 100 }),
    /content_portal_/,
  );
});

test('pushes events to an existing dataLayer', () => {
  const target = { dataLayer: [{ event: 'gtm.js' }] };
  const event = pushTrackingEvent('content_portal_results_loaded', { total_results: 12 }, target);

  assert.equal(target.dataLayer.length, 2);
  assert.deepEqual(target.dataLayer[1], event);
});

test('creates a dataLayer when one is not present', () => {
  const target = {};
  pushTrackingEvent('content_portal_form_loaded', {}, target);

  assert.deepEqual(target.dataLayer, [
    {
      event: 'content_portal_form_loaded',
      component: 'content_portal',
    },
  ]);
});
