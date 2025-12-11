@extends('layouts.admin')
@section('page-title','Create Custom Field')
@section('content')
<form method="post" action="{{ route('custom-fields.store') }}">
  @csrf
  <input name="label" placeholder="Label" class="p-2 border w-full mb-2" />
  <input name="key" placeholder="Key (slug)" class="p-2 border w-full mb-2" />
  <select name="type" class="p-2 border w-full mb-2"><option value="text">Text</option><option value="textarea">Textarea</option><option value="date">Date</option></select>
  <textarea name="options" placeholder="Options (one per line)" class="p-2 border w-full mb-2"></textarea>
  <textarea name="validation" placeholder='Validation JSON e.g. {"required":true}' class="p-2 border w-full mb-2"></textarea>
  <button type="submit" class="p-2 bg-black text-white">Create</button>
</form>
@endsection
