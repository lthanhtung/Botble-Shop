{{--<div class="form-group">--}}
{{--    <label for="title">Tiêu đề:</label>--}}
{{--    <input type="text" name="title" value="{{ Arr::get($attributes, 'title') }}" class="form-control">--}}
{{--</div>--}}

<div class="form-group">
    <label for="title">Tiêu đề:</label>
    <input type="text" name="title" value="{{ Arr::get($attributes, 'title') }}" class="form-control">
</div>

<div class="form-group">
    <label for="style">Chọn style:</label>
    <select name="style" class="form-control">
        <option value="default" {{ Arr::get($attributes, 'style') === 'default' ? 'selected' : '' }}>Mặc định</option>
        <option value="carousel" {{ Arr::get($attributes, 'style') === 'carousel' ? 'selected' : '' }}>Carousel</option>
        <option value="grid" {{ Arr::get($attributes, 'style') === 'grid' ? 'selected' : '' }}>Grid</option>
    </select>
</div>
