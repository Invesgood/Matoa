import { initAccessibility } from './accessibility';
import { initAssessmentVoice } from './assessment-voice';
import { initConsultation } from './consultation';
import { initDisclosures } from './ui';
import { initVoiceGuide } from './voice-guide';

document.addEventListener('DOMContentLoaded', () => {
    initDisclosures();
    initAccessibility();
    initConsultation();
    initAssessmentVoice();
    initVoiceGuide();
});
