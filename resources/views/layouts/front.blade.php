<!DOCTYPE html>
<html lang="en">


@include('common.front.fronthead')

<body>
    
<div class="boxed_wrapper">
    @include('common.front.frontheader')

    @yield('content')

    @include('common.front.frontfooter')

   

    @include('common.front.frontfooterjs')

    @yield('scripts')
</div>

</body>



</html>
