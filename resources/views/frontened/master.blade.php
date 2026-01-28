
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Home</title>
    @include('frontened.section.link')
</head>
<body>


@include('frontened.section.loader')


<!--======================================
        START HEADER AREA
    ======================================-->
@include('frontened.section.header')

@yield('content')
<!--======================================
        END HEADER AREA
======================================-->



<!-- ================================
         END FOOTER AREA
================================= -->
@include('frontened.section.footer')
<!-- end footer-area -->
<!-- ================================
          END FOOTER AREA
================================= -->

<!-- start scroll top -->
<div id="scroll-top">
    <i class="la la-arrow-up" title="Go top"></i>
</div>
<!-- end scroll top -->
@include('frontened.section.tooltip')
<!-- end tooltip_templates -->


<!-- template js files -->
@include('frontened.section.script')
</body>
</html>