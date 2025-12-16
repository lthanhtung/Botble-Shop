@php use Botble\Media\Facades\RvMedia; @endphp
<div class="ps-top-categories mt-40 mb-40">
    <div class="ps-container">
        <h3>{!! BaseHelper::clean($title) !!}</h3>
        <div class="row justify-content-center">
            @foreach($categories as $category)
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-4 col-6">
                    <div class="ps-block--category">
                        {{-- <a class="ps-block__overlay" href="{{ $category->url }}"></a> --}}
                        <a class="ps-block__overlay"
                           href="{{ route('public.products', array_merge(request()->query(), ['category' => $category->slug])) }}">
                        </a>
{{--                        {!! RvMedia::image($category->image, $category->name, 'small') !!}--}}

                        @php
                            $imageUrl = $category->image
                                ? RvMedia::getImageUrl($category->image, 'small')
                                : "https://cdn1.iconfinder.com/data/icons/aami-web-internet/64/aami3-24-128.png";
                        @endphp
                        <img src="{{ $imageUrl }}" alt="{{ $category->name }}" class="img-fluid">
                        <p>{{ $category->name }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
