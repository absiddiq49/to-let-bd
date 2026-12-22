@extends('layout')
@section('body')
<form method="post" action="/listings" enctype="multipart/form-data" class="grid">@csrf
<select name="district" required><option value="">জেলা বাছুন</option>@foreach(config('tolet.districts') as $d)<option @selected(old('district')===$d)>{{ $d }}</option>@endforeach</select>
<select name="type" required>@foreach(config('tolet.types') as $t)<option @selected(old('type')===$t)>{{ $t }}</option>@endforeach</select>
<input name="area" value="{{ old('area') }}" placeholder="এলাকা" required><input name="rent" type="number" value="{{ old('rent') }}" placeholder="মাসিক ভাড়া" required>
<input name="photo" type="file" accept="image/jpeg,image/png,image/webp"><button>জমা দিন</button>
</form>
@endsection
