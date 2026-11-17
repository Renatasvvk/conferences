import flatpickr from 'flatpickr';
import { Lithuanian } from 'flatpickr/dist/l10n/lt.js';

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.flatpickr').forEach((element) => {
        flatpickr(element, {
            dateFormat: 'Y-m-d',
            allowInput: true,
            disableMobile: true,
            locale: Lithuanian,
        });
    });
});
