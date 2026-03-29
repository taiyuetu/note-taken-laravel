import './bootstrap';
import hljs from 'highlight.js';
import Quill from 'quill';

window.hljs = hljs;
window.Quill = Quill;
window.dispatchEvent(new Event('app:vendors-ready'));

(() => {
    const root = document.documentElement;
    const toggle = document.querySelector('[data-theme-toggle]');
    const themeLabel = document.querySelector('[data-theme-label]');
    const storedTheme = localStorage.getItem('theme');

    const applyTheme = (theme) => {
        root.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
        if (themeLabel) {
            themeLabel.textContent = theme === 'dark' ? 'Light mode' : 'Dark mode';
        }
    };

    applyTheme(storedTheme || root.getAttribute('data-theme') || 'light');

    if (toggle) {
        toggle.addEventListener('click', () => {
            const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            applyTheme(next);
        });
    }

    const attachCopyAction = (button) => {
        if (button.dataset.copyBound === 'true') {
            return;
        }

        button.dataset.copyBound = 'true';
        button.addEventListener('click', async () => {
            const text = button.dataset.copy;
            const original = button.textContent;

            try {
                await navigator.clipboard.writeText(text);
                button.textContent = 'Copied';
                setTimeout(() => {
                    button.textContent = original;
                }, 1200);
            } catch (error) {
                button.textContent = 'Failed';
                setTimeout(() => {
                    button.textContent = original;
                }, 1200);
            }
        });
    };

    document.querySelectorAll('[data-copy]').forEach(attachCopyAction);

    const enhanceCodeBlocks = (container) => {
        const blocks = container.querySelectorAll('pre');
        blocks.forEach((pre) => {
            if (pre.querySelector('.copy-code')) {
                return;
            }

            const code = pre.querySelector('code');
            if (!code) {
                return;
            }

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'copy-code';
            button.textContent = 'Copy';
            button.dataset.copy = code.innerText;
            pre.prepend(button);
            attachCopyAction(button);
        });
    };

    document.querySelectorAll('[data-richtext]').forEach((container) => {
        enhanceCodeBlocks(container);
    });
})();
