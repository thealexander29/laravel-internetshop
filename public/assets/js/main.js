jQuery(function ($) {
    'use strict';

    function initMenu() {
        /****======  Active class add Remove  ======*******/
        $(".menubar").on("click", function () {
            $(".mobile-menu__sidebar-menu ").addClass("active");
            $(".menu-closer").addClass("active");
        });

        $(".search-box.menu").on("click", function () {
            $(".search-box-popup").addClass("active");
        });
        $(".search-box-close").on("click", function () {
            $(".search-box-popup").removeClass("active");
        });

        $(".menu-closer").on("click", function () {
            $(".mobile-menu__sidebar-menu ").removeClass("active");
            $(".menu-closer").removeClass("active");
        });

        $(".mobile-menu__sidebar-menu .dropdown-list .menuarrow").on("click", function () {
            $(this).parent().parent().find(".dropdown").toggle(300);
            $(this).parent().parent().toggleClass("active");
        });

        $(".mobile-menu__sidebar-menu .dropdown .menuarrowtwo").on("click", function () {
            $(this).parent().parent().find(".subdropdown").toggle(300);
            $(this).parent().parent().toggleClass("active");
        });

        $(".cart-icon").on("click", function () {
            $(".side-cart").addClass("active");
            $(".side-cart-closer").addClass("active");
        });
        $(".cart-close").on("click", function () {
            $(".side-cart").removeClass("active");
            $(".side-cart-closer").removeClass("active");
        });

        $(".menubar").on("click", function () {
            $(".sidebar-content").addClass("active");
            $(".sidebar-content-closer").addClass("active");
        });
        $(".close-side-widget").on("click", function () {
            $(".sidebar-content").removeClass("active");
        });

        $(".sidebar-content-closer").on("click", function () {
            $(".sidebar-content-closer").removeClass("active");
            $(".sidebar-content").removeClass("active");
        });

        $(".close-side-widget").on("click", function () {
            $(".sidebar-content-closer").removeClass("active");
        });

        $(".side-cart-closer").on("click", function () {
            $(".side-cart").removeClass("active");
            $(".side-cart-closer").removeClass("active");
        });

        $(".slidebarfilter, .remove-sidebar").on("click", function () {
            $(".shop-grid-sidebar").toggleClass("active");
        });

        $(".varients li a").on("click", function () {
            $(".varients li a").removeClass("active");
            $(this).addClass("active");
        });
    }

    function initBanner() {
        /****======  banner-one__slider Slick  ======*******/
        $(".slick").not('.slick-initialized').slick({
            prevArrow: '<div class="slick-arrow arrow-back"> <i class="flaticon-left-arrow-2"></i> </div>',
            nextArrow: '<div class="slick-arrow arrow-next"> <i class="flaticon-right-arrow-2"></i> </div>'
        });

        /****====== upcoming-item TweenMax Js  ======*******/
        if ($(".upcoming-item").length) {
            $(".upcoming-item").on("mousemove", function (e) {
                parallaxIt(e, ".upcoming-item__signature", -50);
            });

            function parallaxIt(e, target, movement) {
                var $this = $(".upcoming-item");
                var relX = e.pageX - $this.offset().left;
                var relY = e.pageY - $this.offset().top;

                TweenMax.to(target, 1, {
                    x: (relX - $this.width() / 2) / $this.width() * movement,
                    y: (relY - $this.height() / 2) / $this.height() * movement
                });
            }
        };

        /****====== banner-one TweenMax Js  ======*******/
        if ($(".banner-one__single-slide").length) {
            $(".banner-one__single-slide").on("mousemove", function (e) {
                parallaxIt(e, ".banner-one__slideimg_two", -20);
                parallaxIt(e, ".banner-one__shape1", 10);
                parallaxIt(e, ".banner-one__shape2", 15);
                parallaxIt(e, ".banner-one__shape3", 25);
            });

            function parallaxIt(e, target, movement) {
                var $this = $(".banner-one__single-slide");
                var relX = e.pageX - $this.offset().left;
                var relY = e.pageY - $this.offset().top;

                TweenMax.to(target, 1, {
                    x: (relX - $this.width() / 2) / $this.width() * movement,
                    y: (relY - $this.height() / 2) / $this.height() * movement
                });
            }
        };
    }

    function initReviewSlider() {
        /****======  reviewOneSlider  ======*******/
        if ($(".reviewOneSlider").length) {
            $(".reviewOneSlider").not('.slick-initialized').slick({
                dots: false,
                infinite: true,
                speed: 300,
                slidesToShow: 3,
                slidesToScroll: 1,
                arrows: true,
                autoplay: true,
                prevArrow: '<button class="arrow-back"><i class="flaticon-back"></i> </button>',
                nextArrow: '<button class="arrow-next"><i class="flaticon-next"></i></button>',
                autoplaySpeed: 2000,
                pauseOnHover: false,
                responsive: [
                    {
                        breakpoint: 992,
                        settings: {
                            slidesToShow: 2,
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 1,
                        }
                    }
                ]
            });
        };
    }

    function initCategorySlider() {
        /****====== Catagory_slider  ======*******/
        if ($(".catagory-slider").length) {
            $(".catagory-slider").not('.slick-initialized').slick({
                dots: false,
                infinite: false,
                speed: 300,
                slidesToShow: 4,
                slidesToScroll: 1,
                arrows: true,
                autoplay: true,
                prevArrow: '<button class="arrow-back"><i class="flaticon-back"></i> </button>',
                nextArrow: '<button class="arrow-next"><i class="flaticon-next"></i></button>',
                autoplaySpeed: 2000,
                pauseOnHover: false,
                responsive: [{
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2,
                    }
                },
                    {
                        breakpoint: 1199,
                        settings: {
                            slidesToShow: 3,
                        }
                    },
                    {
                        breakpoint: 1399,
                        settings: {
                            slidesToShow: 4,
                        }
                    }
                ]
            });
            $('.nav-pills button[data-bs-toggle="pill"]').on('shown.bs.tab', function (e) {
                e.target
                e.relatedTarget
                $('.catagory-slider').slick('setPosition');
            });
        }
        if ($(".categories-tab .nav-link").length) {
            $(".categories-tab .nav-link").click(function () {
                $("#overlay").fadeIn().delay(100).fadeOut();
            });
        };
    }

    function initProductVariants() {
        /****====== Single Product Img Change  ======*******/
        if ($(".varients").length) {
            $(".varients li a").on("click", function () {
                var $this = $(this),
                    img_src = $this.data('src');
                var target_slider = $('.single-product-box .big-product').find('.slick-slide.slick-current.slick-active');
                target_slider.find('img').attr('src', img_src);
            });
        };
    }

    function initMainJS() {
        /****======  Sticky Header ======*******/
        var scrollPosition = window.scrollY;
        if (scrollPosition >= 400) {
            $(".sticy-header").addClass("animated fadeInDown fixed");
        }
        var header = $(".sticy-header");
        $(window).on("scroll", function () {
            if ($(this).scrollTop() < 400) {
                header.removeClass("animated fadeInDown fixed");
            } else {
                header.addClass("animated fadeInDown fixed");
            }
        });

        initProductVariants();
        initCategorySlider();

        /****====== product single 1  ======*******/
        $(".single-product-one").not('.slick-initialized').slick({
            dots: false,
            infinite: false,
            speed: 300,
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: true,
            autoplay: true,
            prevArrow: '<button class="arrow-back"><i class="flaticon-left-arrow-1"></i> </button>',
            nextArrow: '<button class="arrow-next"><i class="flaticon-next-1"></i></button>',
            autoplaySpeed: 4000,
            asNavFor: '.slider-nav',
            pauseOnHover: false
        });

        $(".single-product-one-nav").not('.slick-initialized').slick({
            slidesToShow: 3,
            slidesToScroll: 1,
            asNavFor: '.slider-for',
            dots: false,
            focusOnSelect: true,
            infinite: false,
            speed: 300,
            arrows: true,
            autoplay: true,
            autoplaySpeed: 4000,
            prevArrow: '<button class="arrow-back"><i class="flaticon-left-arrow-1"></i> </button>',
            nextArrow: '<button class="arrow-next"><i class="flaticon-next-1"></i></button>',
            pauseOnHover: false
        });

        /****======  niceSelect  ======*******/
        if ($("select").length) {
            $("select").niceSelect();
        };


        /****======  Wow  ======*******/
        new WOW().init();


        /****====== Magnific popup_link  ======*******/
        if ($(".popup_link").length) {
            $(".popup_link").magnificPopup({
                type: "inline",
                midClick: true,
                mainClass: "mfp-fade"
            });
        };


        /****====== MIXitup ======*******/
        if ($(".products-grid").length) {
            $('#grid').mixItUp();
        };



        /****======  Jquery tabs  ======*******/
        $(".tabs").tabs({
            neighbors: {
                prev: $("button.prev"),
                next: $("button.next")
            }
        });


        /****======  Increase and decrease number by click  ======*******/
        if ($(".increaseQty").length) {
            var minVal = 1,
                maxVal = 20;
            $(".increaseQty").on("click", function () {
                var $parentElm = $(this).parents(".qtySelector");
                maxVal = parseInt($parentElm.find(".qtyValue").attr('max'));
                $(this).addClass("clicked");
                setTimeout(function () {
                    $(".clicked").removeClass("clicked");
                }, 100);
                var value = $parentElm.find(".qtyValue").val();
                if (value < maxVal) {
                    value++;
                }
                $parentElm.find(".qtyValue").val(value);
            });
        };

        if ($(".decreaseQty").length) {
            $(".decreaseQty").on("click", function () {
                var $parentElm = $(this).parents(".qtySelector");
                $(this).addClass("clicked");
                setTimeout(function () {
                    $(".clicked").removeClass("clicked");
                }, 100);
                var value = $parentElm.find(".qtyValue").val();
                if (value > 1) {
                    value--;
                }
                $parentElm.find(".qtyValue").val(value);
            });
        };


        /* password show hide on form field  */
        if ($(".eye .icon-2").length) {
            $(".eye .icon-2").click(function () {
                var x = document.getElementById("password-field");
                if (x.type === "password") {
                    x.type = "text";
                } else {
                    x.type = "password";
                }
                $(this).hide();
                $(".eye .icon-1").css("display", "block");
            });
        };

        if ($(".eye .icon-1").length) {
            $(".eye .icon-1").click(function () {
                var x = document.getElementById("password-field");
                if (x.type === "text") {
                    x.type = "password";
                } else {
                    x.type = "text";
                }
                $(this).hide();
                $(".eye .icon-2").css("display", "block");
            });
        };


        /****======  Bottom to Top Scroll Js  ======*******/
        var ScrollTop = $(".scrollToTop");
        $(window).on("scroll", function () {
            if ($(this).scrollTop() < 500) {
                ScrollTop.removeClass("active");
            } else {
                ScrollTop.addClass("active");
            }
        });
        $(".scrollToTop").on("click", function () {
            $("html, body").animate({
                scrollTop: 0
            }, 250);
            return false;
        });

        $(window).on("load", function () {

            /****======  Preloader Js  ======*******/
            $(".loader").delay(500).animate({
                "opacity": "0"
            }, 500, function () {
                $(".loader").css("display", "none");
            });
        });
    }

    $(document).on('changed', function () { // ставится для Vue
        initMainJS();
    }); // ставится для Vue
    $(document).on('changedMenu', function () {
        initMenu();
    });
    $(document).on('changedBanner', function () {
        initBanner();
    });
    $(document).on('changedReviewSlider', function () {
        initReviewSlider();
    });
}(jQuery));
