@extends('layout')
@section('title', 'Welcome')
@section('content')
<div class="container">
    <div class="row justify-content-center my-5">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h1 class="text-center">@lang('lang.text_Welcome') {{config('app.name')}}</h1>
                    <h2 class="text-center">@lang('lang.text_main')</h2>
                </div>
                <div class="card-body">
                    <!-- <p class="lead">C'est un site Internet visant à collecter des informations auprès des étudiants du Collège Maisonneuve.</p> -->
                    @lang('lang.text_info')
                    <!-- <p>Tous les étudiants de Maisonneuve sont les Bienvenus !</p> -->
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('students.index') }}" class="btn btn-primary">@lang('lang.text_See_List')</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 