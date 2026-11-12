import { initAccessibility } from './accessibility';
import { initAssessmentVoice } from './assessment-voice';
import { initConsultation } from './consultation';
import { initDisclosures } from './ui';

document.addEventListener('DOMContentLoaded', () => {
    initDisclosures();
    initAccessibility();
    initConsultation();
    initAssessmentVoice();
});
