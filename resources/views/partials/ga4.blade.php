@php
    $ga4MeasurementId = trim((string) config('services.ga4.measurement_id', 'G-T5Y8JWD332'));
    $hasValidGa4 = $ga4MeasurementId !== '' && ! str_contains(strtolower($ga4MeasurementId), 'undefined');
    $gtmId = trim((string) config('services.ga4.gtm_id', 'GTM-WLWCJJ7N'));
@endphp
@if($hasValidGa4)
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga4MeasurementId }}"></script>
@endif
@if($hasValidGa4 || $gtmId !== '')
<script>
  (function () {
    if (window.__bciGa4Initialized) return;
    window.__bciGa4Initialized = true;

    window.dataLayer = window.dataLayer || [];
    window.gtag = window.gtag || function () {
      if (arguments[0] === 'event') {
        var evtName = arguments[1];
        if (typeof evtName !== 'string') return;
        var normalized = evtName.trim();
        if (!normalized || normalized.toLowerCase() === 'undefined' || normalized.toLowerCase() === 'null') {
          return;
        }
      }
      window.dataLayer.push(arguments);
    };

    var recentEvents = {};
    window.bciTrackEvent = function (eventName, params) {
      if (typeof eventName !== 'string') return false;
      var cleanName = eventName.trim();
      if (!cleanName || cleanName.toLowerCase() === 'undefined' || cleanName.toLowerCase() === 'null') {
        return false;
      }

      var safeParams = {};
      if (params && typeof params === 'object') {
        Object.keys(params).forEach(function (key) {
          var val = params[key];
          if (val !== undefined && val !== null && val !== '') {
            safeParams[key] = val;
          }
        });
      }

      var dedupKey = cleanName + '|' + (safeParams.event_label || '') + '|' + (safeParams.method || '');
      var now = Date.now();
      if (recentEvents[dedupKey] && (now - recentEvents[dedupKey]) < 1500) {
        return false;
      }
      recentEvents[dedupKey] = now;

      @if($hasValidGa4)
      window.gtag('event', cleanName, safeParams);
      @else
      window.dataLayer.push(Object.assign({ event: cleanName }, safeParams));
      @endif
      return true;
    };

    @if($hasValidGa4)
    window.gtag('js', new Date());
    window.gtag('config', @json($ga4MeasurementId), {
      send_page_view: true
    });
    @endif
  })();
</script>
@endif
