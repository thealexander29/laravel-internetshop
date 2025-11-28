<template>
  <main class="overflow-hidden">
    <!-- newsLetter_popup Start -->
    <button data-mfp-src="#newsLetter-popup" class="modal-btn d-none"></button>
    <div id="newsLetter-popup" class="mfp-hide" role="dialog" aria-labelledby="modal-title"
         aria-describedby="modal-content">
      <div class="row align-items-center justify-content-center">
        <div class="col-lg-5 d-lg-block d-none">
          <div class="newsLetter-popup__thumb"> <img src="http://laravel-internetshop/assets/images/home-one/newsletter-img.png"
                                                     alt="newsletter">
            <div class="newsLetter-popup__absolute-image"> <img
              src="http://laravel-internetshop/assets/images/home-one/newsletter-img-lip.png" alt="lip"> </div>
          </div>
        </div>
        <div class="col-lg-7 col-md-8 col-sm-10">
          <div class="newsLetter-popup__content pb-4">
            <div class="text-center"> <a href="index.html" class="logo"> <img
              src="http://laravel-internetshop/assets/images/logo/logo.png" alt="logo"> </a>
              <h2> Join <span>with us.</span> </h2>
              <p> Subscribe to receive news from Karte In a free hour </p>
            </div>
            <form action="#0" class="newsLetter-popup__subscrib-form">
              <div class="input_box"> <input type="email" placeholder="Enter your email Address"
                                             name="email"> <button type="submit" class="subscribe_btn"> Submit </button> </div>
              <div class="form-group "> <input type="checkbox" id="html"> <label for="html"> By providing
                my information, I agree to Karte <a href="#0"> Privacy Policy</a> and <a href="#0">
                  Legal Statement</a> </label> </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <!-- Banner Start -->
    <BannerIndexComponent :type="'main'"></BannerIndexComponent>
    <!-- Banner End -->
    <!-- Categories tab Start -->
    <section class="categories-tab pt-60 pb-60 wow fadeInUp">
      <div class="container ">
        <div class="row">
          <div class="col-12">
            <ul class="nav nav-pills justify-content-center" id="pills-tab-two" role="tablist">
              <li class="nav-item" role="presentation"> <button class="nav-link active"
                                                                id="pills-best-sellers-tab" data-bs-toggle="pill"
                                                                data-bs-target="#pills-best-sellers" type="button" role="tab"
                                                                aria-controls="pills-best-sellers" aria-selected="true"> Best Sellers </button>
              </li>
              <li class="nav-item" role="presentation"> <button class="nav-link"
                                                                id="pills-new-arrivals-tab" data-bs-toggle="pill"
                                                                data-bs-target="#pills-new-arrivals" type="button" role="tab"
                                                                aria-controls="pills-new-arrivals" aria-selected="false"> New Arrivals </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-top-rated-tab" data-bs-toggle="pill"
                        data-bs-target="#pills-top-rated" type="button" role="tab" aria-selected="false">
                  Top Rated
                </button>
              </li>
            </ul>
          </div>
        </div>
        <div class="row">
          <div class="tab-content" id="pills-tabContent-two">
            <div class="tab-pane fade show active" id="pills-best-sellers" role="tabpanel"
                 aria-labelledby="pills-best-sellers-tab">
              <div class="catagory-slider">
                <div class="products-grid-one">
                  <div class="products-grid-one__product-image">
                    <div class="products-grid-one__badge-box"> <span
                      class="bg_base badge new ">New</span> </div> <a
                    href="shop-details-1.html" class="d-block products-grid__image_holder"> <img
                    class="products-grid-one__hover-img now-main"
                    src="http://laravel-internetshop/assets/images/shop/products-img2.jpg" alt="Alt"> </a>
                    <div class="products-grid__usefull-links">
                      <ul>
                        <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                            wishlist</span> </a> </li>
                        <li><a href="compare.html"> <i
                          class="flaticon-left-and-right-arrows"></i> <span>
                                                            compare</span> </a> </li>
                        <li><a href="#view-popup1" class="popup_link"> <i
                          class="flaticon-visibility"></i> <span> quick view</span>
                        </a> </li>
                      </ul>
                    </div>
                  </div>
                  <div id="view-popup1" class="product-gird__quick-view-popup mfp-hide">
                    <div class="container">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                          <div class="quick-view__left-content">
                            <div class="tabs">
                              <div class="popup-product-thumb-box">
                                <ul>
                                  <li class="tab-nav popup-product-thumb"> <a
                                    href="#tab7"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img1.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#tab8"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#tab9"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                    alt="img"> </a> </li>
                                </ul>
                              </div>
                              <div class="popup-product-main-image-box">
                                <div id="tab7" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img1.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="tab8" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="tab9" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                    alt="img"> </div>
                                </div> <button class="prev"> <i
                                class="flaticon-back"></i> </button> <button
                                class="next"> <i class="flaticon-next"></i>
                              </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="popup-right-content">
                            <h3>Blacked Neckles Set</h3>
                            <div class="ratting"> <i class="flaticon-star"></i> <i
                              class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <i class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <span>(100)</span> </div>
                            <p class="text"> Hydrating Plumping Intense Shine Lip Colour
                            </p>
                            <div class="price">
                              <h2> $45 USD <del> $50 USD</del></h2>
                              <h6> In stuck</h6>
                            </div>
                            <div class="color-varient"> <a href="#0"
                                                           class="color-name pink"> <span>Pink</span> </a> <a
                              href="#0" class="color-name red"> <span>Red</span> </a>
                              <a href="#0" class="color-name yellow"><span>Yellow</span>
                              </a> <a href="#0" class="color-name blue"> <span>Blue</span>
                              </a> <a href="#0" class="color-name black">
                                <span>Black</span> </a> </div>
                            <div class="add-product">
                              <h6>Qty:</h6>
                              <div class="button-group">
                                <div class="qtySelector text-center"> <span
                                  class="decreaseQty"><i
                                  class="flaticon-minus"></i> </span> <input
                                  type="number" class="qtyValue" value="1" />
                                  <span class="increaseQty"> <i
                                    class="flaticon-plus"></i> </span> </div>
                                <button class="btn--primary "> Add to Cart </button>
                              </div>
                            </div>
                            <div class="payment-method"> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_1.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_3.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                              alt=""> </a> </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="products-grid__content"> <a href="cart.html"
                                                          class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart
                                            </span> <span class="two"> <i class="flaticon-shopping-cart"> </i> </span>
                  </a>
                    <div class="ratting"> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> </div>
                    <h5 class="product_name"><a href="shop-details-1.html">Diamond Bracelet </a>
                    </h5>
                    <div class="price d-flex align-content-center justify-content-center">
                      <p>$2909</p>
                    </div>
                  </div>
                  <div class="products-grid-one__thumb-box">
                    <p class="products-grid-one__product-varient"> <span class="color"> Blue </span>
                      <img src="http://laravel-internetshop/assets/images/shop/products-img2.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Black
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img3.jpg" alt="Alt"> </p>
                  </div>
                </div>
                <div class="products-grid-one">
                  <div class="products-grid-one__product-image">
                    <div class="products-grid-one__badge-box"> <span
                      class="bg_black badge discount">-20%</span> </div> <a
                    href="shop-details-1.html" class="d-block products-grid__image_holder"> <img
                    class="products-grid-one__mainimage products-grid-one__first-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img3.jpg" alt="Alt"> <img
                    class="products-grid-one__hover-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img4.jpg" alt="Alt"> </a>
                    <div class="products-grid__usefull-links">
                      <ul>
                        <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                            wishlist</span> </a> </li>
                        <li><a href="compare.html"> <i
                          class="flaticon-left-and-right-arrows"></i> <span>
                                                            compare</span> </a> </li>
                        <li><a href="#view-popup2" class="popup_link"> <i
                          class="flaticon-visibility"></i> <span> quick view</span>
                        </a> </li>
                      </ul>
                    </div>
                  </div>
                  <div id="view-popup2" class="product-gird__quick-view-popup mfp-hide">
                    <div class="container">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                          <div class="quick-view__left-content">
                            <div class="tabs">
                              <div class="popup-product-thumb-box">
                                <ul>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#taba777"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#tabd888"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#tab999"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                    alt="img"> </a> </li>
                                </ul>
                              </div>
                              <div class="popup-product-main-image-box">
                                <div id="taba777" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="tabd888" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="tab999" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                    alt="img"> </div>
                                </div> <button class="prev"> <i
                                class="flaticon-back"></i> </button> <button
                                class="next"> <i class="flaticon-next"></i>
                              </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="popup-right-content">
                            <h3>Girl Diamond Ring </h3>
                            <div class="ratting"> <i class="flaticon-star"></i> <i
                              class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <i class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <span>(100)</span> </div>
                            <p class="text"> Hydrating Plumping Intense Shine Lip Colour
                            </p>
                            <div class="price">
                              <h2> $45 USD <del> $50 USD</del></h2>
                              <h6> In stuck</h6>
                            </div>
                            <div class="color-varient"> <a href="#0"
                                                           class="color-name pink"> <span>Pink</span> </a> <a
                              href="#0" class="color-name red"> <span>Red</span> </a>
                              <a href="#0" class="color-name yellow"><span>Yellow</span>
                              </a> <a href="#0" class="color-name blue"> <span>Blue</span>
                              </a> <a href="#0" class="color-name black">
                                <span>Black</span> </a> </div>
                            <div class="add-product">
                              <h6>Qty:</h6>
                              <div class="button-group">
                                <div class="qtySelector text-center"> <span
                                  class="decreaseQty"><i
                                  class="flaticon-minus"></i> </span> <input
                                  type="number" class="qtyValue" value="1" />
                                  <span class="increaseQty"> <i
                                    class="flaticon-plus"></i> </span> </div>
                                <button class="btn--primary "> Add to Cart </button>
                              </div>
                            </div>
                            <div class="payment-method"> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_1.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_3.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                              alt=""> </a> </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="products-grid__content"> <a href="cart.html"
                                                          class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart
                                            </span> <span class="two"> <i class="flaticon-shopping-cart"> </i> </span>
                  </a>
                    <div class="ratting"> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> </div>
                    <h5 class="product_name"><a href="shop-details-1.html"> Girl Diamond Ring </a>
                    </h5>
                    <div class="price d-flex align-content-center justify-content-center">
                      <p>$250</p>
                    </div>
                  </div>
                  <div class="products-grid-one__thumb-box">
                    <p class="products-grid-one__product-varient"> <span class="color"> Yellow
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img3.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> blue </span>
                      <img src="http://laravel-internetshop/assets/images/shop/products-img4.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Black
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img5.jpg" alt="Alt"> </p>
                  </div>
                </div>
                <div class="products-grid-one">
                  <div class="products-grid-one__product-image">
                    <div class="products-grid-one__badge-box"> <span
                      class="bg_base badge new ">New</span> <span
                      class="bg_black badge discount">-30%</span> </div> <a
                    href="shop-details-1.html" class="d-block products-grid__image_holder"> <img
                    src="http://laravel-internetshop/assets/images/shop/products-img4.jpg" alt="Alt"> </a>
                    <div class="products-grid__usefull-links">
                      <ul>
                        <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                            wishlist</span> </a> </li>
                        <li><a href="compare.html"> <i
                          class="flaticon-left-and-right-arrows"></i> <span>
                                                            compare</span> </a> </li>
                        <li><a href="#view-popup3" class="popup_link"> <i
                          class="flaticon-visibility"></i> <span> quick view</span>
                        </a></li>
                      </ul>
                    </div>
                  </div>
                  <div id="view-popup3" class="product-gird__quick-view-popup mfp-hide">
                    <div class="container">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                          <div class="quick-view__left-content">
                            <div class="tabs">
                              <div class="popup-product-thumb-box">
                                <ul>
                                  <li class="tab-nav popup-product-thumb"> <a
                                    href="#tabf7777"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#taby8888"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#tabu9999"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                    alt="img"> </a> </li>
                                </ul>
                              </div>
                              <div class="popup-product-main-image-box">
                                <div id="tabf7777" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="taby8888" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="tabu9999" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                    alt="img"> </div>
                                </div> <button class="prev"> <i
                                class="flaticon-back"></i> </button> <button
                                class="next"> <i class="flaticon-next"></i>
                              </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="popup-right-content">
                            <h3>Women Earring Erl</h3>
                            <div class="ratting"> <i class="flaticon-star"></i> <i
                              class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <i class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <span>(100)</span> </div>
                            <p class="text"> Hydrating Plumping Intense Shine Lip Colour
                            </p>
                            <div class="price">
                              <h2> $45 USD <del> $50 USD</del></h2>
                              <h6> In stuck</h6>
                            </div>
                            <div class="color-varient"> <a href="#0"
                                                           class="color-name pink"> <span>Pink</span> </a> <a
                              href="#0" class="color-name red"> <span>Red</span> </a>
                              <a href="#0" class="color-name yellow"><span>Yellow</span>
                              </a> <a href="#0" class="color-name blue"> <span>Blue</span>
                              </a> <a href="#0" class="color-name black">
                                <span>Black</span> </a> </div>
                            <div class="add-product">
                              <h6>Qty:</h6>
                              <div class="button-group">
                                <div class="qtySelector text-center"> <span
                                  class="decreaseQty"><i
                                  class="flaticon-minus"></i> </span> <input
                                  type="number" class="qtyValue" value="1" />
                                  <span class="increaseQty"> <i
                                    class="flaticon-plus"></i> </span> </div>
                                <button class="btn--primary "> Add to Cart </button>
                              </div>
                            </div>
                            <div class="payment-method"> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_1.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_3.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                              alt=""> </a> </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="products-grid__content"> <a href="cart.html"
                                                          class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart
                                            </span> <span class="two"> <i class="flaticon-shopping-cart"> </i> </span>
                  </a>
                    <div class="ratting"> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> </div>
                    <h5 class="product_name"><a href="shop-details-1.html"> Women Earring Erl </a>
                    </h5>
                    <div class="price d-flex align-content-center justify-content-center"> <span
                      class="pe-1"><del> $200.00</del></span>
                      <p>$160</p>
                    </div>
                  </div>
                </div>
                <div class="products-grid-one">
                  <div class="products-grid-one__product-image"> <a href="shop-details-1.html"
                                                                    class="d-block products-grid__image_holder"> <img
                    class="products-grid-one__mainimage products-grid-one__first-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img5.jpg" alt="Alt"> <img
                    class="products-grid-one__hover-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg" alt="Alt"> </a>
                    <div class="products-grid__usefull-links">
                      <ul>
                        <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                            wishlist</span> </a> </li>
                        <li><a href="compare.html"> <i
                          class="flaticon-left-and-right-arrows"></i> <span>
                                                            compare</span> </a> </li>
                        <li><a href="#view-popup4" class="popup_link"> <i
                          class="flaticon-visibility"></i> <span> quick view</span>
                        </a> </li>
                      </ul>
                    </div>
                  </div>
                  <div id="view-popup4" class="product-gird__quick-view-popup mfp-hide">
                    <div class="container">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                          <div class="quick-view__left-content">
                            <div class="tabs">
                              <div class="popup-product-thumb-box">
                                <ul>
                                  <li class="tab-nav popup-product-thumb"> <a
                                    href="#tab77777"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#tab88888"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#tab99999"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img7.jpg"
                                    alt="img"> </a> </li>
                                </ul>
                              </div>
                              <div class="popup-product-main-image-box">
                                <div id="tab77777" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="tab88888" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="tab99999" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img7.jpg"
                                    alt="img"> </div>
                                </div> <button class="prev"> <i
                                class="flaticon-back"></i> </button> <button
                                class="next"> <i class="flaticon-next"></i>
                              </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="popup-right-content">
                            <h3>Wedding Ring Men</h3>
                            <div class="ratting"> <i class="flaticon-star"></i> <i
                              class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <i class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <span>(100)</span> </div>
                            <p class="text"> Hydrating Plumping Intense Shine Lip Colour
                            </p>
                            <div class="price">
                              <h2> $35 USD <del> $50 USD</del></h2>
                              <h6> In stuck</h6>
                            </div>
                            <div class="color-varient"> <a href="#0"
                                                           class="color-name pink"> <span>Pink</span> </a> <a
                              href="#0" class="color-name red"> <span>Red</span> </a>
                              <a href="#0" class="color-name yellow"><span>Yellow</span>
                              </a> <a href="#0" class="color-name blue"> <span>Blue</span>
                              </a> <a href="#0" class="color-name black">
                                <span>Black</span> </a> </div>
                            <div class="add-product">
                              <h6>Qty:</h6>
                              <div class="button-group">
                                <div class="qtySelector text-center"> <span
                                  class="decreaseQty"><i
                                  class="flaticon-minus"></i> </span> <input
                                  type="number" class="qtyValue" value="1" />
                                  <span class="increaseQty"> <i
                                    class="flaticon-plus"></i> </span> </div>
                                <button class="btn--primary "> Add to Cart </button>
                              </div>
                            </div>
                            <div class="payment-method"> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_1.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_3.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                              alt=""> </a> </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="products-grid__content"> <a href="cart.html"
                                                          class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart
                                            </span> <span class="two"> <i class="flaticon-shopping-cart"> </i> </span>
                  </a>
                    <div class="ratting"> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> </div>
                    <h5 class="product_name"><a href="shop-details-1.html"> Wedding Ring Men </a>
                    </h5>
                    <div class="price d-flex align-content-center justify-content-center">
                      <p>$200</p>
                    </div>
                  </div>
                  <div class="products-grid-one__thumb-box">
                    <p class="products-grid-one__product-varient"> <span class="color"> blue </span>
                      <img src="http://laravel-internetshop/assets/images/shop/products-img6.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Yellow
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img5.jpg" alt="Alt"> </p>
                  </div>
                </div>
                <div class="products-grid-one">
                  <div class="products-grid-one__product-image">
                    <div class="products-grid-one__badge-box"> <span
                      class="bg_base badge new ">New</span> </div> <a
                    href="shop-details-1.html" class="d-block products-grid__image_holder"> <img
                    class="products-grid-one__mainimage products-grid-one__first-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg" alt="Alt"> <img
                    class="products-grid-one__hover-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img2.jpg" alt="Alt"> </a>
                    <div class="products-grid__usefull-links">
                      <ul>
                        <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                            wishlist</span> </a> </li>
                        <li><a href="compare.html"> <i
                          class="flaticon-left-and-right-arrows"></i> <span>
                                                            compare</span> </a> </li>
                        <li><a href="#view-popup5" class="popup_link"> <i
                          class="flaticon-visibility"></i> <span> quick
                                                            view</span></a> </li>
                      </ul>
                    </div>
                  </div>
                  <div id="view-popup5" class="product-gird__quick-view-popup mfp-hide">
                    <div class="container">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                          <div class="quick-view__left-content">
                            <div class="tabs">
                              <div class="popup-product-thumb-box">
                                <ul>
                                  <li class="tab-nav popup-product-thumb"> <a
                                    href="#stabk1"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img1.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#stab2"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#statb3"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                    alt="img"> </a> </li>
                                </ul>
                              </div>
                              <div class="popup-product-main-image-box">
                                <div id="stabk1" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img1.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="stab2" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="statb3" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                    alt="img"> </div>
                                </div> <button class="prev"> <i
                                class="flaticon-back"></i> </button> <button
                                class="next"> <i class="flaticon-next"></i>
                              </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="popup-right-content">
                            <h3>Titan Locket Women</h3>
                            <div class="ratting"> <i class="flaticon-star"></i> <i
                              class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <i class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <span>(100)</span> </div>
                            <p class="text"> Hydrating Plumping Intense Shine Lip Colour
                            </p>
                            <div class="price">
                              <h2> $55 USD <del> $50 USD</del></h2>
                              <h6> In stuck</h6>
                            </div>
                            <div class="color-varient"> <a href="#0"
                                                           class="color-name pink"> <span>Pink</span> </a> <a
                              href="#0" class="color-name red"> <span>Red</span> </a>
                              <a href="#0" class="color-name yellow"><span>Yellow</span>
                              </a> <a href="#0" class="color-name blue"> <span>Blue</span>
                              </a> <a href="#0" class="color-name black">
                                <span>Black</span> </a> </div>
                            <div class="add-product">
                              <h6>Qty:</h6>
                              <div class="button-group">
                                <div class="qtySelector text-center"> <span
                                  class="decreaseQty"><i
                                  class="flaticon-minus"></i> </span> <input
                                  type="number" class="qtyValue" value="1" />
                                  <span class="increaseQty"> <i
                                    class="flaticon-plus"></i> </span> </div>
                                <button class="btn--primary "> Add to Cart </button>
                              </div>
                            </div>
                            <div class="payment-method"> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_1.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_3.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                              alt=""> </a> </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="products-grid__content"> <a href="cart.html"
                                                          class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart
                                            </span> <span class="two"> <i class="flaticon-shopping-cart"> </i> </span>
                  </a>
                    <div class="ratting"> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> </div>
                    <h5 class="product_name"><a href="shop-details-1.html"> Titan Locket Women </a>
                    </h5>
                    <div class="price d-flex align-content-center justify-content-center">
                      <p>$250</p>
                    </div>
                  </div>
                  <div class="products-grid-one__thumb-box">
                    <p class="products-grid-one__product-varient"> <span class="color"> Blue </span>
                      <img src="http://laravel-internetshop/assets/images/shop/products-img6.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Yellow
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img7.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> green
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img8.jpg" alt="Alt"> </p>
                  </div>
                </div>
                <div class="products-grid-one">
                  <div class="products-grid-one__product-image"> <a href="shop-details-1.html"
                                                                    class="d-block products-grid__image_holder"> <img
                    class="products-grid-one__mainimage products-grid-one__first-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img12.jpg" alt="Alt"> <img
                    class="products-grid-one__hover-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img11.jpg" alt="Alt"> </a>
                    <div class="products-grid__usefull-links">
                      <ul>
                        <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                            wishlist</span> </a> </li>
                        <li><a href="compare.html"> <i
                          class="flaticon-left-and-right-arrows"></i> <span>
                                                            compare</span> </a> </li>
                        <li><a href="#view-popup6" class="popup_link"> <i
                          class="flaticon-visibility"></i><span> quick view</span>
                        </a> </li>
                      </ul>
                    </div>
                  </div>
                  <div id="view-popup6" class="product-gird__quick-view-popup mfp-hide">
                    <div class="container">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                          <div class="quick-view__left-content">
                            <div class="tabs">
                              <div class="popup-product-thumb-box">
                                <ul>
                                  <li class="tab-nav popup-product-thumb"> <a
                                    href="#ttab1101"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img9.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#ttab22r2"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img10.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#ttaby333"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img11.jpg"
                                    alt="img"> </a> </li>
                                </ul>
                              </div>
                              <div class="popup-product-main-image-box">
                                <div id="ttab1101" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img9.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="ttab22r2" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img10.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="ttaby333" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img11.jpg"
                                    alt="img"> </div>
                                </div> <button class="prev"> <i
                                class="flaticon-back"></i> </button> <button
                                class="next"> <i class="flaticon-next"></i>
                              </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="popup-right-content">
                            <h3>Gold Bracelet Girl </h3>
                            <div class="ratting"> <i class="flaticon-star"></i> <i
                              class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <i class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <span>(100)</span> </div>
                            <p class="text"> Hydrating Plumping Intense Shine Lip Colour
                            </p>
                            <div class="price">
                              <h2> $65 USD <del> $50 USD</del></h2>
                              <h6> In stuck</h6>
                            </div>
                            <div class="color-varient"> <a href="#0"
                                                           class="color-name pink"> <span>Pink</span> </a> <a
                              href="#0" class="color-name red"> <span>Red</span> </a>
                              <a href="#0" class="color-name yellow"><span>Yellow</span>
                              </a> <a href="#0" class="color-name blue"> <span>Blue</span>
                              </a> <a href="#0" class="color-name black">
                                <span>Black</span> </a> </div>
                            <div class="add-product">
                              <h6>Qty:</h6>
                              <div class="button-group">
                                <div class="qtySelector text-center"> <span
                                  class="decreaseQty"><i
                                  class="flaticon-minus"></i> </span> <input
                                  type="number" class="qtyValue" value="1" />
                                  <span class="increaseQty"> <i
                                    class="flaticon-plus"></i> </span> </div>
                                <button class="btn--primary "> Add to Cart </button>
                              </div>
                            </div>
                            <div class="payment-method"> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_1.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_3.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                              alt=""> </a> </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="products-grid__content"> <a href="cart.html"
                                                          class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart
                                            </span> <span class="two"> <i class="flaticon-shopping-cart"> </i> </span>
                  </a>
                    <div class="ratting"> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> </div>
                    <h5 class="product_name"><a href="shop-details-1.html">Gold Bracelet Girl </a>
                    </h5>
                    <div class="price d-flex align-content-center justify-content-center">
                      <p>$150</p>
                    </div>
                  </div>
                  <div class="products-grid-one__thumb-box">
                    <p class="products-grid-one__product-varient"> <span class="color"> Blue </span>
                      <img src="http://laravel-internetshop/assets/images/shop/products-img12.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Green
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img11.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Black
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img10.jpg" alt="Alt"> </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-pane fade" id="pills-new-arrivals" role="tabpanel"
                 aria-labelledby="pills-new-arrivals-tab">
              <div class="catagory-slider">
                <div class="products-grid-one">
                  <div class="products-grid-one__product-image"> <a href="shop-details-1.html"
                                                                    class="d-block products-grid__image_holder"> <img
                    class="products-grid-one__mainimage products-grid-one__first-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img7.jpg" alt="Alt"> <img
                    class="products-grid-one__hover-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg" alt="Alt"> </a>
                    <div class="products-grid__usefull-links">
                      <ul>
                        <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                            wishlist</span> </a> </li>
                        <li><a href="compare.html"> <i
                          class="flaticon-left-and-right-arrows"></i> <span>
                                                            compare</span> </a> </li>
                        <li><a href="#view-popup7" class="popup_link"> <i
                          class="flaticon-visibility"></i><span> quick view</span>
                        </a> </li>
                      </ul>
                    </div>
                  </div>
                  <div id="view-popup7" class="product-gird__quick-view-popup mfp-hide">
                    <div class="container">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                          <div class="quick-view__left-content">
                            <div class="tabs">
                              <div class="popup-product-thumb-box">
                                <ul>
                                  <li class="tab-nav popup-product-thumb"> <a
                                    href="#stab11"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#stab22"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#stab33"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                                    alt="img"> </a> </li>
                                </ul>
                              </div>
                              <div class="popup-product-main-image-box">
                                <div id="stab11" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="stab22" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="stab33" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                                    alt="img"> </div>
                                </div> <button class="prev"> <i
                                class="flaticon-back"></i> </button> <button
                                class="next"> <i class="flaticon-next"></i>
                              </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="popup-right-content">
                            <h3>Cute Blue Earring</h3>
                            <div class="ratting"> <i class="flaticon-star"></i> <i
                              class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <i class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <span>(100)</span> </div>
                            <p class="text"> Hydrating Plumping Intense Shine Lip Colour
                            </p>
                            <div class="price">
                              <h2> $55 USD <del> $50 USD</del></h2>
                              <h6> In stuck</h6>
                            </div>
                            <div class="color-varient"> <a href="#0"
                                                           class="color-name pink"> <span>Pink</span> </a> <a
                              href="#0" class="color-name red"> <span>Red</span> </a>
                              <a href="#0" class="color-name yellow"><span>Yellow</span>
                              </a> <a href="#0" class="color-name blue"> <span>Blue</span>
                              </a> <a href="#0" class="color-name black">
                                <span>Black</span> </a> </div>
                            <div class="add-product">
                              <h6>Qty:</h6>
                              <div class="button-group">
                                <div class="qtySelector text-center"> <span
                                  class="decreaseQty"><i
                                  class="flaticon-minus"></i> </span> <input
                                  type="number" class="qtyValue" value="1" />
                                  <span class="increaseQty"> <i
                                    class="flaticon-plus"></i> </span> </div>
                                <button class="btn--primary "> Add to Cart </button>
                              </div>
                            </div>
                            <div class="payment-method"> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_1.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_3.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                              alt=""> </a> </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="products-grid__content"> <a href="cart.html"
                                                          class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart
                                            </span> <span class="two"> <i class="flaticon-shopping-cart"> </i> </span>
                  </a>
                    <div class="ratting"> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> </div>
                    <h5 class="product_name"><a href="shop-details-1.html">Cute Blue Earring</a>
                    </h5>
                    <div class="price d-flex align-content-center justify-content-center">
                      <p>$2909</p>
                    </div>
                  </div>
                  <div class="products-grid-one__thumb-box">
                    <p class="products-grid-one__product-varient"> <span class="color"> Aero </span>
                      <img src="http://laravel-internetshop/assets/images/shop/products-img7.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color">Amber </span>
                      <img src="http://laravel-internetshop/assets/images/shop/products-img8.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Aqua </span>
                      <img src="http://laravel-internetshop/assets/images/shop/products-img9.jpg" alt="Alt"> </p>
                  </div>
                </div>
                <div class="products-grid-one">
                  <div class="products-grid-one__product-image">
                    <div class="products-grid-one__badge-box"> <span
                      class="bg_black badge discount">-60%</span> </div> <a
                    href="shop-details-1.html" class="d-block products-grid__image_holder"> <img
                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg" alt="Alt"> </a>
                    <div class="products-grid__usefull-links">
                      <ul>
                        <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                            wishlist</span> </a> </li>
                        <li><a href="compare.html"> <i
                          class="flaticon-left-and-right-arrows"></i> <span>
                                                            compare</span> </a> </li>
                        <li><a href="#view-popup8" class="popup_link"> <i
                          class="flaticon-visibility"></i> <span> quick
                                                            view</span></a> </li>
                      </ul>
                    </div>
                  </div>
                  <div id="view-popup8" class="product-gird__quick-view-popup mfp-hide">
                    <div class="container">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                          <div class="quick-view__left-content">
                            <div class="tabs">
                              <div class="popup-product-thumb-box">
                                <ul>
                                  <li class="tab-nav popup-product-thumb"> <a
                                    href="#stabi111"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#stabh222"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#stabr333"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                    alt="img"> </a> </li>
                                </ul>
                              </div>
                              <div class="popup-product-main-image-box">
                                <div id="stabi111" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="stabh222" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="stabr333" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                    alt="img"> </div>
                                </div> <button class="prev"> <i
                                class="flaticon-back"></i> </button> <button
                                class="next"> <i class="flaticon-next"></i>
                              </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="popup-right-content">
                            <h3>Colored Locket Girl</h3>
                            <div class="ratting"> <i class="flaticon-star"></i> <i
                              class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <i class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <span>(100)</span> </div>
                            <p class="text"> Hydrating Plumping Intense Shine Lip Colour
                            </p>
                            <div class="price">
                              <h2> $65 USD <del> $50 USD</del></h2>
                              <h6> In stuck</h6>
                            </div>
                            <div class="color-varient"> <a href="#0"
                                                           class="color-name pink"> <span>Pink</span> </a> <a
                              href="#0" class="color-name red"> <span>Red</span> </a>
                              <a href="#0" class="color-name yellow"><span>Yellow</span>
                              </a> <a href="#0" class="color-name blue"> <span>Blue</span>
                              </a> <a href="#0" class="color-name black">
                                <span>Black</span> </a> </div>
                            <div class="add-product">
                              <h6>Qty:</h6>
                              <div class="button-group">
                                <div class="qtySelector text-center"> <span
                                  class="decreaseQty"><i
                                  class="flaticon-minus"></i> </span> <input
                                  type="number" class="qtyValue" value="1" />
                                  <span class="increaseQty"> <i
                                    class="flaticon-plus"></i> </span> </div>
                                <button class="btn--primary "> Add to Cart </button>
                              </div>
                            </div>
                            <div class="payment-method"> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_1.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_3.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                              alt=""> </a> </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="products-grid__content"> <a href="cart.html"
                                                          class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart
                                            </span> <span class="two"> <i class="flaticon-shopping-cart"> </i> </span>
                  </a>
                    <div class="ratting"> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> </div>
                    <h5 class="product_name"><a href="shop-details-1.html">Colored Locket Girl</a>
                    </h5>
                    <div class="price d-flex align-content-center justify-content-center"> <span
                      class="pe-1"><del> $200.00</del></span>
                      <p>$140</p>
                    </div>
                  </div>
                </div>
                <div class="products-grid-one">
                  <div class="products-grid-one__product-image"> <a href="shop-details-1.html"
                                                                    class="d-block products-grid__image_holder"> <img
                    class="products-grid-one__mainimage products-grid-one__first-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img9.jpg" alt="Alt"> <img
                    class="products-grid-one__hover-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img10.jpg" alt="Alt"> </a>
                    <div class="products-grid__usefull-links">
                      <ul>
                        <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                            wishlist</span> </a> </li>
                        <li><a href="compare.html"> <i
                          class="flaticon-left-and-right-arrows"></i> <span>
                                                            compare</span> </a> </li>
                        <li><a href="#view-popup9" class="popup_link"> <i
                          class="flaticon-visibility"></i><span> quick view</span>
                        </a> </li>
                      </ul>
                    </div>
                  </div>
                  <div id="view-popup9" class="product-gird__quick-view-popup mfp-hide">
                    <div class="container">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                          <div class="quick-view__left-content">
                            <div class="tabs">
                              <div class="popup-product-thumb-box">
                                <ul>
                                  <li class="tab-nav popup-product-thumb"> <a
                                    href="#stab1111"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#stab2222"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img7.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#stab3333"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img8.jpg"
                                    alt="img"> </a> </li>
                                </ul>
                              </div>
                              <div class="popup-product-main-image-box">
                                <div id="stab1111" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="stab2222" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img7.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="stab3333" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img8.jpg"
                                    alt="img"> </div>
                                </div> <button class="prev"> <i
                                class="flaticon-back"></i> </button> <button
                                class="next"> <i class="flaticon-next"></i>
                              </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="popup-right-content">
                            <h3>Pure Diamond Set-1 </h3>
                            <div class="ratting"> <i class="flaticon-star"></i> <i
                              class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <i class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <span>(100)</span> </div>
                            <p class="text"> Hydrating Plumping Intense Shine Lip Colour
                            </p>
                            <div class="price">
                              <h2> $65 USD <del> $50 USD</del></h2>
                              <h6> In stuck</h6>
                            </div>
                            <div class="color-varient"> <a href="#0"
                                                           class="color-name pink"> <span>Pink</span> </a> <a
                              href="#0" class="color-name red"> <span>Red</span> </a>
                              <a href="#0" class="color-name yellow"><span>Yellow</span>
                              </a> <a href="#0" class="color-name blue"> <span>Blue</span>
                              </a> <a href="#0" class="color-name black">
                                <span>Black</span> </a> </div>
                            <div class="add-product">
                              <h6>Qty:</h6>
                              <div class="button-group">
                                <div class="qtySelector text-center"> <span
                                  class="decreaseQty"><i
                                  class="flaticon-minus"></i> </span> <input
                                  type="number" class="qtyValue" value="1" />
                                  <span class="increaseQty"> <i
                                    class="flaticon-plus"></i> </span> </div>
                                <button class="btn--primary "> Add to Cart </button>
                              </div>
                            </div>
                            <div class="payment-method"> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_1.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_3.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                              alt=""> </a> </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="products-grid__content"> <a href="cart.html"
                                                          class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart
                                            </span> <span class="two"> <i class="flaticon-shopping-cart"> </i> </span>
                  </a>
                    <div class="ratting"> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> </div>
                    <h5 class="product_name"><a href="shop-details-1.html">Pure Diamond Set-1 </a>
                    </h5>
                    <div class="price d-flex align-content-center justify-content-center">
                      <p>$170</p>
                    </div>
                  </div>
                  <div class="products-grid-one__thumb-box">
                    <p class="products-grid-one__product-varient"> <span class="color"> Auburn
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img5.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Beige
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img6.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Bistre
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img7.jpg" alt="Alt"> </p>
                  </div>
                </div>
                <div class="products-grid-one">
                  <div class="products-grid-one__product-image">
                    <div class="products-grid-one__badge-box"> <span
                      class="bg_base badge new ">New</span> <span
                      class="bg_black badge discount">-40%</span> </div> <a
                    href="shop-details-1.html" class="d-block products-grid__image_holder"> <img
                    class="products-grid-one__hover-img now-main"
                    src="http://laravel-internetshop/assets/images/shop/products-img8.jpg" alt="Alt"> </a>
                    <div class="products-grid__usefull-links">
                      <ul>
                        <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                            wishlist</span> </a> </li>
                        <li><a href="compare.html"> <i
                          class="flaticon-left-and-right-arrows"></i> <span>
                                                            compare</span> </a> </li>
                        <li><a href="#view-popup10" class="popup_link"> <i
                          class="flaticon-visibility"></i><span> quick view</span>
                        </a> </li>
                      </ul>
                    </div>
                  </div>
                  <div id="view-popup10" class="product-gird__quick-view-popup mfp-hide">
                    <div class="container">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                          <div class="quick-view__left-content">
                            <div class="tabs">
                              <div class="popup-product-thumb-box">
                                <ul>
                                  <li class="tab-nav popup-product-thumb"> <a
                                    href="#ttab1"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#ttab2"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img7.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#ttab3"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img8.jpg"
                                    alt="img"> </a> </li>
                                </ul>
                              </div>
                              <div class="popup-product-main-image-box">
                                <div id="ttab1" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="ttab2" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img7.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="ttab3" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img8.jpg"
                                    alt="img"> </div>
                                </div> <button class="prev"> <i
                                class="flaticon-back"></i> </button> <button
                                class="next"> <i class="flaticon-next"></i>
                              </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="popup-right-content">
                            <h3>Neck Set Wedding </h3>
                            <div class="ratting"> <i class="flaticon-star"></i> <i
                              class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <i class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <span>(100)</span> </div>
                            <p class="text"> Hydrating Plumping Intense Shine Lip Colour
                            </p>
                            <div class="price">
                              <h2> $65 USD <del> $50 USD</del></h2>
                              <h6> In stuck</h6>
                            </div>
                            <div class="color-varient"> <a href="#0"
                                                           class="color-name pink"> <span>Pink</span> </a> <a
                              href="#0" class="color-name red"> <span>Red</span> </a>
                              <a href="#0" class="color-name yellow"><span>Yellow</span>
                              </a> <a href="#0" class="color-name blue"> <span>Blue</span>
                              </a> <a href="#0" class="color-name black">
                                <span>Black</span> </a> </div>
                            <div class="add-product">
                              <h6>Qty:</h6>
                              <div class="button-group">
                                <div class="qtySelector text-center"> <span
                                  class="decreaseQty"><i
                                  class="flaticon-minus"></i> </span> <input
                                  type="number" class="qtyValue" value="1" />
                                  <span class="increaseQty"> <i
                                    class="flaticon-plus"></i> </span> </div>
                                <button class="btn--primary "> Add to Cart </button>
                              </div>
                            </div>
                            <div class="payment-method"> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_1.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_3.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                              alt=""> </a> </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="products-grid__content"> <a href="cart.html"
                                                          class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart
                                            </span> <span class="two"> <i class="flaticon-shopping-cart"> </i> </span>
                  </a>
                    <div class="ratting"> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> </div>
                    <h5 class="product_name"><a href="shop-details-1.html">Neck Set Wedding </a>
                    </h5>
                    <div class="price d-flex align-content-center justify-content-center"> <span
                      class="pe-1"><del> $200.00</del></span>
                      <p>$160</p>
                    </div>
                  </div>
                  <div class="products-grid-one__thumb-box">
                    <p class="products-grid-one__product-varient"> <span class="color"> Auburn
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img9.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Beige
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img10.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Bistre
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img11.jpg" alt="Alt"> </p>
                  </div>
                </div>
                <div class="products-grid-one">
                  <div class="products-grid-one__product-image"> <a href="shop-details-1.html"
                                                                    class="d-block products-grid__image_holder"> <img
                    class="products-grid-one__mainimage products-grid-one__first-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img11.jpg" alt="Alt"> <img
                    class="products-grid-one__hover-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img8.jpg" alt="Alt"> </a>
                    <div class="products-grid__usefull-links">
                      <ul>
                        <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                            wishlist</span> </a> </li>
                        <li><a href="compare.html"> <i
                          class="flaticon-left-and-right-arrows"></i> <span>
                                                            compare</span> </a> </li>
                        <li><a href="#view-popup11" class="popup_link"> <i
                          class="flaticon-visibility"></i><span> quick view</span>
                        </a> </li>
                      </ul>
                    </div>
                  </div>
                  <div id="view-popup11" class="product-gird__quick-view-popup mfp-hide">
                    <div class="container">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                          <div class="quick-view__left-content">
                            <div class="tabs">
                              <div class="popup-product-thumb-box">
                                <ul>
                                  <li class="tab-nav popup-product-thumb"> <a
                                    href="#ttab11"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img1.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#ttab22"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#ttab33"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                    alt="img"> </a> </li>
                                </ul>
                              </div>
                              <div class="popup-product-main-image-box">
                                <div id="ttab11" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img1.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="ttab22" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="ttab33" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                    alt="img"> </div>
                                </div> <button class="prev"> <i
                                class="flaticon-back"></i> </button> <button
                                class="next"> <i class="flaticon-next"></i>
                              </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="popup-right-content">
                            <h3>Gold Diamond Ring </h3>
                            <div class="ratting"> <i class="flaticon-star"></i> <i
                              class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <i class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <span>(100)</span> </div>
                            <p class="text"> Hydrating Plumping Intense Shine Lip Colour
                            </p>
                            <div class="price">
                              <h2> $65 USD <del> $50 USD</del></h2>
                              <h6> In stuck</h6>
                            </div>
                            <div class="color-varient"> <a href="#0"
                                                           class="color-name pink"> <span>Pink</span> </a> <a
                              href="#0" class="color-name red"> <span>Red</span> </a>
                              <a href="#0" class="color-name yellow"><span>Yellow</span>
                              </a> <a href="#0" class="color-name blue"> <span>Blue</span>
                              </a> <a href="#0" class="color-name black">
                                <span>Black</span> </a> </div>
                            <div class="add-product">
                              <h6>Qty:</h6>
                              <div class="button-group">
                                <div class="qtySelector text-center"> <span
                                  class="decreaseQty"><i
                                  class="flaticon-minus"></i> </span> <input
                                  type="number" class="qtyValue" value="1" />
                                  <span class="increaseQty"> <i
                                    class="flaticon-plus"></i> </span> </div>
                                <button class="btn--primary "> Add to Cart </button>
                              </div>
                            </div>
                            <div class="payment-method"> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_1.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_3.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                              alt=""> </a> </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="products-grid__content"> <a href="cart.html"
                                                          class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart
                                            </span> <span class="two"> <i class="flaticon-shopping-cart"> </i> </span>
                  </a>
                    <div class="ratting"> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> </div>
                    <h5 class="product_name"><a href="shop-details-1.html"> Gold Diamond Ring </a>
                    </h5>
                    <div class="price d-flex align-content-center justify-content-center">
                      <p>$200</p>
                    </div>
                  </div>
                  <div class="products-grid-one__thumb-box">
                    <p class="products-grid-one__product-varient"> <span class="color"> Blue </span>
                      <img src="http://laravel-internetshop/assets/images/shop/products-img10.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Green
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img11.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Black
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img12.jpg" alt="Alt"> </p>
                  </div>
                </div>
                <div class="products-grid-one">
                  <div class="products-grid-one__product-image"> <a href="shop-details-1.html"
                                                                    class="d-block products-grid__image_holder"> <img
                    class="products-grid-one__mainimage products-grid-one__first-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img12.jpg" alt="Alt"> <img
                    class="products-grid-one__hover-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img11.jpg" alt="Alt"> </a>
                    <div class="products-grid__usefull-links">
                      <ul>
                        <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                            wishlist</span> </a> </li>
                        <li><a href="compare.html"> <i
                          class="flaticon-left-and-right-arrows"></i> <span>
                                                            compare</span> </a> </li>
                        <li><a href="#view-popup12" class="popup_link"> <i
                          class="flaticon-visibility"></i><span> quick view</span>
                        </a> </li>
                      </ul>
                    </div>
                  </div>
                  <div id="view-popup12" class="product-gird__quick-view-popup mfp-hide">
                    <div class="container">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                          <div class="quick-view__left-content">
                            <div class="tabs">
                              <div class="popup-product-thumb-box">
                                <ul>
                                  <li class="tab-nav popup-product-thumb"> <a
                                    href="#ttab1110"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img9.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#ttab222"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img10.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#ttab333"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img11.jpg"
                                    alt="img"> </a> </li>
                                </ul>
                              </div>
                              <div class="popup-product-main-image-box">
                                <div id="ttab1110" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img9.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="ttab222" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img10.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="ttab333" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img11.jpg"
                                    alt="img"> </div>
                                </div> <button class="prev"> <i
                                class="flaticon-back"></i> </button> <button
                                class="next"> <i class="flaticon-next"></i>
                              </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="popup-right-content">
                            <h3>Gold Bracelet Girl </h3>
                            <div class="ratting"> <i class="flaticon-star"></i> <i
                              class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <i class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <span>(100)</span> </div>
                            <p class="text"> Hydrating Plumping Intense Shine Lip Colour
                            </p>
                            <div class="price">
                              <h2> $65 USD <del> $50 USD</del></h2>
                              <h6> In stuck</h6>
                            </div>
                            <div class="color-varient"> <a href="#0"
                                                           class="color-name pink"> <span>Pink</span> </a> <a
                              href="#0" class="color-name red"> <span>Red</span> </a>
                              <a href="#0" class="color-name yellow"><span>Yellow</span>
                              </a> <a href="#0" class="color-name blue"> <span>Blue</span>
                              </a> <a href="#0" class="color-name black">
                                <span>Black</span> </a> </div>
                            <div class="add-product">
                              <h6>Qty:</h6>
                              <div class="button-group">
                                <div class="qtySelector text-center"> <span
                                  class="decreaseQty"><i
                                  class="flaticon-minus"></i> </span> <input
                                  type="number" class="qtyValue" value="1" />
                                  <span class="increaseQty"> <i
                                    class="flaticon-plus"></i> </span> </div>
                                <button class="btn--primary "> Add to Cart </button>
                              </div>
                            </div>
                            <div class="payment-method"> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_1.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_3.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                              alt=""> </a> </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="products-grid__content"> <a href="cart.html"
                                                          class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart
                                            </span> <span class="two"> <i class="flaticon-shopping-cart"> </i> </span>
                  </a>
                    <div class="ratting"> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> </div>
                    <h5 class="product_name"><a href="shop-details-1.html">Gold Bracelet Girl </a>
                    </h5>
                    <div class="price d-flex align-content-center justify-content-center">
                      <p>$150</p>
                    </div>
                  </div>
                  <div class="products-grid-one__thumb-box">
                    <p class="products-grid-one__product-varient"> <span class="color"> Blue </span>
                      <img src="http://laravel-internetshop/assets/images/shop/products-img12.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Green
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img11.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Black
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img10.jpg" alt="Alt"> </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-pane fade" id="pills-top-rated" role="tabpanel"
                 aria-labelledby="pills-top-rated-tab">
              <div class="catagory-slider">
                <div class="products-grid-one">
                  <div class="products-grid-one__product-image">
                    <div class="products-grid-one__badge-box"> <span
                      class="bg_black badge discount">-30%</span> </div> <a
                    href="shop-details-1.html" class="d-block products-grid__image_holder"> <img
                    class="products-grid-one__mainimage products-grid-one__first-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img7.jpg" alt="Alt"> <img
                    class="products-grid-one__hover-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg" alt="Alt"> </a>
                    <div class="products-grid__usefull-links">
                      <ul>
                        <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                            wishlist</span> </a> </li>
                        <li><a href="compare.html"> <i
                          class="flaticon-left-and-right-arrows"></i> <span>
                                                            compare</span> </a> </li>
                        <li><a href="#view-popup13" class="popup_link"> <i
                          class="flaticon-visibility"></i><span> quick view</span>
                        </a> </li>
                      </ul>
                    </div>
                  </div>
                  <div id="view-popup13" class="product-gird__quick-view-popup mfp-hide">
                    <div class="container">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                          <div class="quick-view__left-content">
                            <div class="tabs">
                              <div class="popup-product-thumb-box">
                                <ul>
                                  <li class="tab-nav popup-product-thumb"> <a
                                    href="#stab11"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#stab22"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#stab33"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                                    alt="img"> </a> </li>
                                </ul>
                              </div>
                              <div class="popup-product-main-image-box">
                                <div id="stab11" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="stab22" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="stab33" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                                    alt="img"> </div>
                                </div> <button class="prev"> <i
                                class="flaticon-back"></i> </button> <button
                                class="next"> <i class="flaticon-next"></i>
                              </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="popup-right-content">
                            <h3>Cute Blue Earring</h3>
                            <div class="ratting"> <i class="flaticon-star"></i> <i
                              class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <i class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <span>(100)</span> </div>
                            <p class="text"> Hydrating Plumping Intense Shine Lip Colour
                            </p>
                            <div class="price">
                              <h2> $55 USD <del> $50 USD</del></h2>
                              <h6> In stuck</h6>
                            </div>
                            <div class="color-varient"> <a href="#0"
                                                           class="color-name pink"> <span>Pink</span> </a> <a
                              href="#0" class="color-name red"> <span>Red</span> </a>
                              <a href="#0" class="color-name yellow"><span>Yellow</span>
                              </a> <a href="#0" class="color-name blue"> <span>Blue</span>
                              </a> <a href="#0" class="color-name black">
                                <span>Black</span> </a> </div>
                            <div class="add-product">
                              <h6>Qty:</h6>
                              <div class="button-group">
                                <div class="qtySelector text-center"> <span
                                  class="decreaseQty"><i
                                  class="flaticon-minus"></i> </span> <input
                                  type="number" class="qtyValue" value="1" />
                                  <span class="increaseQty"> <i
                                    class="flaticon-plus"></i> </span> </div>
                                <button class="btn--primary "> Add to Cart </button>
                              </div>
                            </div>
                            <div class="payment-method"> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_1.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_3.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                              alt=""> </a> </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="products-grid__content"> <a href="cart.html"
                                                          class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart
                                            </span> <span class="two"> <i class="flaticon-shopping-cart"> </i> </span>
                  </a>
                    <div class="ratting"> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> </div>
                    <h5 class="product_name"><a href="shop-details-1.html">Cute Blue Earring</a>
                    </h5>
                    <div class="price d-flex align-content-center justify-content-center">
                      <p>$2909</p>
                    </div>
                  </div>
                  <div class="products-grid-one__thumb-box">
                    <p class="products-grid-one__product-varient"> <span class="color"> Aero </span>
                      <img src="http://laravel-internetshop/assets/images/shop/products-img7.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color">Amber </span>
                      <img src="http://laravel-internetshop/assets/images/shop/products-img8.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Aqua </span>
                      <img src="http://laravel-internetshop/assets/images/shop/products-img9.jpg" alt="Alt"> </p>
                  </div>
                </div>
                <div class="products-grid-one">
                  <div class="products-grid-one__product-image"> <a href="shop-details-1.html"
                                                                    class="d-block products-grid__image_holder"> <img
                    class="products-grid-one__mainimage products-grid-one__first-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img8.jpg" alt="Alt"> <img
                    class="products-grid-one__hover-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg" alt="Alt"> </a>
                    <div class="products-grid__usefull-links">
                      <ul>
                        <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                            wishlist</span> </a> </li>
                        <li><a href="compare.html"> <i
                          class="flaticon-left-and-right-arrows"></i> <span>
                                                            compare</span> </a> </li>
                        <li><a href="#view-popup14" class="popup_link"> <i
                          class="flaticon-visibility"></i> <span> quick
                                                            view</span></a> </li>
                      </ul>
                    </div>
                  </div>
                  <div id="view-popup14" class="product-gird__quick-view-popup mfp-hide">
                    <div class="container">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                          <div class="quick-view__left-content">
                            <div class="tabs">
                              <div class="popup-product-thumb-box">
                                <ul>
                                  <li class="tab-nav popup-product-thumb"> <a
                                    href="#stabk111"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#stabj222"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#stabm333"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                    alt="img"> </a> </li>
                                </ul>
                              </div>
                              <div class="popup-product-main-image-box">
                                <div id="stabk111" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="stabj222" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="stabm333" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                    alt="img"> </div>
                                </div> <button class="prev"> <i
                                class="flaticon-back"></i> </button> <button
                                class="next"> <i class="flaticon-next"></i>
                              </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="popup-right-content">
                            <h3>Colored Locket Girl</h3>
                            <div class="ratting"> <i class="flaticon-star"></i> <i
                              class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <i class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <span>(100)</span> </div>
                            <p class="text"> Hydrating Plumping Intense Shine Lip Colour
                            </p>
                            <div class="price">
                              <h2> $65 USD <del> $50 USD</del></h2>
                              <h6> In stuck</h6>
                            </div>
                            <div class="color-varient"> <a href="#0"
                                                           class="color-name pink"> <span>Pink</span> </a> <a
                              href="#0" class="color-name red"> <span>Red</span> </a>
                              <a href="#0" class="color-name yellow"><span>Yellow</span>
                              </a> <a href="#0" class="color-name blue"> <span>Blue</span>
                              </a> <a href="#0" class="color-name black">
                                <span>Black</span> </a> </div>
                            <div class="add-product">
                              <h6>Qty:</h6>
                              <div class="button-group">
                                <div class="qtySelector text-center"> <span
                                  class="decreaseQty"><i
                                  class="flaticon-minus"></i> </span> <input
                                  type="number" class="qtyValue" value="1" />
                                  <span class="increaseQty"> <i
                                    class="flaticon-plus"></i> </span> </div>
                                <button class="btn--primary "> Add to Cart </button>
                              </div>
                            </div>
                            <div class="payment-method"> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_1.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_3.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                              alt=""> </a> </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="products-grid__content"> <a href="cart.html"
                                                          class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart
                                            </span> <span class="two"> <i class="flaticon-shopping-cart"> </i> </span>
                  </a>
                    <div class="ratting"> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> </div>
                    <h5 class="product_name"><a href="shop-details-1.html">Colored Locket Girl</a>
                    </h5>
                    <div class="price d-flex align-content-center justify-content-center"> <span
                      class="pe-1"><del> $200.00</del></span>
                      <p>$140</p>
                    </div>
                  </div>
                  <div class="products-grid-one__thumb-box">
                    <p class="products-grid-one__product-varient"> <span class="color"> Aero </span>
                      <img src="http://laravel-internetshop/assets/images/shop/products-img2.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Amber
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img3.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Aqua </span>
                      <img src="http://laravel-internetshop/assets/images/shop/products-img4.jpg" alt="Alt"> </p>
                  </div>
                </div>
                <div class="products-grid-one">
                  <div class="products-grid-one__product-image"> <a href="shop-details-1.html"
                                                                    class="d-block products-grid__image_holder"> <img
                    class="products-grid-one__mainimage products-grid-one__first-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img9.jpg" alt="Alt"> <img
                    class="products-grid-one__hover-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img10.jpg" alt="Alt"> </a>
                    <div class="products-grid__usefull-links">
                      <ul>
                        <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                            wishlist</span> </a> </li>
                        <li><a href="compare.html"> <i
                          class="flaticon-left-and-right-arrows"></i> <span>
                                                            compare</span> </a> </li>
                        <li><a href="#view-popup15" class="popup_link"> <i
                          class="flaticon-visibility"></i><span> quick view</span>
                        </a> </li>
                      </ul>
                    </div>
                  </div>
                  <div id="view-popup15" class="product-gird__quick-view-popup mfp-hide">
                    <div class="container">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                          <div class="quick-view__left-content">
                            <div class="tabs">
                              <div class="popup-product-thumb-box">
                                <ul>
                                  <li class="tab-nav popup-product-thumb"> <a
                                    href="#stab1111"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#stab2222"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img7.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#stab3333"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img8.jpg"
                                    alt="img"> </a> </li>
                                </ul>
                              </div>
                              <div class="popup-product-main-image-box">
                                <div id="stab1111" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="stab2222" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img7.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="stab3333" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img8.jpg"
                                    alt="img"> </div>
                                </div> <button class="prev"> <i
                                class="flaticon-back"></i> </button> <button
                                class="next"> <i class="flaticon-next"></i>
                              </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="popup-right-content">
                            <h3>Pure Diamond Set-1 </h3>
                            <div class="ratting"> <i class="flaticon-star"></i> <i
                              class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <i class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <span>(100)</span> </div>
                            <p class="text"> Hydrating Plumping Intense Shine Lip Colour
                            </p>
                            <div class="price">
                              <h2> $65 USD <del> $50 USD</del></h2>
                              <h6> In stuck</h6>
                            </div>
                            <div class="color-varient"> <a href="#0"
                                                           class="color-name pink"> <span>Pink</span> </a> <a
                              href="#0" class="color-name red"> <span>Red</span> </a>
                              <a href="#0" class="color-name yellow"><span>Yellow</span>
                              </a> <a href="#0" class="color-name blue"> <span>Blue</span>
                              </a> <a href="#0" class="color-name black">
                                <span>Black</span> </a> </div>
                            <div class="add-product">
                              <h6>Qty:</h6>
                              <div class="button-group">
                                <div class="qtySelector text-center"> <span
                                  class="decreaseQty"><i
                                  class="flaticon-minus"></i> </span> <input
                                  type="number" class="qtyValue" value="1" />
                                  <span class="increaseQty"> <i
                                    class="flaticon-plus"></i> </span> </div>
                                <button class="btn--primary "> Add to Cart </button>
                              </div>
                            </div>
                            <div class="payment-method"> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_1.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_3.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                              alt=""> </a> </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="products-grid__content"> <a href="cart.html"
                                                          class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart
                                            </span> <span class="two"> <i class="flaticon-shopping-cart"> </i> </span>
                  </a>
                    <div class="ratting"> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> </div>
                    <h5 class="product_name"><a href="shop-details-1.html">Pure Diamond Set-1 </a>
                    </h5>
                    <div class="price d-flex align-content-center justify-content-center">
                      <p>$170</p>
                    </div>
                  </div>
                  <div class="products-grid-one__thumb-box">
                    <p class="products-grid-one__product-varient"> <span class="color"> Auburn
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img5.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Beige
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img6.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Bistre
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img7.jpg" alt="Alt"> </p>
                  </div>
                </div>
                <div class="products-grid-one">
                  <div class="products-grid-one__product-image">
                    <div class="products-grid-one__badge-box"> <span
                      class="bg_base badge new ">New</span> <span
                      class="bg_black badge discount">-40%</span> </div> <a
                    href="shop-details-1.html" class="d-block products-grid__image_holder"> <img
                    class="products-grid-one__mainimage products-grid-one__first-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img10.jpg" alt="Alt"> <img
                    class="products-grid-one__hover-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img8.jpg" alt="Alt"> </a>
                    <div class="products-grid__usefull-links">
                      <ul>
                        <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                            wishlist</span> </a> </li>
                        <li><a href="compare.html"> <i
                          class="flaticon-left-and-right-arrows"></i> <span>
                                                            compare</span> </a> </li>
                        <li><a href="#view-popup16" class="popup_link"> <i
                          class="flaticon-visibility"></i><span> quick view</span>
                        </a> </li>
                      </ul>
                    </div>
                  </div>
                  <div id="view-popup16" class="product-gird__quick-view-popup mfp-hide">
                    <div class="container">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                          <div class="quick-view__left-content">
                            <div class="tabs">
                              <div class="popup-product-thumb-box">
                                <ul>
                                  <li class="tab-nav popup-product-thumb"> <a
                                    href="#ttab1"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#ttab2"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img7.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#ttab3"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img8.jpg"
                                    alt="img"> </a> </li>
                                </ul>
                              </div>
                              <div class="popup-product-main-image-box">
                                <div id="ttab1" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="ttab2" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img7.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="ttab3" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img8.jpg"
                                    alt="img"> </div>
                                </div> <button class="prev"> <i
                                class="flaticon-back"></i> </button> <button
                                class="next"> <i class="flaticon-next"></i>
                              </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="popup-right-content">
                            <h3>Neck Set Wedding </h3>
                            <div class="ratting"> <i class="flaticon-star"></i> <i
                              class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <i class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <span>(100)</span> </div>
                            <p class="text"> Hydrating Plumping Intense Shine Lip Colour
                            </p>
                            <div class="price">
                              <h2> $65 USD <del> $50 USD</del></h2>
                              <h6> In stuck</h6>
                            </div>
                            <div class="color-varient"> <a href="#0"
                                                           class="color-name pink"> <span>Pink</span> </a> <a
                              href="#0" class="color-name red"> <span>Red</span> </a>
                              <a href="#0" class="color-name yellow"><span>Yellow</span>
                              </a> <a href="#0" class="color-name blue"> <span>Blue</span>
                              </a> <a href="#0" class="color-name black">
                                <span>Black</span> </a> </div>
                            <div class="add-product">
                              <h6>Qty:</h6>
                              <div class="button-group">
                                <div class="qtySelector text-center"> <span
                                  class="decreaseQty"><i
                                  class="flaticon-minus"></i> </span> <input
                                  type="number" class="qtyValue" value="1" />
                                  <span class="increaseQty"> <i
                                    class="flaticon-plus"></i> </span> </div>
                                <button class="btn--primary "> Add to Cart </button>
                              </div>
                            </div>
                            <div class="payment-method"> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_1.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_3.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                              alt=""> </a> </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="products-grid__content"> <a href="cart.html"
                                                          class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart
                                            </span> <span class="two"> <i class="flaticon-shopping-cart"> </i> </span>
                  </a>
                    <div class="ratting"> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> </div>
                    <h5 class="product_name"><a href="shop-details-1.html">Neck Set Wedding </a>
                    </h5>
                    <div class="price d-flex align-content-center justify-content-center"> <span
                      class="pe-1"><del> $200.00</del></span>
                      <p>$160</p>
                    </div>
                  </div>
                  <div class="products-grid-one__thumb-box">
                    <p class="products-grid-one__product-varient"> <span class="color"> Auburn
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img9.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Beige
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img10.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Bistre
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img11.jpg" alt="Alt"> </p>
                  </div>
                </div>
                <div class="products-grid-one">
                  <div class="products-grid-one__product-image"> <a href="shop-details-1.html"
                                                                    class="d-block products-grid__image_holder"> <img
                    class="products-grid-one__mainimage products-grid-one__first-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img11.jpg" alt="Alt"> <img
                    class="products-grid-one__hover-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img8.jpg" alt="Alt"> </a>
                    <div class="products-grid__usefull-links">
                      <ul>
                        <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                            wishlist</span> </a> </li>
                        <li><a href="compare.html"> <i
                          class="flaticon-left-and-right-arrows"></i> <span>
                                                            compare</span> </a> </li>
                        <li><a href="#view-popup17" class="popup_link"> <i
                          class="flaticon-visibility"></i><span> quick view</span>
                        </a> </li>
                      </ul>
                    </div>
                  </div>
                  <div id="view-popup17" class="product-gird__quick-view-popup mfp-hide">
                    <div class="container">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                          <div class="quick-view__left-content">
                            <div class="tabs">
                              <div class="popup-product-thumb-box">
                                <ul>
                                  <li class="tab-nav popup-product-thumb"> <a
                                    href="#ttab11"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img1.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#ttab22"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#ttab33"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                    alt="img"> </a> </li>
                                </ul>
                              </div>
                              <div class="popup-product-main-image-box">
                                <div id="ttab11" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img1.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="ttab22" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="ttab33" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                    alt="img"> </div>
                                </div> <button class="prev"> <i
                                class="flaticon-back"></i> </button> <button
                                class="next"> <i class="flaticon-next"></i>
                              </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="popup-right-content">
                            <h3>Gold Diamond Ring </h3>
                            <div class="ratting"> <i class="flaticon-star"></i> <i
                              class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <i class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <span>(100)</span> </div>
                            <p class="text"> Hydrating Plumping Intense Shine Lip Colour
                            </p>
                            <div class="price">
                              <h2> $65 USD <del> $50 USD</del></h2>
                              <h6> In stuck</h6>
                            </div>
                            <div class="color-varient"> <a href="#0"
                                                           class="color-name pink"> <span>Pink</span> </a> <a
                              href="#0" class="color-name red"> <span>Red</span> </a>
                              <a href="#0" class="color-name yellow"><span>Yellow</span>
                              </a> <a href="#0" class="color-name blue"> <span>Blue</span>
                              </a> <a href="#0" class="color-name black">
                                <span>Black</span> </a> </div>
                            <div class="add-product">
                              <h6>Qty:</h6>
                              <div class="button-group">
                                <div class="qtySelector text-center"> <span
                                  class="decreaseQty"><i
                                  class="flaticon-minus"></i> </span> <input
                                  type="number" class="qtyValue" value="1" />
                                  <span class="increaseQty"> <i
                                    class="flaticon-plus"></i> </span> </div>
                                <button class="btn--primary "> Add to Cart </button>
                              </div>
                            </div>
                            <div class="payment-method"> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_1.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_3.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                              alt=""> </a> </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="products-grid__content"> <a href="cart.html"
                                                          class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart
                                            </span> <span class="two"> <i class="flaticon-shopping-cart"> </i> </span>
                  </a>
                    <div class="ratting"> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> </div>
                    <h5 class="product_name"><a href="shop-details-1.html"> Gold Diamond Ring </a>
                    </h5>
                    <div class="price d-flex align-content-center justify-content-center">
                      <p>$200</p>
                    </div>
                  </div>
                  <div class="products-grid-one__thumb-box">
                    <p class="products-grid-one__product-varient"> <span class="color"> Blue </span>
                      <img src="http://laravel-internetshop/assets/images/shop/products-img10.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Green
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img11.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Black
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img12.jpg" alt="Alt"> </p>
                  </div>
                </div>
                <div class="products-grid-one">
                  <div class="products-grid-one__product-image"> <a href="shop-details-1.html"
                                                                    class="d-block products-grid__image_holder"> <img
                    class="products-grid-one__mainimage products-grid-one__first-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img12.jpg" alt="Alt"> <img
                    class="products-grid-one__hover-img"
                    src="http://laravel-internetshop/assets/images/shop/products-img11.jpg" alt="Alt"> </a>
                    <div class="products-grid__usefull-links">
                      <ul>
                        <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                            wishlist</span> </a> </li>
                        <li><a href="compare.html"> <i
                          class="flaticon-left-and-right-arrows"></i> <span>
                                                            compare</span> </a> </li>
                        <li><a href="#view-popup18" class="popup_link"> <i
                          class="flaticon-visibility"></i><span> quick view</span>
                        </a> </li>
                      </ul>
                    </div>
                  </div>
                  <div id="view-popup18" class="product-gird__quick-view-popup mfp-hide">
                    <div class="container">
                      <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                          <div class="quick-view__left-content">
                            <div class="tabs">
                              <div class="popup-product-thumb-box">
                                <ul>
                                  <li class="tab-nav popup-product-thumb"> <a
                                    href="#ttab111w"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img9.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#ttabe222"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img10.jpg"
                                    alt="img"> </a> </li>
                                  <li class="tab-nav popup-product-thumb "> <a
                                    href="#ttabe333"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img11.jpg"
                                    alt="img"> </a> </li>
                                </ul>
                              </div>
                              <div class="popup-product-main-image-box">
                                <div id="ttab111w" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img9.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="ttabe222" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img10.jpg"
                                    alt="img"> </div>
                                </div>
                                <div id="ttabe333" class="tab-item popup-product-image">
                                  <div class="popup-product-single-image"> <img
                                    src="http://laravel-internetshop/assets/images/shop/products-img11.jpg"
                                    alt="img"> </div>
                                </div> <button class="prev"> <i
                                class="flaticon-back"></i> </button> <button
                                class="next"> <i class="flaticon-next"></i>
                              </button>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-lg-6">
                          <div class="popup-right-content">
                            <h3>Gold Bracelet Girl </h3>
                            <div class="ratting"> <i class="flaticon-star"></i> <i
                              class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <i class="flaticon-star"></i> <i class="flaticon-star"></i>
                              <span>(100)</span> </div>
                            <p class="text"> Hydrating Plumping Intense Shine Lip Colour
                            </p>
                            <div class="price">
                              <h2> $65 USD <del> $50 USD</del></h2>
                              <h6> In stuck</h6>
                            </div>
                            <div class="color-varient"> <a href="#0"
                                                           class="color-name pink"> <span>Pink</span> </a> <a
                              href="#0" class="color-name red"> <span>Red</span> </a>
                              <a href="#0" class="color-name yellow"><span>Yellow</span>
                              </a> <a href="#0" class="color-name blue"> <span>Blue</span>
                              </a> <a href="#0" class="color-name black">
                                <span>Black</span> </a> </div>
                            <div class="add-product">
                              <h6>Qty:</h6>
                              <div class="button-group">
                                <div class="qtySelector text-center"> <span
                                  class="decreaseQty"><i
                                  class="flaticon-minus"></i> </span> <input
                                  type="number" class="qtyValue" value="1" />
                                  <span class="increaseQty"> <i
                                    class="flaticon-plus"></i> </span> </div>
                                <button class="btn--primary "> Add to Cart </button>
                              </div>
                            </div>
                            <div class="payment-method"> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_1.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_3.png"
                              alt=""> </a> <a href="#0"> <img
                              src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                              alt=""> </a> </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="products-grid__content"> <a href="cart.html"
                                                          class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart
                                            </span> <span class="two"> <i class="flaticon-shopping-cart"> </i> </span>
                  </a>
                    <div class="ratting"> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                      class="flaticon-star"></i> <i class="flaticon-star"></i> </div>
                    <h5 class="product_name"><a href="shop-details-1.html">Gold Bracelet Girl </a>
                    </h5>
                    <div class="price d-flex align-content-center justify-content-center">
                      <p>$150</p>
                    </div>
                  </div>
                  <div class="products-grid-one__thumb-box">
                    <p class="products-grid-one__product-varient"> <span class="color"> Blue </span>
                      <img src="http://laravel-internetshop/assets/images/shop/products-img12.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Green
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img11.jpg" alt="Alt"> </p>
                    <p class="products-grid-one__product-varient"> <span class="color"> Black
                                            </span> <img src="http://laravel-internetshop/assets/images/shop/products-img10.jpg" alt="Alt"> </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="loder">
              <div id="overlay" style="display:none;">
                <div class="spinner"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Categories tab End -->



    <!-- categories-one Start -->
    <section class="categories-one mt-60 mb-60 position-relative">
      <div class="container pt-120 pb-120 ">
        <div class="row justify-content-lg-between justify-content-center align-items-center">
          <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-10 mt--30">
            <div class="categories-one__content mt-30 ">
              <div class="section-title categories-one__sec-title text-lg-start text-center">
                <div class="tagline wow fadeInUp">
                  <h5>Shop By</h5>
                </div>
                <h2 class="title wow fadeInUp">Our Categories</h2>
                <p>On the other hand, we denounce with righteous dislike men who are so beguiled and
                  demoralized by the charms that they cannot foresee the pain and trouble...</p>
                <div class="button-box wow fadeInUp"> <a href="shop-grid.html"
                                                         class="btn--primary style2">View All Products</a> </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6 mt--30">
            <div class="row justify-content-center">
              <div class="col-sm-6 mt-30 col-8 text-center ">
                <div class="categories-one__thumb wow fadeInLeft animated"> <img
                  src="http://laravel-internetshop/assets/images/categories/categories-v1-img1.jpg" alt="">
                  <div class="text">
                    <h2><a href="shop-grid.html">Men</a></h2>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 mt-30 col-8 text-center ">
                <div class="categories-one__thumb wow fadeInRight animated"> <img
                  src="http://laravel-internetshop/assets/images/categories/categories-v1-img2.jpg" alt="">
                  <div class="text">
                    <h2><a href="shop-grid.html">Women</a></h2>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <BannerIndexComponent :type="'tile'"></BannerIndexComponent>
    </section> <!-- categories-one End -->
    <!-- products-grid Start -->
    <section class="products-grid pt-60 pb-120">
      <div class="container">
        <div class="row">
          <div class="col-12 wow fadeInUp">
            <div class="section-head text-center">
              <h2>Our Products</h2>
            </div>
          </div>
        </div>
        <div class="row margin-bottom-50">
          <div class="col-lg-3 col-md-4 col-sm-6 col-6 wow fadeInUp">
            <div class="products-grid-one">
              <div class="products-grid-one__product-image">
                <div class="products-grid-one__badge-box"> <span class="bg_base badge new ">New</span>
                </div> <a href="shop-details-1.html" class="d-block products-grid__image_holder"> <img
                src="http://laravel-internetshop/assets/images/shop/products-img1.jpg" alt="Alt"> </a>
                <div class="products-grid__usefull-links">
                  <ul>
                    <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                    wishlist</span> </a> </li>
                    <li><a href="compare.html"> <i class="flaticon-left-and-right-arrows"></i>
                      <span> compare</span> </a> </li>
                    <li><a href="#popup" class="popup_link"> <i class="flaticon-visibility"></i>
                      <span> quick view</span> </a> </li>
                  </ul>
                </div>
              </div>
              <div id="popup" class="product-gird__quick-view-popup mfp-hide">
                <div class="container">
                  <div class="row justify-content-between align-items-center">
                    <div class="col-lg-6">
                      <div class="quick-view__left-content">
                        <div class="tabs">
                          <div class="popup-product-thumb-box">
                            <ul>
                              <li class="tab-nav popup-product-thumb"> <a href="#tab7">
                                <img src="http://laravel-internetshop/assets/images/shop/products-img1.jpg"
                                     alt="img"> </a> </li>
                              <li class="tab-nav popup-product-thumb "> <a href="#tab8">
                                <img src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                     alt="img"> </a> </li>
                              <li class="tab-nav popup-product-thumb "> <a href="#tab9">
                                <img src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                     alt="img"> </a> </li>
                            </ul>
                          </div>
                          <div class="popup-product-main-image-box">
                            <div id="tab7" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img1.jpg"
                                alt="img"> </div>
                            </div>
                            <div id="tab8" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                alt="img"> </div>
                            </div>
                            <div id="tab9" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                alt="img"> </div>
                            </div> <button class="prev"> <i class="flaticon-back"></i>
                          </button> <button class="next"> <i class="flaticon-next"></i>
                          </button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="popup-right-content">
                        <h3>Blacked Neckles Set</h3>
                        <div class="ratting"> <i class="flaticon-star"></i> <i
                          class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                          class="flaticon-star"></i> <i class="flaticon-star"></i>
                          <span>(100)</span> </div>
                        <p class="text"> Hydrating Plumping Intense Shine Lip Colour </p>
                        <div class="price">
                          <h2> $45 USD <del> $50 USD</del></h2>
                          <h6> In stuck</h6>
                        </div>
                        <div class="color-varient"> <a href="#0" class="color-name pink">
                          <span>Pink</span> </a> <a href="#0" class="color-name red">
                          <span>Red</span> </a> <a href="#0"
                                                   class="color-name yellow"><span>Yellow</span> </a> <a href="#0"
                                                                                                         class="color-name blue"> <span>Blue</span> </a> <a href="#0"
                                                                                                                                                            class="color-name black"> <span>Black</span> </a> </div>
                        <div class="add-product">
                          <h6>Qty:</h6>
                          <div class="button-group">
                            <div class="qtySelector text-center"> <span
                              class="decreaseQty"><i class="flaticon-minus"></i>
                                                            </span> <input type="number" class="qtyValue" value="1" />
                              <span class="increaseQty"> <i class="flaticon-plus"></i>
                                                            </span> </div> <button class="btn--primary "> Add to Cart
                          </button>
                          </div>
                        </div>
                        <div class="payment-method"> <a href="#0"> <img
                          src="http://laravel-internetshop/assets/images/payment_method/method_1.png" alt=""> </a>
                          <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                                             alt=""> </a> <a href="#0"> <img
                            src="http://laravel-internetshop/assets/images/payment_method/method_3.png" alt=""> </a>
                          <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                                             alt=""> </a> </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="products-grid__content"> <a href="cart.html"
                                                      class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart </span>
                <span class="two"> <i class="flaticon-shopping-cart"> </i> </span> </a>
                <div class="ratting"> <i class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                  class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                  class="flaticon-star"></i> </div>
                <h5 class="product_name"><a href="shop-details-1.html">Diamond Bracelet </a></h5>
                <div class="price d-flex align-content-center justify-content-center">
                  <p>$2909</p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-6 wow fadeInUp">
            <div class="products-grid-one">
              <div class="products-grid-one__product-image">
                <div class="products-grid-one__badge-box"> <span
                  class="bg_black badge discount">-10%</span> </div> <a href="shop-details-1.html"
                                                                        class="d-block products-grid__image_holder"> <img
                class="products-grid-one__hover-img now-main"
                src="http://laravel-internetshop/assets/images/shop/products-img2.jpg" alt="Alt"> </a>
                <div class="products-grid__usefull-links">
                  <ul>
                    <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                    wishlist</span> </a> </li>
                    <li><a href="compare.html"> <i class="flaticon-left-and-right-arrows"></i>
                      <span> compare</span> </a> </li>
                    <li><a href="#popup2" class="popup_link"> <i class="flaticon-visibility"></i>
                      <span> quick view</span> </a> </li>
                  </ul>
                </div>
              </div>
              <div id="popup2" class="product-gird__quick-view-popup mfp-hide">
                <div class="container">
                  <div class="row justify-content-between align-items-center">
                    <div class="col-lg-6">
                      <div class="quick-view__left-content">
                        <div class="tabs">
                          <div class="popup-product-thumb-box">
                            <ul>
                              <li class="tab-nav popup-product-thumb"> <a href="#tab77">
                                <img src="http://laravel-internetshop/assets/images/shop/products-img1.jpg"
                                     alt="img"> </a> </li>
                              <li class="tab-nav popup-product-thumb "> <a href="#tab88">
                                <img src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                     alt="img"> </a> </li>
                              <li class="tab-nav popup-product-thumb "> <a href="#tab99">
                                <img src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                     alt="img"> </a> </li>
                            </ul>
                          </div>
                          <div class="popup-product-main-image-box">
                            <div id="tab77" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img1.jpg"
                                alt="img"> </div>
                            </div>
                            <div id="tab88" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                alt="img"> </div>
                            </div>
                            <div id="tab99" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                alt="img"> </div>
                            </div> <button class="prev"> <i class="flaticon-back"></i>
                          </button> <button class="next"> <i class="flaticon-next"></i>
                          </button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="popup-right-content">
                        <h3>Blacked Neckles Set</h3>
                        <div class="ratting"> <i class="flaticon-star"></i> <i
                          class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                          class="flaticon-star"></i> <i class="flaticon-star"></i>
                          <span>(100)</span> </div>
                        <p class="text"> Hydrating Plumping Intense Shine Lip Colour </p>
                        <div class="price">
                          <h2> $45 USD <del> $50 USD</del></h2>
                          <h6> In stuck</h6>
                        </div>
                        <div class="color-varient"> <a href="#0" class="color-name pink">
                          <span>Pink</span> </a> <a href="#0" class="color-name red">
                          <span>Red</span> </a> <a href="#0"
                                                   class="color-name yellow"><span>Yellow</span> </a> <a href="#0"
                                                                                                         class="color-name blue"> <span>Blue</span> </a> <a href="#0"
                                                                                                                                                            class="color-name black"> <span>Black</span> </a> </div>
                        <div class="add-product">
                          <h6>Qty:</h6>
                          <div class="button-group">
                            <div class="qtySelector text-center"> <span
                              class="decreaseQty"><i class="flaticon-minus"></i>
                                                            </span> <input type="number" class="qtyValue" value="1" />
                              <span class="increaseQty"> <i class="flaticon-plus"></i>
                                                            </span> </div> <button class="btn--primary "> Add to Cart
                          </button>
                          </div>
                        </div>
                        <div class="payment-method"> <a href="#0"> <img
                          src="http://laravel-internetshop/assets/images/payment_method/method_1.png" alt=""> </a>
                          <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                                             alt=""> </a> <a href="#0"> <img
                            src="http://laravel-internetshop/assets/images/payment_method/method_3.png" alt=""> </a>
                          <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                                             alt=""> </a> </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="products-grid__content"> <a href="cart.html"
                                                      class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart </span>
                <span class="two"> <i class="flaticon-shopping-cart"> </i> </span> </a>
                <div class="ratting"> <i class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                  class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                  class="flaticon-star"></i> </div>
                <h5 class="product_name"><a href="shop-details-1.html">Blacked Neckles Set</a></h5>
                <div class="price d-flex align-content-center justify-content-center"> <span
                  class="pe-1"><del> $200.00</del></span>
                  <p>$140</p>
                </div>
              </div>
              <div class="products-grid-one__thumb-box">
                <p class="products-grid-one__product-varient"> <span class="color"> Red </span> <img
                  src="http://laravel-internetshop/assets/images/shop/products-img1.jpg" alt="Alt"> </p>
                <p class="products-grid-one__product-varient"> <span class="color"> Yellow </span> <img
                  src="http://laravel-internetshop/assets/images/shop/products-img2.jpg" alt="Alt"> </p>
                <p class="products-grid-one__product-varient"> <span class="color">Black </span> <img
                  src="http://laravel-internetshop/assets/images/shop/products-img3.jpg" alt="Alt"> </p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-6 wow fadeInUp">
            <div class="products-grid-one">
              <div class="products-grid-one__product-image">
                <div class="products-grid-one__badge-box"> <span
                  class="bg_black badge discount">-20%</span> </div> <a href="shop-details-1.html"
                                                                        class="d-block products-grid__image_holder"> <img
                class="products-grid-one__mainimage products-grid-one__first-img"
                src="http://laravel-internetshop/assets/images/shop/products-img3.jpg" alt="Alt"> <img
                class="products-grid-one__hover-img" src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                alt="Alt"> </a>
                <div class="products-grid__usefull-links">
                  <ul>
                    <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                    wishlist</span> </a> </li>
                    <li><a href="compare.html"> <i class="flaticon-left-and-right-arrows"></i>
                      <span> compare</span> </a> </li>
                    <li><a href="#popup3" class="popup_link"> <i class="flaticon-visibility"></i>
                      <span> quick view</span> </a> </li>
                  </ul>
                </div>
              </div>
              <div id="popup3" class="product-gird__quick-view-popup mfp-hide">
                <div class="container">
                  <div class="row justify-content-between align-items-center">
                    <div class="col-lg-6">
                      <div class="quick-view__left-content">
                        <div class="tabs">
                          <div class="popup-product-thumb-box">
                            <ul>
                              <li class="tab-nav popup-product-thumb "> <a href="#tab777">
                                <img src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                     alt="img"> </a> </li>
                              <li class="tab-nav popup-product-thumb "> <a href="#tab888">
                                <img src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                                     alt="img"> </a> </li>
                              <li class="tab-nav popup-product-thumb "> <a
                                href="#taby999">
                                <img src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                     alt="img"> </a> </li>
                            </ul>
                          </div>
                          <div class="popup-product-main-image-box">
                            <div id="tab777" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                alt="img"> </div>
                            </div>
                            <div id="tab888" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                alt="img"> </div>
                            </div>
                            <div id="taby999" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                alt="img"> </div>
                            </div> <button class="prev"> <i class="flaticon-back"></i>
                          </button> <button class="next"> <i class="flaticon-next"></i>
                          </button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="popup-right-content">
                        <h3>Girl Diamond Ring </h3>
                        <div class="ratting"> <i class="flaticon-star"></i> <i
                          class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                          class="flaticon-star"></i> <i class="flaticon-star"></i>
                          <span>(100)</span> </div>
                        <p class="text"> Hydrating Plumping Intense Shine Lip Colour </p>
                        <div class="price">
                          <h2> $45 USD <del> $50 USD</del></h2>
                          <h6> In stuck</h6>
                        </div>
                        <div class="color-varient"> <a href="#0" class="color-name pink">
                          <span>Pink</span> </a> <a href="#0" class="color-name red">
                          <span>Red</span> </a> <a href="#0"
                                                   class="color-name yellow"><span>Yellow</span> </a> <a href="#0"
                                                                                                         class="color-name blue"> <span>Blue</span> </a> <a href="#0"
                                                                                                                                                            class="color-name black"> <span>Black</span> </a> </div>
                        <div class="add-product">
                          <h6>Qty:</h6>
                          <div class="button-group">
                            <div class="qtySelector text-center"> <span
                              class="decreaseQty"><i class="flaticon-minus"></i>
                                                            </span> <input type="number" class="qtyValue" value="1" />
                              <span class="increaseQty"> <i class="flaticon-plus"></i>
                                                            </span> </div> <button class="btn--primary "> Add to Cart
                          </button>
                          </div>
                        </div>
                        <div class="payment-method"> <a href="#0"> <img
                          src="http://laravel-internetshop/assets/images/payment_method/method_1.png" alt=""> </a>
                          <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                                             alt=""> </a> <a href="#0"> <img
                            src="http://laravel-internetshop/assets/images/payment_method/method_3.png" alt=""> </a>
                          <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                                             alt=""> </a> </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="products-grid__content"> <a href="cart.html"
                                                      class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart </span>
                <span class="two"> <i class="flaticon-shopping-cart"> </i> </span> </a>
                <div class="ratting"> <i class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                  class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                  class="flaticon-star"></i> </div>
                <h5 class="product_name"><a href="shop-details-1.html"> Girl Diamond Ring </a></h5>
                <div class="price d-flex align-content-center justify-content-center">
                  <p>$250</p>
                </div>
              </div>
              <div class="products-grid-one__thumb-box">
                <p class="products-grid-one__product-varient"> <span class="color"> Yellow </span> <img
                  src="http://laravel-internetshop/assets/images/shop/products-img3.jpg" alt="Alt"> </p>
                <p class="products-grid-one__product-varient"> <span class="color"> blue </span> <img
                  src="http://laravel-internetshop/assets/images/shop/products-img4.jpg" alt="Alt"> </p>
                <p class="products-grid-one__product-varient"> <span class="color"> Black </span> <img
                  src="http://laravel-internetshop/assets/images/shop/products-img5.jpg" alt="Alt"> </p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-6 wow fadeInUp">
            <div class="products-grid-one">
              <div class="products-grid-one__product-image">
                <div class="products-grid-one__badge-box"> <span class="bg_base badge new ">New</span>
                  <span class="bg_black badge discount">-30%</span> </div> <a
                href="shop-details-1.html" class="d-block products-grid__image_holder"> <img
                class="products-grid-one__mainimage products-grid-one__first-img"
                src="http://laravel-internetshop/assets/images/shop/products-img4.jpg" alt="Alt"> <img
                class="products-grid-one__hover-img" src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                alt="Alt"> </a>
                <div class="products-grid__usefull-links">
                  <ul>
                    <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                    wishlist</span> </a> </li>
                    <li><a href="compare.html"> <i class="flaticon-left-and-right-arrows"></i>
                      <span> compare</span> </a> </li>
                    <li><a href="#popup4" class="popup_link"> <i class="flaticon-visibility"></i>
                      <span> quick view</span> </a></li>
                  </ul>
                </div>
              </div>
              <div id="popup4" class="product-gird__quick-view-popup mfp-hide">
                <div class="container">
                  <div class="row justify-content-between align-items-center">
                    <div class="col-lg-6">
                      <div class="quick-view__left-content">
                        <div class="tabs">
                          <div class="popup-product-thumb-box">
                            <ul>
                              <li class="tab-nav popup-product-thumb"> <a href="#tab7777">
                                <img src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                                     alt="img"> </a> </li>
                              <li class="tab-nav popup-product-thumb "> <a
                                href="#tab8888"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                alt="img"> </a> </li>
                              <li class="tab-nav popup-product-thumb "> <a
                                href="#tab9999"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                alt="img"> </a> </li>
                            </ul>
                          </div>
                          <div class="popup-product-main-image-box">
                            <div id="tab7777" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                                alt="img"> </div>
                            </div>
                            <div id="tab8888" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                alt="img"> </div>
                            </div>
                            <div id="tab9999" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                alt="img"> </div>
                            </div> <button class="prev"> <i class="flaticon-back"></i>
                          </button> <button class="next"> <i class="flaticon-next"></i>
                          </button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="popup-right-content">
                        <h3>Women Earring Erl</h3>
                        <div class="ratting"> <i class="flaticon-star"></i> <i
                          class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                          class="flaticon-star"></i> <i class="flaticon-star"></i>
                          <span>(100)</span> </div>
                        <p class="text"> Hydrating Plumping Intense Shine Lip Colour </p>
                        <div class="price">
                          <h2> $45 USD <del> $50 USD</del></h2>
                          <h6> In stuck</h6>
                        </div>
                        <div class="color-varient"> <a href="#0" class="color-name pink">
                          <span>Pink</span> </a> <a href="#0" class="color-name red">
                          <span>Red</span> </a> <a href="#0"
                                                   class="color-name yellow"><span>Yellow</span> </a> <a href="#0"
                                                                                                         class="color-name blue"> <span>Blue</span> </a> <a href="#0"
                                                                                                                                                            class="color-name black"> <span>Black</span> </a> </div>
                        <div class="add-product">
                          <h6>Qty:</h6>
                          <div class="button-group">
                            <div class="qtySelector text-center"> <span
                              class="decreaseQty"><i class="flaticon-minus"></i>
                                                            </span> <input type="number" class="qtyValue" value="1" />
                              <span class="increaseQty"> <i class="flaticon-plus"></i>
                                                            </span> </div> <button class="btn--primary "> Add to Cart
                          </button>
                          </div>
                        </div>
                        <div class="payment-method"> <a href="#0"> <img
                          src="http://laravel-internetshop/assets/images/payment_method/method_1.png" alt=""> </a>
                          <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                                             alt=""> </a> <a href="#0"> <img
                            src="http://laravel-internetshop/assets/images/payment_method/method_3.png" alt=""> </a>
                          <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                                             alt=""> </a> </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="products-grid__content"> <a href="cart.html"
                                                      class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart </span>
                <span class="two"> <i class="flaticon-shopping-cart"> </i> </span> </a>
                <div class="ratting"> <i class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                  class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                  class="flaticon-star"></i> </div>
                <h5 class="product_name"><a href="shop-details-1.html"> Women Earring Erl </a></h5>
                <div class="price d-flex align-content-center justify-content-center"> <span
                  class="pe-1"><del> $200.00</del></span>
                  <p>$160</p>
                </div>
              </div>
              <div class="products-grid-one__thumb-box">
                <p class="products-grid-one__product-varient"> <span class="color"> Yellow </span> <img
                  src="http://laravel-internetshop/assets/images/shop/products-img4.jpg" alt="Alt"> </p>
                <p class="products-grid-one__product-varient"> <span class="color"> blue </span> <img
                  src="http://laravel-internetshop/assets/images/shop/products-img5.jpg" alt="Alt"> </p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-6 wow fadeInUp">
            <div class="products-grid-one">
              <div class="products-grid-one__product-image">
                <div class="products-grid-one__badge-box"> <span class="bg_base badge new ">New</span>
                </div> <a href="shop-details-1.html" class="d-block products-grid__image_holder"> <img
                src="http://laravel-internetshop/assets/images/shop/products-img5.jpg" alt="Alt"> </a>
                <div class="products-grid__usefull-links">
                  <ul>
                    <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                    wishlist</span> </a> </li>
                    <li><a href="compare.html"> <i class="flaticon-left-and-right-arrows"></i>
                      <span> compare</span> </a> </li>
                    <li><a href="#popup5" class="popup_link"> <i class="flaticon-visibility"></i>
                      <span> quick view</span> </a> </li>
                  </ul>
                </div>
              </div>
              <div id="popup5" class="product-gird__quick-view-popup mfp-hide">
                <div class="container">
                  <div class="row justify-content-between align-items-center">
                    <div class="col-lg-6">
                      <div class="quick-view__left-content">
                        <div class="tabs">
                          <div class="popup-product-thumb-box">
                            <ul>
                              <li class="tab-nav popup-product-thumb"> <a
                                href="#tabj77777"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                alt="img"> </a> </li>
                              <li class="tab-nav popup-product-thumb "> <a
                                href="#tabh88888"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                alt="img"> </a> </li>
                              <li class="tab-nav popup-product-thumb "> <a
                                href="#tabk99999"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img7.jpg"
                                alt="img"> </a> </li>
                            </ul>
                          </div>
                          <div class="popup-product-main-image-box">
                            <div id="tabj77777" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                alt="img"> </div>
                            </div>
                            <div id="tabh88888" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                alt="img"> </div>
                            </div>
                            <div id="tabk99999" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img7.jpg"
                                alt="img"> </div>
                            </div> <button class="prev"> <i class="flaticon-back"></i>
                          </button> <button class="next"> <i class="flaticon-next"></i>
                          </button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="popup-right-content">
                        <h3>Wedding Ring Men</h3>
                        <div class="ratting"> <i class="flaticon-star"></i> <i
                          class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                          class="flaticon-star"></i> <i class="flaticon-star"></i>
                          <span>(100)</span> </div>
                        <p class="text"> Hydrating Plumping Intense Shine Lip Colour </p>
                        <div class="price">
                          <h2> $35 USD <del> $50 USD</del></h2>
                          <h6> In stuck</h6>
                        </div>
                        <div class="color-varient"> <a href="#0" class="color-name pink">
                          <span>Pink</span> </a> <a href="#0" class="color-name red">
                          <span>Red</span> </a> <a href="#0"
                                                   class="color-name yellow"><span>Yellow</span> </a> <a href="#0"
                                                                                                         class="color-name blue"> <span>Blue</span> </a> <a href="#0"
                                                                                                                                                            class="color-name black"> <span>Black</span> </a> </div>
                        <div class="add-product">
                          <h6>Qty:</h6>
                          <div class="button-group">
                            <div class="qtySelector text-center"> <span
                              class="decreaseQty"><i class="flaticon-minus"></i>
                                                            </span> <input type="number" class="qtyValue" value="1" />
                              <span class="increaseQty"> <i class="flaticon-plus"></i>
                                                            </span> </div> <button class="btn--primary "> Add to Cart
                          </button>
                          </div>
                        </div>
                        <div class="payment-method"> <a href="#0"> <img
                          src="http://laravel-internetshop/assets/images/payment_method/method_1.png" alt=""> </a>
                          <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                                             alt=""> </a> <a href="#0"> <img
                            src="http://laravel-internetshop/assets/images/payment_method/method_3.png" alt=""> </a>
                          <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                                             alt=""> </a> </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="products-grid__content"> <a href="cart.html"
                                                      class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart </span>
                <span class="two"> <i class="flaticon-shopping-cart"> </i> </span> </a>
                <div class="ratting"> <i class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                  class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                  class="flaticon-star"></i> </div>
                <h5 class="product_name"><a href="shop-details-1.html"> Wedding Ring Men </a></h5>
                <div class="price d-flex align-content-center justify-content-center">
                  <p>$200</p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-6 wow fadeInUp">
            <div class="products-grid-one">
              <div class="products-grid-one__product-image">
                <div class="products-grid-one__badge-box"> <span class="bg_base badge new ">New</span>
                </div> <a href="shop-details-1.html" class="d-block products-grid__image_holder"> <img
                class="products-grid-one__mainimage products-grid-one__first-img"
                src="http://laravel-internetshop/assets/images/shop/products-img6.jpg" alt="Alt"> <img
                class="products-grid-one__hover-img" src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                alt="Alt"> </a>
                <div class="products-grid__usefull-links">
                  <ul>
                    <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                    wishlist</span> </a> </li>
                    <li><a href="compare.html"> <i class="flaticon-left-and-right-arrows"></i>
                      <span> compare</span> </a> </li>
                    <li><a href="#popup6" class="popup_link"> <i class="flaticon-visibility"></i>
                      <span> quick view</span></a> </li>
                  </ul>
                </div>
              </div>
              <div id="popup6" class="product-gird__quick-view-popup mfp-hide">
                <div class="container">
                  <div class="row justify-content-between align-items-center">
                    <div class="col-lg-6">
                      <div class="quick-view__left-content">
                        <div class="tabs">
                          <div class="popup-product-thumb-box">
                            <ul>
                              <li class="tab-nav popup-product-thumb"> <a href="#stab1">
                                <img src="http://laravel-internetshop/assets/images/shop/products-img1.jpg"
                                     alt="img"> </a> </li>
                              <li class="tab-nav popup-product-thumb "> <a href="#stabk2">
                                <img src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                     alt="img"> </a> </li>
                              <li class="tab-nav popup-product-thumb "> <a href="#stab3">
                                <img src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                     alt="img"> </a> </li>
                            </ul>
                          </div>
                          <div class="popup-product-main-image-box">
                            <div id="stab1" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img1.jpg"
                                alt="img"> </div>
                            </div>
                            <div id="stabk2" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                alt="img"> </div>
                            </div>
                            <div id="stab3" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                alt="img"> </div>
                            </div> <button class="prev"> <i class="flaticon-back"></i>
                          </button> <button class="next"> <i class="flaticon-next"></i>
                          </button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="popup-right-content">
                        <h3>Titan Locket Women</h3>
                        <div class="ratting"> <i class="flaticon-star"></i> <i
                          class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                          class="flaticon-star"></i> <i class="flaticon-star"></i>
                          <span>(100)</span> </div>
                        <p class="text"> Hydrating Plumping Intense Shine Lip Colour </p>
                        <div class="price">
                          <h2> $55 USD <del> $50 USD</del></h2>
                          <h6> In stuck</h6>
                        </div>
                        <div class="color-varient"> <a href="#0" class="color-name pink">
                          <span>Pink</span> </a> <a href="#0" class="color-name red">
                          <span>Red</span> </a> <a href="#0"
                                                   class="color-name yellow"><span>Yellow</span> </a> <a href="#0"
                                                                                                         class="color-name blue"> <span>Blue</span> </a> <a href="#0"
                                                                                                                                                            class="color-name black"> <span>Black</span> </a> </div>
                        <div class="add-product">
                          <h6>Qty:</h6>
                          <div class="button-group">
                            <div class="qtySelector text-center"> <span
                              class="decreaseQty"><i class="flaticon-minus"></i>
                                                            </span> <input type="number" class="qtyValue" value="1" />
                              <span class="increaseQty"> <i class="flaticon-plus"></i>
                                                            </span> </div> <button class="btn--primary "> Add to Cart
                          </button>
                          </div>
                        </div>
                        <div class="payment-method"> <a href="#0"> <img
                          src="http://laravel-internetshop/assets/images/payment_method/method_1.png" alt=""> </a>
                          <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                                             alt=""> </a> <a href="#0"> <img
                            src="http://laravel-internetshop/assets/images/payment_method/method_3.png" alt=""> </a>
                          <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                                             alt=""> </a> </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="products-grid__content"> <a href="cart.html"
                                                      class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart </span>
                <span class="two"> <i class="flaticon-shopping-cart"> </i> </span> </a>
                <div class="ratting"> <i class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                  class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                  class="flaticon-star"></i> </div>
                <h5 class="product_name"><a href="shop-details-1.html"> Titan Locket Women </a></h5>
                <div class="price d-flex align-content-center justify-content-center">
                  <p>$250</p>
                </div>
              </div>
              <div class="products-grid-one__thumb-box">
                <p class="products-grid-one__product-varient"> <span class="color"> Blue </span> <img
                  src="http://laravel-internetshop/assets/images/shop/products-img6.jpg" alt="Alt"> </p>
                <p class="products-grid-one__product-varient"> <span class="color"> Yellow </span> <img
                  src="http://laravel-internetshop/assets/images/shop/products-img7.jpg" alt="Alt"> </p>
                <p class="products-grid-one__product-varient"> <span class="color"> green </span> <img
                  src="http://laravel-internetshop/assets/images/shop/products-img8.jpg" alt="Alt"> </p>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-6 wow fadeInUp">
            <div class="products-grid-one">
              <div class="products-grid-one__product-image">
                <div class="products-grid-one__badge-box"> <span
                  class="bg_black badge discount">-30%</span> </div> <a href="shop-details-1.html"
                                                                        class="d-block products-grid__image_holder"> <img
                src="http://laravel-internetshop/assets/images/shop/products-img7.jpg" alt="Alt"> </a>
                <div class="products-grid__usefull-links">
                  <ul>
                    <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                    wishlist</span> </a> </li>
                    <li><a href="compare.html"> <i class="flaticon-left-and-right-arrows"></i>
                      <span> compare</span> </a> </li>
                    <li><a href="#popup7" class="popup_link"> <i
                      class="flaticon-visibility"></i><span> quick view</span> </a> </li>
                  </ul>
                </div>
              </div>
              <div id="popup7" class="product-gird__quick-view-popup mfp-hide">
                <div class="container">
                  <div class="row justify-content-between align-items-center">
                    <div class="col-lg-6">
                      <div class="quick-view__left-content">
                        <div class="tabs">
                          <div class="popup-product-thumb-box">
                            <ul>
                              <li class="tab-nav popup-product-thumb"> <a href="#srtab11">
                                <img src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                     alt="img"> </a> </li>
                              <li class="tab-nav popup-product-thumb "> <a
                                href="#srtab22">
                                <img src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                     alt="img"> </a> </li>
                              <li class="tab-nav popup-product-thumb "> <a
                                href="#stabt33">
                                <img src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                                     alt="img"> </a> </li>
                            </ul>
                          </div>
                          <div class="popup-product-main-image-box">
                            <div id="srtab11" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img2.jpg"
                                alt="img"> </div>
                            </div>
                            <div id="srtab22" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img3.jpg"
                                alt="img"> </div>
                            </div>
                            <div id="stabt33" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                                alt="img"> </div>
                            </div> <button class="prev"> <i class="flaticon-back"></i>
                          </button> <button class="next"> <i class="flaticon-next"></i>
                          </button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="popup-right-content">
                        <h3>Cute Blue Earring</h3>
                        <div class="ratting"> <i class="flaticon-star"></i> <i
                          class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                          class="flaticon-star"></i> <i class="flaticon-star"></i>
                          <span>(100)</span> </div>
                        <p class="text"> Hydrating Plumping Intense Shine Lip Colour </p>
                        <div class="price">
                          <h2> $55 USD <del> $50 USD</del></h2>
                          <h6> In stuck</h6>
                        </div>
                        <div class="color-varient"> <a href="#0" class="color-name pink">
                          <span>Pink</span> </a> <a href="#0" class="color-name red">
                          <span>Red</span> </a> <a href="#0"
                                                   class="color-name yellow"><span>Yellow</span> </a> <a href="#0"
                                                                                                         class="color-name blue"> <span>Blue</span> </a> <a href="#0"
                                                                                                                                                            class="color-name black"> <span>Black</span> </a> </div>
                        <div class="add-product">
                          <h6>Qty:</h6>
                          <div class="button-group">
                            <div class="qtySelector text-center"> <span
                              class="decreaseQty"><i class="flaticon-minus"></i>
                                                            </span> <input type="number" class="qtyValue" value="1" />
                              <span class="increaseQty"> <i class="flaticon-plus"></i>
                                                            </span> </div> <button class="btn--primary "> Add to Cart
                          </button>
                          </div>
                        </div>
                        <div class="payment-method"> <a href="#0"> <img
                          src="http://laravel-internetshop/assets/images/payment_method/method_1.png" alt=""> </a>
                          <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                                             alt=""> </a> <a href="#0"> <img
                            src="http://laravel-internetshop/assets/images/payment_method/method_3.png" alt=""> </a>
                          <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                                             alt=""> </a> </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="products-grid__content"> <a href="cart.html"
                                                      class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart </span>
                <span class="two"> <i class="flaticon-shopping-cart"> </i> </span> </a>
                <div class="ratting"> <i class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                  class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                  class="flaticon-star"></i> </div>
                <h5 class="product_name"><a href="shop-details-1.html">Cute Blue Earring</a></h5>
                <div class="price d-flex align-content-center justify-content-center">
                  <p>$2909</p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-4 col-sm-6 col-6 wow fadeInUp">
            <div class="products-grid-one">
              <div class="products-grid-one__product-image">
                <div class="products-grid-one__badge-box"> <span
                  class="bg_black badge discount">-60%</span> </div> <a href="shop-details-1.html"
                                                                        class="d-block products-grid__image_holder"> <img
                class="products-grid-one__mainimage products-grid-one__first-img"
                src="http://laravel-internetshop/assets/images/shop/products-img8.jpg" alt="Alt"> <img
                class="products-grid-one__hover-img" src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                alt="Alt"> </a>
                <div class="products-grid__usefull-links">
                  <ul>
                    <li><a href="wishlist.html"> <i class="flaticon-heart"> </i> <span>
                                                    wishlist</span> </a> </li>
                    <li><a href="compare.html"> <i class="flaticon-left-and-right-arrows"></i>
                      <span> compare</span> </a> </li>
                    <li><a href="#popup8" class="popup_link"> <i class="flaticon-visibility"></i>
                      <span> quick view</span></a> </li>
                  </ul>
                </div>
              </div>
              <div id="popup8" class="product-gird__quick-view-popup mfp-hide">
                <div class="container">
                  <div class="row justify-content-between align-items-center">
                    <div class="col-lg-6">
                      <div class="quick-view__left-content">
                        <div class="tabs">
                          <div class="popup-product-thumb-box">
                            <ul>
                              <li class="tab-nav popup-product-thumb"> <a href="#stab111">
                                <img src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                                     alt="img"> </a> </li>
                              <li class="tab-nav popup-product-thumb "> <a
                                href="#stab222"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                alt="img"> </a> </li>
                              <li class="tab-nav popup-product-thumb "> <a
                                href="#stabk333"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img6.jpg"
                                alt="img"> </a> </li>
                            </ul>
                          </div>
                          <div class="popup-product-main-image-box">
                            <div id="stab111" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img4.jpg"
                                alt="img"> </div>
                            </div>
                            <div id="stab222" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                alt="img"> </div>
                            </div>
                            <div id="stabk333" class="tab-item popup-product-image">
                              <div class="popup-product-single-image"> <img
                                src="http://laravel-internetshop/assets/images/shop/products-img5.jpg"
                                alt="img"> </div>
                            </div> <button class="prev"> <i class="flaticon-back"></i>
                          </button> <button class="next"> <i class="flaticon-next"></i>
                          </button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="popup-right-content">
                        <h3>Colored Locket Girl</h3>
                        <div class="ratting"> <i class="flaticon-star"></i> <i
                          class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                          class="flaticon-star"></i> <i class="flaticon-star"></i>
                          <span>(100)</span> </div>
                        <p class="text"> Hydrating Plumping Intense Shine Lip Colour </p>
                        <div class="price">
                          <h2> $65 USD <del> $50 USD</del></h2>
                          <h6> In stuck</h6>
                        </div>
                        <div class="color-varient"> <a href="#0" class="color-name pink">
                          <span>Pink</span> </a> <a href="#0" class="color-name red">
                          <span>Red</span> </a> <a href="#0"
                                                   class="color-name yellow"><span>Yellow</span> </a> <a href="#0"
                                                                                                         class="color-name blue"> <span>Blue</span> </a> <a href="#0"
                                                                                                                                                            class="color-name black"> <span>Black</span> </a> </div>
                        <div class="add-product">
                          <h6>Qty:</h6>
                          <div class="button-group">
                            <div class="qtySelector text-center"> <span
                              class="decreaseQty"><i class="flaticon-minus"></i>
                                                            </span> <input type="number" class="qtyValue" value="1" />
                              <span class="increaseQty"> <i class="flaticon-plus"></i>
                                                            </span> </div> <button class="btn--primary "> Add to Cart
                          </button>
                          </div>
                        </div>
                        <div class="payment-method"> <a href="#0"> <img
                          src="http://laravel-internetshop/assets/images/payment_method/method_1.png" alt=""> </a>
                          <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/method_2.png"
                                             alt=""> </a> <a href="#0"> <img
                            src="http://laravel-internetshop/assets/images/payment_method/method_3.png" alt=""> </a>
                          <a href="#0"> <img src="http://laravel-internetshop/assets/images/payment_method/method_4.png"
                                             alt=""> </a> </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="products-grid__content"> <a href="cart.html"
                                                      class="products-grid__cart-btn btn--primary"> <span class="one"> Add to Cart </span>
                <span class="two"> <i class="flaticon-shopping-cart"> </i> </span> </a>
                <div class="ratting"> <i class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                  class="flaticon-star"></i> <i class="flaticon-star"></i> <i
                  class="flaticon-star"></i> </div>
                <h5 class="product_name"><a href="shop-details-1.html">Colored Locket Girl</a></h5>
                <div class="price d-flex align-content-center justify-content-center"> <span
                  class="pe-1"><del> $200.00</del></span>
                  <p>$140</p>
                </div>
              </div>
              <div class="products-grid-one__thumb-box">
                <p class="products-grid-one__product-varient"> <span class="color"> Aero </span> <img
                  src="http://laravel-internetshop/assets/images/shop/products-img2.jpg" alt="Alt"> </p>
                <p class="products-grid-one__product-varient"> <span class="color"> Amber </span> <img
                  src="http://laravel-internetshop/assets/images/shop/products-img3.jpg" alt="Alt"> </p>
                <p class="products-grid-one__product-varient"> <span class="color"> Aqua </span> <img
                  src="http://laravel-internetshop/assets/images/shop/products-img4.jpg" alt="Alt"> </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- products-grid End -->
    <!-- Upcoming Product Start -->
    <BannerIndexComponent :type="'new_item'"></BannerIndexComponent>
    <!-- Upcoming Product End -->
    <!-- gallary-one Start -->
    <BannerIndexComponent :type="'section'"></BannerIndexComponent>
    <!-- gallary-one End -->
    <!-- feature-aurthor Start -->
    <BannerIndexComponent :type="'author'"></BannerIndexComponent>
    <!-- feature-aurthor End -->
    <!-- review-one Start -->
    <section class="review-one pt-60 pb-60">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <div class="review-one__section-head text-center wow fadeInUp animated">
              <div class="title">
                <h2>What Client’s Say</h2>
              </div>
              <p>Over 10000 Reviews</p>
            </div>
          </div>
          <div class="col-12 wow fadeInUp animated">
            <div class="reviewOneSlider owl-carousel">
              <div class="review-one__single-review">
                <div class="review-one__single-content">
                  <div class="review-one__aurthor">
                    <div class="thumb"> <img src="http://laravel-internetshop/assets/images/testimonial/testimonial-v1-1.png"
                                             alt=""> </div> <span class="quate"> <i
                    class="flaticon-right-quotes-symbol"></i> </span>
                  </div>
                  <div class="review-one__review-text">
                    <p> “Quickly explot worldwide leadership long-term high-impact "outside the box
                      thinking. Quickly network synergistic enterprise customer service” </p>
                    <h4> <a href="#0">Ana Fleming </a> </h4> <span> Web Developer</span>
                  </div>
                </div>
              </div>
              <div class="review-one__single-review">
                <div class="review-one__single-content">
                  <div class="review-one__aurthor">
                    <div class="thumb"> <img src="http://laravel-internetshop/assets/images/testimonial/testimonial-v1-2.png"
                                             alt=""> </div> <span class="quate"> <i
                    class="flaticon-right-quotes-symbol"></i> </span>
                  </div>
                  <div class="review-one__review-text">
                    <p> “Quickly explot worldwide leadership long-term high-impact "outside the box
                      thinking. Quickly network synergistic enterprise customer service” </p>
                    <h4> <a href="#0">Elaine Hayes</a> </h4> <span>UI/UX Designer </span>
                  </div>
                </div>
              </div>
              <div class="review-one__single-review">
                <div class="review-one__single-content">
                  <div class="review-one__aurthor">
                    <div class="thumb"> <img src="http://laravel-internetshop/assets/images/testimonial/testimonial-v1-3.png"
                                             alt=""> </div> <span class="quate"> <i
                    class="flaticon-right-quotes-symbol"></i> </span>
                  </div>
                  <div class="review-one__review-text">
                    <p> “Quickly explot worldwide leadership long-term high-impact "outside the box
                      thinking. Quickly network synergistic enterprise customer service” </p>
                    <h4> <a href="#0">Jane Young </a> </h4> <span>Web Engineer </span>
                  </div>
                </div>
              </div>
              <div class="review-one__single-review">
                <div class="review-one__single-content">
                  <div class="review-one__aurthor">
                    <div class="thumb"> <img src="http://laravel-internetshop/assets/images/testimonial/testimonial-v1-2.png"
                                             alt=""> </div> <span class="quate"> <i
                    class="flaticon-right-quotes-symbol"></i> </span>
                  </div>
                  <div class="review-one__review-text">
                    <p> “Quickly explot worldwide leadership long-term high-impact "outside the box
                      thinking. Quickly network synergistic enterprise customer service” </p>
                    <h4> <a href="#0">Kim Douglas </a> </h4> <span>React Developer</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
</template>

<script>
import BannerIndexComponent from "@/components/Banner/Index.vue";

export default {
  name: 'MainIndex',
  components: {
    BannerIndexComponent
  },
  mounted() {
    $(document).trigger('changed');
  }
}
</script>

<style scoped>

</style>
