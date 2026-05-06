import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['copyButton'];
    static values = {
        title: String,
        url: String,
    };

    async copy(event) {
        event.preventDefault();

        const copied = await this.copyToClipboard(this.urlValue);

        if (!this.hasCopyButtonTarget) {
            return;
        }

        this.copyButtonTarget.textContent = copied ? 'Lien copié' : 'Copie impossible';

        window.setTimeout(() => {
            this.copyButtonTarget.textContent = 'Copier le lien';
        }, 1800);
    }

    async nativeShare(event) {
        event.preventDefault();

        if (!navigator.share) {
            await this.copy(event);

            return;
        }

        try {
            await navigator.share({
                title: this.titleValue,
                url: this.urlValue,
            });
        } catch (error) {
            // User cancelled or share failed: keep the page quiet.
        }
    }

    async copyToClipboard(text) {
        if (navigator.clipboard && window.isSecureContext) {
            try {
                await navigator.clipboard.writeText(text);

                return true;
            } catch (error) {
                return false;
            }
        }

        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.setAttribute('readonly', 'readonly');
        textarea.style.position = 'absolute';
        textarea.style.left = '-9999px';
        document.body.appendChild(textarea);
        textarea.select();

        const success = document.execCommand('copy');
        textarea.remove();

        return success;
    }
}
