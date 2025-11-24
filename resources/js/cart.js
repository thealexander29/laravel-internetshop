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
        const cart = this.getCart();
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
                cartProduct.qty = this.prepareQuantity(product, Number(cartProduct.qty) - quantity);
            }
        });
        this.setCart(cart);
    },
    plusProduct(product, quantity = 1) {
        let cart = this.getCart();
        cart.forEach(cartProduct => {
            if (cartProduct.id === product.id) {
                cartProduct.qty = this.prepareQuantity(product, Number(cartProduct.qty) + quantity);
            }
        });
        this.setCart(cart);
    },
    setProductQuantity(product, quantity) {
        let cart = this.getCart();
        cart.forEach(cartProduct => {
            if (cartProduct.id === product.id) {
                cartProduct.qty = this.prepareQuantity(product, quantity);
            }
        });
        this.setCart(cart);
    },
    prepareQuantity(product, quantity) {
        if (quantity < 1) {
            return 1;
        }
        if (quantity > product.count) {
            return product.count;
        }
        return quantity;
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
    getProductQuantity(product) {
        const cart = this.getCart();
        let quantity = 0;
        cart.forEach(cartProduct => {
            if (cartProduct.id === product.id) {
                quantity = cartProduct.qty;
            }
        });
        return quantity;
    },
    clearCart() {
        this.setCart([]);
    }
}
