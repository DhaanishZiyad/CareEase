/**
 * accessibilityPrompt — Alpine.js component
 *
 * Listens for the 'struggle-detected' browser event (dispatched by
 * struggleDetector when adaptive mode is enabled) and shows a dismissible
 * prompt offering text enlargement or voice guidance for the rest of the
 * session. Choices are stored in sessionStorage so they persist across
 * navigation within the same browser tab.
 *
 * Registered globally in app.js so it is available in the main layout.
 */

export default function accessibilityPrompt() {
    return {
        visible: false,
        payload: null,

        // Preferences stored in sessionStorage
        largeTextEnabled: false,
        voiceEnabled: false,

        init() {
            // Restore preferences from this session
            this.largeTextEnabled = sessionStorage.getItem('ce_large_text') === 'true';
            this.voiceEnabled     = sessionStorage.getItem('ce_voice')      === 'true';

            // Apply any already-stored preferences immediately on page load
            this._applyPreferences();

            // Listen for the struggle signal from any child component
            window.addEventListener('struggle-detected', (e) => {
                // Only show if not already visible and the prompt hasn't been
                // permanently dismissed this session
                if (!this.visible && sessionStorage.getItem('ce_prompt_dismissed') !== 'true') {
                    this.payload = e.detail;
                    this.visible = true;
                }
            });
        },

        enableLargeText() {
            this.largeTextEnabled = true;
            sessionStorage.setItem('ce_large_text', 'true');
            this._applyPreferences();
        },

        enableVoice() {
            this.voiceEnabled = true;
            sessionStorage.setItem('ce_voice', 'true');
            this._applyPreferences();
            this._speakWelcome();
        },

        dismiss() {
            this.visible = false;
            sessionStorage.setItem('ce_prompt_dismissed', 'true');
        },

        _applyPreferences() {
            if (this.largeTextEnabled) {
                document.documentElement.classList.add('ce-large-text');
            }
            // Voice: no global class needed — read-aloud is triggered on demand
        },

        _speakWelcome() {
            if ('speechSynthesis' in window) {
                const utterance = new SpeechSynthesisUtterance(
                    'Voice guidance is now enabled. I will help read important information aloud.'
                );
                utterance.rate = 0.9;
                window.speechSynthesis.speak(utterance);
            }
        },
    };
}
