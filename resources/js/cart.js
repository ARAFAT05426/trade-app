export default function cart() {
    return {
        init() {
            window.addEventListener('open-cart', () => {
                this.openCart();
            });
        },
        open: false,
        toggle() {
            this.open = !this.open;
        },
        openCart() {
            this.open = true;
        },
        close() {
            this.open = false;
        }
    };
}

