/**
 * struggleDetector — Alpine.js component
 *
 * Tracks five behavioural signals of user struggle:
 *   1. repeated_error  — form submission failures
 *   2. idle_timeout    — prolonged inactivity
 *   3. back_navigation — repeated popstate (back-button) events
 *   4. dead_taps       — repeated taps on non-interactive elements
 *   5. rapid_taps      — repeated taps in the same small area in quick succession
 *
 * It also records when the task screen was opened (task start) and, when the host
 * view dispatches a 'task-completed' event, when the task finished.
 *
 * Elements that look tappable but are not standard controls (for example a
 * div with an Alpine @click handler) must carry the data-tap-target attribute,
 * otherwise taps on them are counted as dead taps. Elements inside an ancestor
 * carrying data-struggle-ignore (such as the accessibility prompt) are ignored.
 *
 * Usage in Blade:
 *   <div x-data="struggleDetector({
 *       screen: 'medications.timeslot',
 *       adaptiveEnabled: {{ $adaptiveEnabled ? 'true' : 'false' }},
 *       thresholds: {
 *           errorThreshold:   {{ $struggleThresholds['error_threshold'] ?? 2 }},
 *           idleTimeoutMs:    {{ $struggleThresholds['idle_timeout_ms'] ?? 15000 }},
 *           backNavThreshold: {{ $struggleThresholds['back_nav_threshold'] ?? 3 }},
 *           deadTapThreshold: {{ $struggleThresholds['dead_tap_threshold'] ?? 3 }},
 *           deadTapWindowMs:  {{ $struggleThresholds['dead_tap_window_ms'] ?? 10000 }},
 *           rapidTapCount:    {{ $struggleThresholds['rapid_tap_count'] ?? 3 }},
 *           rapidTapWindowMs: {{ $struggleThresholds['rapid_tap_window_ms'] ?? 1500 }},
 *           rapidTapRadiusPx: {{ $struggleThresholds['rapid_tap_radius_px'] ?? 40 }}
 *       }
 *   })">
 */

// Anything matching this selector (or inside something that does) counts as interactive.
const INTERACTIVE_SELECTOR =
    'a, button, input, select, textarea, label, summary, [role="button"], [data-tap-target]';

export default function struggleDetector({ screen, adaptiveEnabled = true, thresholds = {} }) {
    const ERROR_THRESHOLD     = thresholds.errorThreshold   ?? 2;
    const IDLE_TIMEOUT_MS     = thresholds.idleTimeoutMs    ?? 15000;
    const BACK_NAV_THRESHOLD  = thresholds.backNavThreshold ?? 3;
    const DEAD_TAP_THRESHOLD  = thresholds.deadTapThreshold ?? 3;
    const DEAD_TAP_WINDOW_MS  = thresholds.deadTapWindowMs  ?? 10000;
    const RAPID_TAP_COUNT     = thresholds.rapidTapCount    ?? 3;
    const RAPID_TAP_WINDOW_MS = thresholds.rapidTapWindowMs ?? 1500;
    const RAPID_TAP_RADIUS_PX = thresholds.rapidTapRadiusPx ?? 40;

    return {
        // State
        errorCount:   0,
        backNavCount: 0,
        idleTimer:    null,
        _taps:        [],   // recent taps: { t, x, y }
        _deadTaps:    [],   // timestamps of recent taps on non-interactive elements

        // Fired flags — ensure each threshold fires at most once per page load
        _firedError:   false,
        _firedIdle:    false,
        _firedBackNav: false,
        _firedDead:    false,
        _firedRapid:   false,
        _taskDone:     false,

        init() {
            // Reset idle timer on any user interaction
            const resetIdle = () => this._resetIdleTimer();
            document.addEventListener('click',   resetIdle, { passive: true });
            document.addEventListener('keypress', resetIdle, { passive: true });
            document.addEventListener('input',   resetIdle, { passive: true });
            document.addEventListener('touchstart', resetIdle, { passive: true });

            // Track back-navigation via popstate
            window.addEventListener('popstate', () => this._onBackNav());

            // Track taps (touch, pen and mouse) for dead-tap and rapid-tap signals
            document.addEventListener('pointerdown', (e) => this._onTap(e), { passive: true });

            // Start the idle timer immediately
            this._resetIdleTimer();

            // Record that this task screen was opened
            this._logTask('started');

            // Listen for Alpine medication-resolved / form-error events
            // so the component works even inside nested Alpine scopes
            this.$el.addEventListener('form-error', () => this._onFormError());
        },

        /** Called by the host view when the task on this screen is completed */
        onTaskComplete() {
            if (this._taskDone) return;
            this._taskDone = true;
            this._logTask('completed');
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

        /**
         * Handle one tap. Two checks run on every tap:
         *   - rapid_taps: RAPID_TAP_COUNT taps within RAPID_TAP_RADIUS_PX of this
         *     tap inside the last RAPID_TAP_WINDOW_MS
         *   - dead_taps: DEAD_TAP_THRESHOLD taps on non-interactive elements
         *     inside the last DEAD_TAP_WINDOW_MS
         */
        _onTap(e) {
            // Ignore secondary fingers and taps inside areas we should not judge
            if (e.isPrimary === false) return;
            const target = e.target instanceof Element ? e.target : null;
            if (!target || target.closest('[data-struggle-ignore]')) return;

            const now = Date.now();

            // Rapid repeated taps in roughly the same place
            this._taps.push({ t: now, x: e.clientX, y: e.clientY });
            this._taps = this._taps.filter((tap) => now - tap.t <= RAPID_TAP_WINDOW_MS);
            if (!this._firedRapid) {
                const nearby = this._taps.filter(
                    (tap) => Math.hypot(tap.x - e.clientX, tap.y - e.clientY) <= RAPID_TAP_RADIUS_PX
                ).length;
                if (nearby >= RAPID_TAP_COUNT) {
                    this._firedRapid = true;
                    this._fire('rapid_taps', nearby);
                }
            }

            // Taps that land on nothing interactive
            if (!target.closest(INTERACTIVE_SELECTOR)) {
                this._deadTaps.push(now);
                this._deadTaps = this._deadTaps.filter((t) => now - t <= DEAD_TAP_WINDOW_MS);
                if (!this._firedDead && this._deadTaps.length >= DEAD_TAP_THRESHOLD) {
                    this._firedDead = true;
                    this._fire('dead_taps', this._deadTaps.length);
                }
            }
        },

        /** Persist a task start/completion marker (used for completion time). */
        _logTask(event) {
            fetch('/api/task-events', {
                method: 'POST',
                headers: {
                    'Content-Type':  'application/json',
                    'Accept':        'application/json',
                    'X-CSRF-TOKEN':  document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                },
                body: JSON.stringify({ screen, event }),
            }).catch(() => {
                // Fail silently — task logging is non-critical
            });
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
