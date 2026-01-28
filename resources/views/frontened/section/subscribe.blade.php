<section class="subscriber-area pt-60px pb-60px bg-gray position-relative overflow-hidden">
    <span class="stroke-shape stroke-shape-1"></span>
    <span class="stroke-shape stroke-shape-2"></span>
    <span class="stroke-shape stroke-shape-3"></span>
    <span class="stroke-shape stroke-shape-4"></span>
    <span class="stroke-shape stroke-shape-5"></span>
    <span class="stroke-shape stroke-shape-6"></span>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5">
                <div class="section-heading py-4">
                    <h5 class="ribbon ribbon-lg mb-2">Newsletter</h5>
                    <h2 class="section__title mb-1">Subscribe to newsletter</h2>
                    <p class="section__desc">Stay in the know on new free e-book</p>
                </div><!-- end section-heading -->
            </div><!-- end col-lg-5 -->
            <div class="col-lg-5 ml-auto">
                <form method="post" action="{{ route('subscriber.store') }}" class="subscriber-form" id="subscriber-form">
                    @csrf
                    <div class="input-group">
                        <input type="email" name="email" class="form-control form--control pl-3" placeholder="Enter email address" required>
                        <div class="input-group-append">
                            <button class="btn theme-btn" type="submit" id="subscribe-btn">Subscribe <i class="la la-arrow-right icon ml-1"></i></button>
                        </div>
                    </div>
                    <p class="fs-14 mt-1">
                        <i class="la la-lock mr-1"></i>Your information is safe with us! unsubscribe anytime.
                    </p>
                </form>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function(){
        $('#subscriber-form').on('submit', function(e){
            e.preventDefault();
            var formData = $(this).serialize();
            var btn = $('#subscribe-btn');
            
            $.ajax({
                url: "{{ route('subscriber.store') }}",
                type: "POST",
                data: formData,
                success: function(response){
                    // Show toaster notification (assuming toastr is available in master layout)
                    if(typeof toastr !== 'undefined'){
                        toastr[response['alert-type']](response['message']);
                    } else {
                        alert(response['message']);
                    }

                    if(response.status === 'Active'){
                        btn.html('Unsubscribe <i class="la la-arrow-right icon ml-1"></i>');
                        btn.removeClass('theme-btn').addClass('btn-danger');
                    } else {
                        btn.html('Subscribe <i class="la la-arrow-right icon ml-1"></i>');
                        btn.removeClass('btn-danger').addClass('theme-btn');
                    }
                },
                error: function(xhr){
                    alert('Error: ' + xhr.responseText);
                }
            });
        });
    });
</script>
            </div><!-- end col-lg-6 -->
        </div><!-- end row -->
    </div><!-- end container -->
</section>