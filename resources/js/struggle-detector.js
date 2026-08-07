/**
 * struggleDetector — Alpine.js component
 *
 * Tracks three behavioural signals of user struggle:
 *   1. repeated_error  — form submission failures
 *   2. idle_timeout    — prolonged inactivity
 *   3. back_navigation — repeated popstate (back-button) events
 *
 * Usage in Blade:
 *   <div x-data="struggleDetector({
 *       screen: 'medications.timeslot',
 *       adaptiveEnabled: {{ $adaptiveEnabled ? 'true' : 'false' }},
 *       thresholds: {
 *           errorThreshold:   {{ $struggleThresholds['error_threshold'] ?? 2 }},
 *           idleTimeoutMs:    {{ $struggleThresholds['idle_timeout_ms'] ?? 15000 }},
 *           backNavThreshold: {{ $struggleThresholds['back_nav_threshold'] ?? 3 }}
 *       }
 *   })">
 */

export default function struggleDetector({ screen, adaptiveEnabled = true, thresholds = {} }) {
    const ERROR_THRESHOLD    = thresholds.errorThreshold   ?? 2;
    const IDLE_TIMEOUT_MS    = thresholds.idleTimeoutMs    ?? 15000;
    const BACK_NAV_THRESHOLD = thresholds.backNavThreshold ?? 3;

    return {
        // State
        errorCount:   0,
        backNavCount: 0,
        idleTimer:    null,

        // Fired flags — ensure each threshold fires at most once per page load
        _firedError:   false,
        _firedIdle:    false,
        _firedBackNav: false,

        init() {
            // Reset idle timer on any user interaction
            const resetIdle = () => this._resetIdleTimer();
            document.addEventListener('click',   resetIdle, { passive: true });
            document.addEventListener('keypress', resetIdle, { passive: true });
            document.addEventListener('input',   resetIdle, { passive: true });
            document.addEventListener('touchstart', resetIdle, { passive: true });

            // Track back-navigation via popstate
            window.addEventListener('popstate', () => this._onBackNav());

            // Start the idle timer immediately
            this._resetIdleTimer();

            // Listen for Alpine medication-resolved / form-error events
            // so the component works even inside nested Alpine scopes
            this.$el.addEventListener('form-error', () => this._onFormError());
        },

        /** Called by the host view when a form submission fails */
        onError() {
            this._onFormError();
        },

        _onFormError() {
            this.errorCount++;
            if (!this._firedError && this.errorCount >= ERROR_THRESHOLD) {
                this._firedError = true;
                this._fire('repeated_error', this.errorCount);
            }
        },

        _onBackNav() {
            this.backNavCount++;
            if (!this._firedBackNav && this.backNavCount >= BACK_NAV_THRESHOLD) {
                this._firedBackNav = true;
                this._fire('back_navigation', this.backNavCount);
            }
        },

        _resetIdleTimer() {
            clearTimeout(this.idleTimer);
            if (!this._firedIdle) {
                this.idleTimer = setTimeout(() => {
                    this._firedIdle = true;
                    this._fire('idle_timeout', IDLE_TIMEOUT_MS);
                }, IDLE_TIMEOUT_MS);
            }
        },

        /**
         * Post the struggle event to the server and, if adaptive mode is on,
         * dispatch a browser event that the accessibility prompt can react to.
         */
        _fire(eventType, triggerValue) {
            const payload = { screen, event_type: eventType, trigger_value: triggerValue };

            // Always persist to the server
            fetch('/api/struggle-events', {
                method: 'POST',
                headers: {
                    'Content-Type':  'application/json',
                    'Accept':        'application/json',
                    'X-CSRF-TOKEN':  document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                },
                body: JSON.stringify(payload),
            }).catch(() => {
                // Fail silently — struggle logging is non-critical
            });

            // Only dispatch the UI event when adaptive mode is enabled
            if (adaptiveEnabled) {
                this.$dispatch('struggle-detected', payload);
            }
        },
    };
}
