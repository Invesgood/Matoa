import { initAccessibility } from './accessibility';
import { initAssessmentVoice } from './assessment-voice';
import { initChatDemo } from './chat-demo';
import { initConsultation } from './consultation';
import { initDisclosures, initPasswordToggles, initStickyToolbar, initSwipeBack } from './ui';
import { initVoiceGuide } from './voice-guide';
import { initVoiceInput } from './voice-input';

document.addEventListener('DOMContentLoaded', () => {
    initStickyToolbar();
    initDisclosures();
    initSwipeBack();
    initPasswordToggles();
    initAccessibility();
    initConsultation();
    initChatDemo();
    initAssessmentVoice();
    initVoiceGuide();
    initVoiceInput();
});
