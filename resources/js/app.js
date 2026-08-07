import './bootstrap';

import Alpine from 'alpinejs';

import struggleDetector    from './struggle-detector.js';
import accessibilityPrompt from './accessibility-prompt.js';

window.Alpine = Alpine;

// Register named Alpine components so they can be referenced via x-data="..."
Alpine.data('struggleDetector',    struggleDetector);
Alpine.data('accessibilityPrompt', accessibilityPrompt);

Alpine.start();
