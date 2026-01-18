<div>
    <!-- Walk as if you are kissing the Earth with your feet. - Thich Nhat Hanh -->
</div>
@if(session()->has($type))
<div class="alert alert-{{ $type }}">
    {{ session($type)}}
</div>
@endif
