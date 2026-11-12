import { initAccessibility } from './accessibility';
import { initAssessmentVoice } from './assessment-voice';
import { initConsultation } from './consultation';

document.addEventListener('DOMContentLoaded', () => {
    initAccessibility();
    initConsultation();
    initAssessmentVoice();
});
