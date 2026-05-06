import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    connect() {
        this.enhanceBlocks();
    }

    enhanceBlocks() {
        const blocks = this.element.querySelectorAll('pre');

        blocks.forEach((pre) => {
            if (!(pre instanceof HTMLElement) || pre.dataset.enhanced === 'true') {
                return;
            }

            const code = pre.querySelector('code');

            if (!(code instanceof HTMLElement)) {
                return;
            }

            const language = this.resolveLanguage(pre, code);
            const wrapper = document.createElement('div');
            wrapper.className = 'resume-code-block';

            const toolbar = document.createElement('div');
            toolbar.className = 'resume-code-block__toolbar';

            const dots = document.createElement('span');
            dots.className = 'resume-code-block__dots';
            dots.setAttribute('aria-hidden', 'true');

            const languageLabel = document.createElement('span');
            languageLabel.className = 'resume-code-block__language';
            languageLabel.textContent = language;

            const copyButton = document.createElement('button');
            copyButton.type = 'button';
            copyButton.className = 'resume-code-block__copy';
            copyButton.textContent = 'Copier';
            copyButton.addEventListener('click', async () => {
                const copied = await this.copyToClipboard(code.textContent ?? '');
                copyButton.textContent = copied ? 'Copié' : 'Impossible';

                window.setTimeout(() => {
                    copyButton.textContent = 'Copier';
                }, 1800);
            });

            toolbar.append(dots, languageLabel, copyButton);

            pre.parentNode?.insertBefore(wrapper, pre);
            wrapper.append(toolbar, pre);
            pre.dataset.enhanced = 'true';
        });
    }

    resolveLanguage(pre, code) {
        const codeLanguageClass = [...code.classList].find((className) => className.startsWith('language-'));
        const preLanguageClass = [...pre.classList].find((className) => className.startsWith('language-'));
        const explicitLanguage = code.dataset.language ?? pre.dataset.language;

        const rawLanguage = explicitLanguage ?? codeLanguageClass?.replace('language-', '') ?? preLanguageClass?.replace('language-', '') ?? 'texte';

        switch (rawLanguage.toLowerCase()) {
            case 'js':
                return 'JavaScript';
            case 'ts':
                return 'TypeScript';
            case 'sh':
            case 'bash':
            case 'shell':
                return 'Shell';
            case 'html':
            case 'xml':
                return 'HTML';
            case 'yml':
                return 'YAML';
            case 'php':
                return 'PHP';
            case 'java':
                return 'Java';
            default:
                return rawLanguage.charAt(0).toUpperCase() + rawLanguage.slice(1);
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
