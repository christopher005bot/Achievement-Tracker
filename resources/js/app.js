import './bootstrap';

import '@fontsource/figtree/400.css'
import '@fontsource/figtree/500.css'
import '@fontsource/figtree/600.css'

import Alpine from '@alpinejs/csp';

import '../css/app.css';
import '../css/auth.css';
import '../css/dashboard.css';

window.Alpine = Alpine;

Alpine.data('secureModal', ()=> ({
    show: false,

    init(){
        this.show = this.$el.dataset.show === 'true';

        this.$watch('show', (value) => {
            document.body.classList.toggle('overflow-y-hidden', value);

            if (value && this.$el.hasAttribute('data-focusable')) {
                setTimeout(() => this.firstFocusable()?.focus(), 100);
            }
        });
    },

    focusables() {
        return [...this.$el.querySelectorAll(
            'a[href], button, input:not([type="hidden"]), textarea, select, details, [tabindex]:not([tabindex="-1"])'
        )].filter(el => !el.disabled && el.getClientRects().length > 0);
    },

    firstFocusable() {
        return this.focusables()[0];
    },

    openModal(event){
        if(event.detail === this.$el.dataset.modalName){
            this.show = true;
        }
    },

    closeModal(event) {
        if (event.detail === this.$el.dataset.modalName){
            this.show = false;
        }
    },

    close() {
        this.show = false;
    },

    trapFocus(event) {
        if (!this.show) return;

        const elements = this.focusables();

        if (!elements.length) return;

        event.preventDefault();

        const current = elements.indexOf(document.activeElement);

        const next = event.shiftKey
            ? (current <= 0 ? elements.length - 1 : current - 1)
            : (current + 1) % elements.length;

        elements[next].focus();
    }
})); 

Alpine.start();

document.addEventListener('submit', function (event){
    if (event.target.matches('form[data-confirm-delete]')){
        if (!window.confirm('Delete this achievement? This cannot be undone.')){
            event.preventDefault();
        }
    }
});