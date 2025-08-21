@if (Auth::guard('admin')->check())
    <option value="">Select Child Category</option>
    @foreach ($subcat->childs as $child)
        <option value="{{ $child->id }}">
            {{ $child->name }}
        </option>
    @endforeach
@else
    <option value="">Select Child Category</option>
    @foreach ($subcat->childs as $child)
        <option value="{{ $child->id }}">
            {{ $lang == 'en' ? $child->name : $child["name_$lang"] }}
        </option>
    @endforeach
@endif
