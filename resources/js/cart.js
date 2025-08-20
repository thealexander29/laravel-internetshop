export default {
    cart: null,
    getCart() {
        if (this.cart === null) {
            this.loadCart();
        }
        return this.cart;
    },
    setCart(cart, save = true) {
        this.cart = cart;
        if (save) {
            cart.length > 0 ? this.saveCart() : this.removeCart();
        }
    },
    loadCart() {
        const cart = localStorage.getItem('cart');
        this.setCart(cart ? JSON.parse(cart) : [], false);
    },
    saveCart() {
        localStorage.setItem('cart', JSON.stringify(this.getCart()));
    },
    removeCart() {
        localStorage.removeItem('cart');
    },
    getCount() {
        return this.getCart().length;
    },
    hasInCart(product) {
        let cart = this.getCart();
        let hasInCart = false;
        cart.forEach(productInCart => {
            if (productInCart.id === product.id) {
                hasInCart = true;
            }
        });
        return hasInCart;
    },
    minusProduct(product, quantity = 1) {
        let cart = this.getCart();
        cart.forEach(cartProduct => {
            if (cartProduct.id === product.id) {
                cartProduct.qty = Math.max(Number(cartProduct.qty) - quantity, 1);
            }
        });
        this.setCart(cart);
    },
    plusProduct(product, quantity = 1) {
        let cart = this.getCart();
        cart.forEach(cartProduct => {
            if (cartProduct.id === product.id) {
                cartProduct.qty = Math.min(Number(cartProduct.qty) + quantity, product.count);
            }
        });
        this.setCart(cart);
    },
    addProduct(product, quantity = 1) {
        let cart = this.getCart();
        Array.prototype.push.apply(cart, [{
            'id': product.id,
            'qty': Math.min(quantity, product.count)
        }]);
        this.setCart(cart);
    },
    removeProduct(product) {
        let cart = this.getCart();
        cart = cart.filter(cartProduct => {
            return cartProduct.id !== product.id;
        });
        this.setCart(cart);
    },
    clearCart() {
        this.setCart([]);
    }
}
