@extends('layout')

@section('title', 'Détails étudiant')

@section('content')

<h2>@lang('lang.text_Details')</h2>

<ul class="list-group mb-3">
    <li class="list-group-item"><strong>@lang('lang.text_Name') :</strong> {{ $student->user->name }}</li>
    <li class="list-group-item"><strong>@lang('lang.text_Address') :</strong> {{ $student->address }}</li>
    <li class="list-group-item"><strong>@lang('lang.text_Phone') :</strong> {{ $student->phone }}</li>
    <li class="list-group-item"><strong>@lang('lang.text_Email') :</strong> {{ $student->user->email }}</li>
    <li class="list-group-item"><strong>@lang('lang.text_Birthday') :</strong> {{ $student->birthday }}</li>
    <li class="list-group-item"><strong>@lang('lang.text_City') :</strong> {{ $student->city->name }}</li>
</ul>

<a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning">@lang('lang.text_Edit')</a>
<a href="{{ route('students.index') }}" class="btn btn-secondary">@lang('lang.text_Go_Back')</a>

@endsection
