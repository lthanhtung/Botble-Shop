{{--<div class="text-center p-4 bg-light rounded">--}}
{{--    <h3>{{ $title ?? 'Xin chào' }}</h3>--}}
{{--    <p>Đây là shortcode đầu tiên của bạn 🚀</p>--}}
{{--</div>--}}

<div class="hello-world {{ $style }}">
    <h2>{{ $title }}</h2>
    @if($style === 'carousel')
        <p>Đây là style carousel với layout đặc biệt.</p>
    @elseif($style === 'grid')
        <p>Đây là style grid với layout khác.</p>
    @else
        <p>Layout mặc định.</p>
    @endif
</div>
