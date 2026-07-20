const EVENT_PREFIX = 'content_portal_';

function isScalar(value) {
  return ['string', 'number', 'boolean'].includes(typeof value);
}

export function buildTrackingEvent(name, parameters = {}) {
  if (!new RegExp(`^${EVENT_PREFIX}[a-z0-9_]+$`).test(name)) {
    throw new TypeError('Tracking event names must use the content_portal_ prefix.');
  }

  const event = {
    event: name,
    component: 'content_portal',
  };

  Object.entries(parameters).forEach(([key, value]) => {
    if (/^[a-z][a-z0-9_]*$/.test(key) && isScalar(value)) {
      event[key] = value;
    }
  });

  return event;
}

export function pushTrackingEvent(name, parameters = {}, target = globalThis) {
  if (!Array.isArray(target.dataLayer)) {
    target.dataLayer = [];
  }

  const event = buildTrackingEvent(name, parameters);
  target.dataLayer.push(event);
  return event;
}
