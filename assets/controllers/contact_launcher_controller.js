import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    open(event) {
        const trigger = event.currentTarget;
        const modal = document.querySelector('[data-contact-modal-target="dialog"]');

        if (modal instanceof HTMLElement) {
            event.preventDefault();
            window.dispatchEvent(new CustomEvent('resume:mobile-menu:close'));
            window.dispatchEvent(new CustomEvent('resume:contact-modal:open'));

            return;
        }

        if (trigger instanceof HTMLButtonElement) {
            const fallbackUrl = trigger.dataset.contactUrl;

            if (fallbackUrl) {
                event.preventDefault();
                window.location.assign(fallbackUrl);
            }
        }
    }
}
