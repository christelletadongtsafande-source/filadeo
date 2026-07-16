import './bootstrap';
import TomSelect from 'tom-select';

document.addEventListener('livewire:load', () => {
    // Initialise TomSelect sur tous les <select multiple>
    document.querySelectorAll('select[multiple]').forEach(select => {
        new TomSelect(select, {
            plugins: ['remove_button'],
            persist: false,
            create: false,
        });
    });
});
