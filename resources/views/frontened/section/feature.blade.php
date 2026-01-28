<section class="feature-area pb-90px">
    <div class="container">
        <div class="row feature-content-wrap">
            @foreach($all_info as $info)
            <div class="col-lg-4 responsive-column-half">
                <div class="info-box">
                    <div class="info-overlay"></div>
                    <div class="icon-element mx-auto shadow-sm">
                       {!! $info->icon !!}
                    </div>
                    <h3 class="info__title">{{ $info->title }}</h3>
                    <p class="info__text">{{ $info->description }}</p>
                </div><!-- end info-box -->
            </div><!-- end col-lg-3 -->
            @endforeach
            
        </div><!-- end row -->
    </div><!-- end container -->
</section>