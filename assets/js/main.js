"use strict";

(function ($) {
  /*------------------
        Preloader
    --------------------*/
  $(window).on("load", function () {
    $(".loader").fadeOut();
    $("#preloder").delay(200).fadeOut("slow");

    /*------------------
            Product filter
        --------------------*/
    $(".filter__controls li").on("click", function () {
      $(".filter__controls li").removeClass("active");
      $(this).addClass("active");
    });
    if ($(".property__gallery").length > 0) {
      var containerEl = document.querySelector(".property__gallery");
      var mixer = mixitup(containerEl);
    }
  });

  /*------------------
        Background Set
    --------------------*/
  $(".set-bg").each(function () {
    var bg = $(this).data("setbg");
    $(this).css("background-image", "url(" + bg + ")");
  });

  //Search Switch
  $(".search-switch").on("click", function () {
    $(".search-model").fadeIn(400);
  });

  $(".search-close-switch").on("click", function () {
    $(".search-model").fadeOut(400, function () {
      $("#search-input").val("");
    });
  });

  //Canvas Menu
  $(".canvas__open").on("click", function () {
    $(".offcanvas-menu-wrapper").addClass("active");
    $(".offcanvas-menu-overlay").addClass("active");
  });

  $(".offcanvas-menu-overlay, .offcanvas__close").on("click", function () {
    $(".offcanvas-menu-wrapper").removeClass("active");
    $(".offcanvas-menu-overlay").removeClass("active");
  });

  /*------------------
		Navigation
	--------------------*/
  $(".header__menu").slicknav({
    prependTo: "#mobile-menu-wrap",
    allowParentLinks: true,
  });

  /*------------------
        Accordin Active
    --------------------*/
  $(".collapse").on("shown.bs.collapse", function () {
    $(this).prev().addClass("active");
  });

  $(".collapse").on("hidden.bs.collapse", function () {
    $(this).prev().removeClass("active");
  });

  /*--------------------------
        Banner Slider
    ----------------------------*/
  $(".banner__slider").owlCarousel({
    loop: true,
    margin: 0,
    items: 1,
    dots: true,
    smartSpeed: 1200,
    autoHeight: false,
    autoplay: true,
  });

  /*--------------------------
        Product Details Slider
    ----------------------------*/
  $(".product__details__pic__slider")
    .owlCarousel({
      loop: false,
      margin: 0,
      items: 1,
      dots: false,
      nav: true,
      navText: [
        "<i class='arrow_carrot-left'></i>",
        "<i class='arrow_carrot-right'></i>",
      ],
      smartSpeed: 1200,
      autoHeight: false,
      autoplay: false,
      mouseDrag: false,
      startPosition: "URLHash",
    })
    .on("changed.owl.carousel", function (event) {
      var indexNum = event.item.index + 1;
      product_thumbs(indexNum);
    });

  function product_thumbs(num) {
    var thumbs = document.querySelectorAll(".product__thumb a");
    thumbs.forEach(function (e) {
      e.classList.remove("active");
      if (e.hash.split("-")[1] == num) {
        e.classList.add("active");
      }
    });
  }

  /*------------------
		Magnific
    --------------------*/
  $(".image-popup").magnificPopup({
    type: "image",
  });

  $(".nice-scroll").niceScroll({
    cursorborder: "",
    cursorcolor: "#dddddd",
    boxzoom: false,
    cursorwidth: 5,
    background: "rgba(0, 0, 0, 0.2)",
    cursorborderradius: 50,
    horizrailenabled: false,
  });

  /*------------------
        CountDown
    --------------------*/
  // For demo preview start
  var today = new Date();
  var dd = String(today.getDate()).padStart(2, "0");
  var mm = String(today.getMonth() + 1).padStart(2, "0"); //January is 0!
  var yyyy = today.getFullYear();

  if (mm == 12) {
    mm = "01";
    yyyy = yyyy + 1;
  } else {
    mm = parseInt(mm) + 1;
    mm = String(mm).padStart(2, "0");
  }
  var timerdate = mm + "/" + dd + "/" + yyyy;
  // For demo preview end

  // Uncomment below and use your date //

  /* var timerdate = "2020/12/30" */

  $("#countdown-time").countdown(timerdate, function (event) {
    $(this).html(
      event.strftime(
        "<div class='countdown__item'><span>%D</span> <p>Day</p> </div>" +
          "<div class='countdown__item'><span>%H</span> <p>Hour</p> </div>" +
          "<div class='countdown__item'><span>%M</span> <p>Min</p> </div>" +
          "<div class='countdown__item'><span>%S</span> <p>Sec</p> </div>"
      )
    );
  });

  /*-------------------
		Range Slider
	--------------------- */
  var rangeSlider = $(".price-range"),
    minamount = $("#minamount"),
    maxamount = $("#maxamount"),
    minPrice = rangeSlider.data("min"),
    maxPrice = rangeSlider.data("max");
  rangeSlider.slider({
    range: true,
    min: minPrice,
    max: maxPrice,
    values: [minPrice, maxPrice],
    slide: function (event, ui) {
      minamount.val("$" + ui.values[0]);
      maxamount.val("$" + ui.values[1]);
    },
  });
  minamount.val("$" + rangeSlider.slider("values", 0));
  maxamount.val("$" + rangeSlider.slider("values", 1));

  /*------------------
		Single Product
	--------------------*/
  $(".product__thumb .pt").on("click", function () {
    var imgurl = $(this).data("imgbigurl");
    var bigImg = $(".product__big__img").attr("src");
    if (imgurl != bigImg) {
      $(".product__big__img").attr({ src: imgurl });
    }
  });

  /*-------------------
		Quantity change
	--------------------- */
  var proQty = $(".pro-qty");
  proQty.prepend('<span class="dec qtybtn">-</span>');
  proQty.append('<span class="inc qtybtn">+</span>');
  proQty.on("click", ".qtybtn", function () {
    var $button = $(this);
    var oldValue = $button.parent().find("input").val();
    if ($button.hasClass("inc")) {
      var newVal = parseFloat(oldValue) + 1;
    } else {
      // Don't allow decrementing below zero
      if (oldValue > 0) {
        var newVal = parseFloat(oldValue) - 1;
      } else {
        newVal = 0;
      }
    }
    $button.parent().find("input").val(newVal);
  });

  /*-------------------
		Radio Btn
	--------------------- */
  $(".size__btn label").on("click", function () {
    $(".size__btn label").removeClass("active");
    $(this).addClass("active");
  });

  /*-------------------
    Wishlist AJAX Update (Enhanced)
--------------------- */
  jQuery(function ($) {
    function updateWishlistCount() {
      // التأكد من جلب رابط الـ AJAX بشكل صحيح
      var ajaxUrl =
        typeof ec_ashion_vars !== "undefined"
          ? ec_ashion_vars.ajax_url
          : "/wp-admin/admin-ajax.php";

      $.ajax({
        url: ajaxUrl,
        type: "POST",
        data: {
          action: "ec_get_wishlist_count",
        },
        success: function (res) {
          if (res.success) {
            // تحديث الرقم في كل العناصر التي تحمل كلاس wishlist-count أو id wishlist-count
            $(".wishlist-count, #wishlist-count").text(res.data.count);
          }
        },
      });
    }

    // التنفيذ عند تحميل الصفحة
    updateWishlistCount();

    // التنفيذ فور حدوث أي تغيير في المفضلة (إضافة أو حذف)
    $(document).on("added_to_wishlist removed_from_wishlist", function () {
      // ننتظر قليلاً حتى تنتهي الإضافة من معالجة بياناتها ثم نحدث العداد
      setTimeout(updateWishlistCount, 500);
    });
  });

  // إظهار الإشعارات الموجودة مسبقاً (تأكد أنها تحمل كلاس show)
  $(".custom-wc-toast").each(function () {
    var $t = $(this);
    // تأكد من إضافة كلاس show لتمكين التحريك
    $t.addClass("show");
    // إغلاق تلقائي بعد 5 ثواني
    setTimeout(function () {
      $t.animate({ opacity: 0, top: "-=10" }, 250, function () {
        $t.remove();
      });
    }, 5000);
  });

  // إغلاق عند الضغط على زر الإغلاق
  $(document).on("click", ".custom-wc-toast .toast-close", function (e) {
    e.preventDefault();
    var $toast = $(this).closest(".custom-wc-toast");
    $toast.animate({ opacity: 0, top: "-=10" }, 250, function () {
      $toast.remove();
    });
  });

  // مراقبة DOM لإشعارات جديدة تضاف ديناميكياً (مثلاً بعد AJAX)
  var observer = new MutationObserver(function (mutations) {
    mutations.forEach(function (mutation) {
      mutation.addedNodes.forEach(function (node) {
        var $node = $(node);
        if ($node.hasClass && $node.hasClass("custom-wc-toast")) {
          // عرض وتحريك
          $node.addClass("show");
          // إغلاق تلقائي
          setTimeout(function () {
            $node.animate({ opacity: 0, top: "-=10" }, 250, function () {
              $node.remove();
            });
          }, 5000);
        }
      });
    });
  });

  // ابدأ المراقبة على body
  observer.observe(document.body, { childList: true, subtree: true });

/*------------------
        Wishlist icons
    --------------------*/
  var transformWishlist = function () {
    var $wishlistTable = $(".wishlist-table-wrapper");

    if ($wishlistTable.length > 0) {
      // زر الحذف → أيقونة سلة
      $wishlistTable.find(".remove_from_wishlist, .remove_item").each(function () {
        if (!$(this).find("i.fa-trash").length) {
          $(this).html('<i class="fa fa-trash"></i>');
        }
      });

      // زر الإضافة للسلة → أيقونة حقيبة
      $wishlistTable.find(".add_to_cart, .add_to_cart_button").each(function () {
        if (!$(this).find("i.fa-shopping-bag").length) {
          $(this).html('<i class="fa fa-shopping-bag"></i>');
        }
      });
    }
  };

  var styleWishlist = function () {
    $(".wishlist-table-wrapper .wishlist-items-wrapper tr").each(function () {
      var $row = $(this);
      var $add = $row.find(".product-add-to-cart a");
      var $remove = $row.find(".product-remove a");
      if ($add.length || $remove.length) {
        var $wrapper = $row.find(".product-actions");
        if (!$wrapper.length) {
          $wrapper = $('<div class="product-actions"></div>');
          $row.find(".product-stock-status").after($wrapper);
        }
        if ($add.length && !$wrapper.find($add).length) $wrapper.append($add);
        if ($remove.length && !$wrapper.find($remove).length) $wrapper.append($remove);
      }
    });
  };

  // تنفيذ عند تحميل الصفحة
  $(document).ready(function () {
    transformWishlist();
    styleWishlist();
  });

  // تنفيذ عند تحديثات AJAX من WooCommerce/YITH
  $(document).on(
    "added_to_cart updated_wishlist yith_wcwl_fragment_loaded yith-wcwl-updated yith_wcwl_init_after_ajax",
    function () {
      setTimeout(function () {
        transformWishlist();
        styleWishlist();
      }, 50);
    }
  );




  /*------------------
        Contact Form Validation
    --------------------*/
    $(document).ready(function () {
        $('#ec-contact-form').on('submit', function (e) {
            
            // تعريف النصوص هنا بدلاً من PHP بالداخل
            var msg_name    = "Please enter your name";
            var msg_email   = "Invalid email address";
            var msg_message = "Message cannot be empty";

            var name = $.trim($('[name="ec_name"]').val());
            var email = $.trim($('[name="ec_email"]').val());
            var message = $.trim($('[name="ec_message"]').val());

            var errors = [];

            if (!name.length) errors.push(msg_name);
            
            var emailReg = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailReg.test(email)) errors.push(msg_email);
            
            if (!message.length) errors.push(msg_message);

            if (errors.length) {
                e.preventDefault();
                
                // إنشاء التنبيه وإضافة الأخطاء كنص نقي
                var $alert = $('<div class="alert alert-danger" role="alert"></div>');
                
                // دمج الأخطاء بفاصل سطر
                var errorHtml = errors.join('<br>');
                $alert.html(errorHtml); 

                $('.contact__form .alert').remove();
                $('.contact__form h5').after($alert);

                $('html, body').animate({ 
                    scrollTop: $('.contact__form').offset().top - 100 
                }, 300);

                return false;
            }
        });
    });


})(jQuery);
