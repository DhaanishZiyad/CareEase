/**
 * accessibilityPrompt — Alpine.js component
 *
 * Listens for the 'struggle-detected' browser event (dispatched by
 * struggleDetector only when adaptive mode is on) and responds to the TYPE of
 * struggle:
 *
 *   repeated_error, back_navigation -> show the prompt offering larger text
 *                                      and buttons
 *   dead_taps, rapid_taps, idle_timeout
 *                                   -> gently pulse the next action on screen
 *                                      (elements marked data-next-action), so
 *                                      the user can see what to press
 *
 * If a pulse is wanted but nothing on the screen is marked data-next-action,
 * the prompt is shown instead. The larger-text choice is stored in
 * sessionStorage so it persists across pages in the same browser tab.
 *
 * Registered globally in app.js so it is available in the main layout.
 */

// Which response each struggle signal gets. Anything not listed shows the prompt.
const RESPONSES = {
    repeated_error:  'prompt',
    back_navigation: 'prompt',
    dead_taps:       'pulse',
    rapid_taps:      'pulse',
    idle_timeout:    'pulse',
};

const PULSE_DURATION_MS = 5000;

const MESSAGES = {
    repeated_error:  'Something did not go through. Would bigger text and buttons help?',
    back_navigation: 'It looks like you are going back a lot. Would bigger text and buttons help?',
};
const DEFAULT_MESSAGE = 'Would bigger text and buttons make this easier?';

export default function accessibilityPrompt() {
    return {
        visible: false,
        payload: null,

        // Preference stored in sessionStorage
        largeTextEnabled: false,

        init() {
            // Restore preference from this session
            this.largeTextEnabled = sessionStorage.getItem('ce_large_text') === 'true';

            // Apply any already-stored preference immediately on page load
            this._applyPreferences();

            // Listen for the struggle signal from any child component
            window.addEventListener('struggle-detected', (e) => this._onStruggle(e.detail));
        },

        /** Text shown in the prompt, matched to what the user was struggling with. */
        get message() {
            return MESSAGES[this.payload?.event_type] ?? DEFAULT_MESSAGE;
        },

        enableLargeText() {
            this.largeTextEnabled = true;
            sessionStorage.setItem('ce_large_text', 'true');
            this._applyPreferences();
            this.visible = false;
        },

        dismiss() {
            this.visible = false;
            sessionStorage.setItem('ce_prompt_dismissed', 'true');
        },

        _onStruggle(detail) {
            const response = RESPONSES[detail?.event_type] ?? 'prompt';

            if (response === 'pulse' && this._pulseNextAction()) {
                return;
            }

            this._showPrompt(detail);
        },

        _showPrompt(detail) {
            // Do not nag: skip if already open, already declined, or text is already large
            if (this.visible || this.largeTextEnabled) return;
            if (sessionStorage.getItem('ce_prompt_dismissed') === 'true') return;

            this.payload = detail;
            this.visible = true;
        },

        /**
         * Pulse everything on screen marked data-next-action. Returns false if
         * nothing visible is marked, so the caller can fall back to the prompt.
         */
        _pulseNextAction() {
            const targets = [...document.querySelectorAll('[data-next-action]')]
                .filter((el) => el.getClientRects().length > 0);

            if (targets.length === 0) return false;

            targets.forEach((el) => el.classList.add('ce-pulse'));

            // Make sure the user can actually see what is being highlighted
            const rect = targets[0].getBoundingClientRect();
            if (rect.top < 0 || rect.bottom > window.innerHeight) {
                const reduce = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
                targets[0].scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'center' });
            }

            setTimeout(() => targets.forEach((el) => el.classList.remove('ce-pulse')), PULSE_DURATION_MS);

            return true;
        },

        _applyPreferences() {
            if (this.largeTextEnabled) {
                document.documentElement.classList.add('ce-large-text');
            }
        },
    };
}
