import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.store('product', {
    record: null,

    quantity: 1,

    hold(product) {
        this.quantity = 1
        this.record = product
    }
})

Alpine.start();


