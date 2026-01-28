<script src="{{ asset('frontened/js/jquery-3.4.1.min.js') }}"></script>
<script src="{{ asset('frontened/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('frontened/js/bootstrap-select.min.js') }}"></script>
<script src="{{ asset('frontened/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('frontened/js/isotope.js') }}"></script>
<script src="{{ asset('frontened/js/waypoint.min.js') }}"></script>
<script src="{{ asset('frontened/js/jquery.counterup.min.js') }}"></script>
<script src="{{ asset('frontened/js/fancybox.js') }}"></script>
<script src="{{ asset('frontened/js/datedropper.min.js') }}"></script>
<script src="{{ asset('frontened/js/emojionearea.min.js') }}"></script>
<script src="{{ asset('frontened/js/tooltipster.bundle.min.js') }}"></script>
<script src="{{ asset('frontened/js/jquery.lazy.min.js') }}"></script>
<script src="{{ asset('frontened/js/main.js') }}"></script>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
 @if(Session::has('message'))
 var type = "{{ Session::get('alert-type','info') }}"
 switch(type){
    case 'info':
    toastr.info(" {{ Session::get('message') }} ");
    break;

    case 'success':
    toastr.success(" {{ Session::get('message') }} ");
    break;

    case 'warning':
    toastr.warning(" {{ Session::get('message') }} ");
    break;

    case 'error':
    toastr.error(" {{ Session::get('message') }} ");
    break; 
 }
 @endif 
</script>
<script>
// Handle category navigation from header
// Handle category navigation from header
$(document).ready(function() {
    function handleCategoryHash() {
        if (window.location.hash) {
            var hash = window.location.hash;
            
            // Check if it's a category hash
            if (hash.startsWith('#cat-')) {
                // Extract the category ID
                var categoryId = hash.replace('#cat-', '');
                
                // Activate the corresponding tab
                var tabId = 'cat-tab-' + categoryId;
                var tabElement = $('#' + tabId);
                
                if (tabElement.length) {
                    // Trigger the tab
                    tabElement.tab('show');
                    
                    // Scroll to the course section
                    $('html, body').animate({
                        scrollTop: $('.course-area').offset().top - 100
                    }, 800);
                }
            }
        }
    }

    // Run on page load
    handleCategoryHash();

    // Run on hash change (if user clicks link while on home page)
    $(window).on('hashchange', function() {
        handleCategoryHash();
    });
});
</script>

<script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function addToWishlist(course_id) {
        $.ajax({
            type: "POST",
            dataType: 'json',
            url: "/wishlist/add/" + course_id,
            success: function(data) {
                if (data.success) {
                    toastr.success(data.success);
                    // Make the wishlist icon red
                    $('.wishlist-icon-' + course_id).removeClass('la-heart-o').addClass('la-heart').css('color', 'red');
                    wishlist(); // update count
                } else if (data.info) {
                    toastr.info(data.info);
                    // Remove red color and revert icon
                    $('.wishlist-icon-' + course_id).removeClass('la-heart').addClass('la-heart-o').css('color', '');
                    wishlist(); // update count
                } else {
                    toastr.error(data.error);
                }
            }
        });
    }

    function wishlist() {
        $.ajax({
            type: "GET",
            dataType: 'json',
            url: "/wishlist/get-course/",
            success: function(response) {
                $('#wishQty').text(response.wishQty);
                var rows = ""
                $.each(response.wishlist, function(key, value) {
                    rows += `
                    <li class="media media-card">
                        <a href="/course/${value.course.id}/${value.course.course_name_slug}" class="media-img">
                            <img src="/${value.course.course_image}" alt="Course image">
                        </a>
                        <div class="media-body">
                            <h5><a href="/course/${value.course.id}/${value.course.course_name_slug}">${value.course.course_name}</a></h5>
                            <span class="d-block lh-18 py-1">${value.course.instructor ? value.course.instructor.name : 'Instructor'}</span>
                            <p class="text-black font-weight-semi-bold lh-18">$${value.course.discount_price ? value.course.discount_price : value.course.selling_price} </p>
                        </div>
                    </li>
                    `
                    $('.wishlist-icon-' + value.course_id).removeClass('la-heart-o').addClass('la-heart').css('color', 'red');
                });
                
                if (response.wishQty > 0) {
                     rows += `<li>
                                <a href="{{ route('frontened.wishlist') }}" class="btn theme-btn w-100 mt-2">Go to Wishlist <i class="la la-arrow-right icon ml-1"></i></a>
                            </li>`;
                } else {
                     rows = `<li class="media media-card"><div class="media-body text-center">Your wishlist is empty</div></li>`;
                }

                $('#wishlistCourses').html(rows);
            }
        });
    }


    // Load wishlist on page load
    $(document).ready(function() {
        wishlist();
        cart(); // Load cart on page load
    });

    // Add to Cart function
    function addToCart(course_id) {
        $.ajax({
            type: "POST",
            dataType: 'json',
            url: "/cart/add/" + course_id,
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(data) {
                cart(); // Update cart count and dropdown
                
                if (data.error) {
                    toastr.error(data.error);
                } else {
                    toastr.success(data.success);
                }
            }
        });
    }

    // Buy Course function
    function buyCourse(course_id) {
        $.ajax({
            type: "POST",
            dataType: 'json',
            url: "/cart/add/" + course_id,
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(data) {
                cart(); // Update cart count
                
                if (data.error) {
                    toastr.error(data.error);
                    // Redirect to cart regardless if error (maybe already in cart)
                    window.location.href = "{{ route('frontened.cart') }}";
                } else {
                    toastr.success('Course added to cart, redirecting...');
                    window.location.href = "{{ route('frontened.cart') }}"; // Redirect to cart
                }
            }
        });
    }

    // Get Cart Courses function
    function cart() {
        $.ajax({
            type: "GET",
            dataType: 'json',
            url: "/cart/get-course/",
            success: function(response) {
                $('#cartQty').text(response.cartQty);
                var rows = ""
                $.each(response.carts, function(key, value) {
                    rows += `
                    <li class="media media-card">
                        <a href="/course/${value.course.id}/${value.course.course_name_slug}" class="media-img">
                            <img src="/${value.course.course_image}" alt="Course image">
                        </a>
                        <div class="media-body">
                            <h5><a href="/course/${value.course.id}/${value.course.course_name_slug}">${value.course.course_name}</a></h5>
                            <span class="d-block lh-18 py-1">${value.course.instructor ? value.course.instructor.name : 'Instructor'}</span>
                            <p class="text-black font-weight-semi-bold lh-18">$${value.course.discount_price ? value.course.discount_price : value.course.selling_price} </p>
                        </div>
                    </li>
                    `
                });
                
                if (response.cartQty > 0) {
                     rows += `<li>
                                <a href="{{ route('frontened.cart') }}" class="btn theme-btn w-100 mt-2">Go to Cart <i class="la la-arrow-right icon ml-1"></i></a>
                            </li>`;
                } else {
                     rows = `<li class="media media-card"><div class="media-body text-center">Your cart is empty</div></li>`;
                }

                $('#cartCourses').html(rows);
            }
        });
    }

    // Remove from Cart function
    function removeFromCart(cart_id) {
        if(confirm('Are you sure you want to remove this course from your cart?')) {
            $.ajax({
                type: "GET",
                url: "/cart/remove/" + cart_id,
                success: function(data) {
                    toastr.success(data.success);
                    cart(); // Update header count
                    location.reload(); // Reload page to update the list
                }
            });
        }
    }

    // Update Cart function
    function updateCart() {
        var cartData = [];
        $('.qtyInput').each(function() {
            var cart_id = $(this).data('cart-id');
            var quantity = $(this).val();
            cartData.push({
                cart_id: cart_id,
                quantity: quantity
            });
        });

        // Update each cart item
        var promises = [];
        cartData.forEach(function(item) {
            promises.push(
                $.ajax({
                    type: "POST",
                    url: "/cart/update-quantity",
                    data: {
                        _token: '{{ csrf_token() }}',
                        cart_id: item.cart_id,
                        quantity: item.quantity
                    }
                })
            );
        });

        // Wait for all updates to complete
        $.when.apply($, promises).done(function() {
            toastr.success('Cart updated successfully');
            location.reload(); // Reload to show updated totals
        }).fail(function() {
            toastr.error('Failed to update cart');
        });
    }

    // Quantity Increase/Decrease handlers
    $(document).ready(function() {
        // Increase quantity
        $('.qtyInc').on('click', function() {
            var input = $(this).siblings('.qtyInput');
            var currentVal = parseInt(input.val());
            if (!isNaN(currentVal)) {
                input.val(currentVal + 1);
            }
        });

        // Decrease quantity
        $('.qtyDec').on('click', function() {
            var input = $(this).siblings('.qtyInput');
            var currentVal = parseInt(input.val());
            if (!isNaN(currentVal) && currentVal > 1) {
                input.val(currentVal - 1);
            }
        });
    });
</script>
