export default {
    wishlist: null,
    getWishlist() {
        if (this.wishlist === null) {
            this.loadWishlist();
        }
        return this.wishlist;
    },
    setWishlist(wishlist, save = true) {
        this.wishlist = wishlist;
        if (save) {
            wishlist.length > 0 ? this.saveWishlist() : this.removeWishlist();
        }
    },
    loadWishlist() {
        const wishlist = localStorage.getItem('wishlist');
        this.setWishlist(wishlist ? JSON.parse(wishlist) : [], false);
    },
    saveWishlist() {
        localStorage.setItem('wishlist', JSON.stringify(this.getWishlist()));
    },
    removeWishlist() {
        localStorage.removeItem('wishlist');
    },
    getCount() {
        return this.getWishlist().length;
    },
    hasProduct(product) {
        let hasInWishlist = false;
        this.getWishlist().forEach(productInWishlist => {
            if (productInWishlist.id === product.id) {
                hasInWishlist = true;
            }
        });
        return hasInWishlist;
    },
    getProductsInWishlist() {
        let productsInWishlist = [];
        this.getWishlist().forEach(productInWishlist => {
            productsInWishlist[productInWishlist.id] = true;
        });
        return productsInWishlist;
    },
    addProduct(product) {
        let wishlist = this.getWishlist();
        Array.prototype.push.apply(wishlist, [{
            'id': product.id
        }]);
        this.setWishlist(wishlist);
    },
    removeProduct(product) {
        let wishlist = this.getWishlist();
        wishlist = wishlist.filter(wishlistProduct => {
            return wishlistProduct.id !== product.id;
        });
        this.setWishlist(wishlist);
    },
    clearWishlist() {
        this.setWishlist([]);
    }
}
