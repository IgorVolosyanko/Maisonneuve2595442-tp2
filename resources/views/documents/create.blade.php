@extends('layout')
@section('title', 'Ajouter un fichier')
@section('content')

<form method="POST" action="{{ isset($edit) ? route('documents.update', $document->id) : route('documents.store') }}" enctype="multipart/form-data">
@csrf 
@if(isset($edit))
    @method('PUT')
@endif
<div class="mb-3">
    <label>@lang('lang.text_Title')</label>
    <input type="text" name="title" class="form-control" value=" @if(isset($edit)) {{ $document->title}} @endif">
    @if($errors->has('title'))
        <div class="text-danger mt-2">
            {{$errors->first('title')}}
        </div>
    @endif
</div>

<div class="mb-3">
    <label>@lang('lang.text_File')</label>
    <input type="file" name="file" class="form-control" >
    @if($errors->has('file'))
        <div class="text-danger mt-2">
            {{$errors->first('file')}}
        </div>
    @endif
</div>

<div class="mb-3">
    <label class="form-label">@lang('lang.text_Language')</label>                
        <select name="lang" class="form-select">
        <option value="fr">Français </option>
        <option value="en">English</option>
    </select>
</div>



@if(isset($edit))
    <button class="btn btn-primary">@lang('lang.text_Edit')</button>
@else    
    <button class="btn btn-success">Enregistrer</button>
@endif

</form>

@endsection