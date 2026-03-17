@extends('layout')
@section('title', 'Ajouter un étudiant')
@section('content')

<h2>Ajouter un étudiant</h2>

<form action="{{ route('students.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label">Nom</label>
        <input type="text" name="name" class="form-control" id="name" value="{{ old('name') }}">
        @if($errors->has('name'))
            <div class="text-danger mt-2">
                {{$errors->first('name')}}
            </div>
        @endif
    </div>

    <div class="mb-3">
        <label for="address" class="form-label">Adresse</label>
        <input type="text" name="address" class="form-control" id="address" value="{{ old('address') }}">
        @if($errors->has('address'))
            <div class="text-danger mt-2">
                {{$errors->first('address')}}
            </div>
        @endif
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label">Téléphone</label>
        <input type="text" name="phone" class="form-control" id="phone" value="{{ old('phone') }}">
        @if($errors->has('phone'))
            <div class="text-danger mt-2">
                {{$errors->first('phone')}}
            </div>
        @endif
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}">
        @if($errors->has('email'))
            <div class="text-danger mt-2">
                {{$errors->first('email')}}
            </div>
        @endif
    </div>

    <div class="mb-3">
        <label for="birthday" class="form-label">Date de naissance</label>
        <input type="date" name="birthday" class="form-control" id="birthdate" value="{{old('birthday')}}">
        @if($errors->has('birthday'))
            <div class="text-danger mt-2">
                {{$errors->first('birthday')}}
            </div>
        @endif
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Mot de passe</label>
        <input type="password" name="password" class="form-control" id="password" value="{{old('password')}}">
        @if($errors->has('password'))
            <div class="text-danger mt-2">
                {{$errors->first('password')}}
            </div>
        @endif
    </div>

    <div class="mb-3">
        <label for="city_id" class="form-label">Ville</label>
        <select name="city_id" class="form-select" id="city_id">
            <option value="">-- Choisir une ville --</option>
            @foreach ($cities as $city)
                <option value="{{ $city ->id }}"  @if($city['id']== old('city_id')) selected @endif>{{$city['city']}}
                    {{ $city->name}}
                </option>
            @endforeach
        </select>
        @if($errors->has('city_id'))
            <div class="text-danger mt-2">
                {{$errors->first('city_id')}}
            </div>
        @endif
    </div>

    <button class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Annuler</a>
</form>

@endsection
