@extends('layout')

@section('title', 'Modifier étudiant')

@section('content')

<h2>@lang('lang.text_Edit_Student')</h2>

<form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="name" class="form-label">@lang('lang.text_Name')</label>
        <input type="text" id="name" name="name" class="form-control" value="{{old('name', $student->user->name) }}">
        @if($errors->has('name'))
            <div class="text-danger mt-2">
                {{$errors->first('name')}}
            </div>
        @endif
    </div>

    <div class="mb-3">
        <label for="address" class="form-label">@lang('lang.text_Address')</label>
        <input type="text" id="address" name="address" class="form-control" value="{{old('address', $student->address) }}">
        @if($errors->has('address'))
            <div class="text-danger mt-2">
                {{$errors->first('address')}}
            </div>
        @endif
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">@lang('lang.text_Phone')</label>
        <input type="text" id="phone" name="phone" class="form-control" value="{{old('phone', $student->phone) }}">
        @if($errors->has('phone'))
            <div class="text-danger mt-2">
                {{$errors->first('phone')}}
            </div>
        @endif
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">@lang('lang.text_Email')</label>
        <input type="email" id="email" name="email" class="form-control" value="{{old('email', $student->user->email) }}">
        @if($errors->has('email'))
            <div class="text-danger mt-2">
                {{$errors->first('email')}}
            </div>
        @endif
    </div>

    <div class="mb-3">
        <label for="birthday" class="form-label">@lang('lang.text_Birthday')</label>
        <input type="date" id="birthday" name="birthday" class="form-control"
               value="{{old('birthday', $student->birthday) }}">
        @if($errors->has('birthday'))
            <div class="text-danger mt-2">
                {{$errors->first('birthday')}}
            </div>
        @endif    
    </div>

    <div class="mb-3">
        <label for="city_id" class="form-label">@lang('lang.text_City')</label>
        <select name="city_id" id="city_id" class="form-select">
            @foreach ($cities as $city)
                <option value="{{ $city->id }}"
                    @if ($city->id == $student->city_id) selected @endif>
                    {{ $city->name }}
                </option>
            @endforeach
        </select>
        @if($errors->has('city_id'))
            <div class="text-danger mt-2">
                {{$errors->first('city_id')}}
            </div>
         @endif
    </div>

    <button class="btn btn-primary">@lang('lang.text_Update')</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">@lang('lang.text_Cancel')</a>
</form>

@endsection
