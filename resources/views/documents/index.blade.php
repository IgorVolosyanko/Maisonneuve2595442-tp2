@extends('layout')
@section('title', 'liste de fichiers')
@section('content')

<a href="{{ route('documents.create') }}" class="btn btn-primary mb-3">
@lang('lang.text_Add_doc')
</a>

<table class="table table-bordered">
    <tr>
        <th>@lang('lang.text_Title')</th>
        <th>@lang('lang.text_User')</th>
        <th>@lang('lang.text_Date')</th>
        <th>@lang('lang.text_File')</th>
    </tr>

    @foreach($documents as $doc)
    <tr>
        @if($doc->lang == app()->getLocale())
            <td>{{ $doc->title }}</td>
            <td>{{ $doc->user->name }}</td>
            <td>{{ $doc->created_at }}</td>
            <td>
            <a href="{{ asset('storage/'.$doc->file) }}" target="_blank">
            @lang('lang.text_Download')
            </a>
            @if(Auth::user()->name == $doc->user->name)
                <a href="{{route('documents.edit', $doc->id)}}" class="btn btn-warning btn-sm mx-2">@lang('lang.text_Edit')</a>
                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal-{{$doc->id}}"
                >
                    @lang('lang.text_Delete')
                </button>
            @endif
            </td>
        @endif
    </tr>
    <!-- Modal -->
<div class="modal fade" id="deleteModal-{{$doc->id}}" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="deleteModalLabel">@lang('lang.text_Delete')</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Annuler"></button>
      </div>
      <div class="modal-body">
      @lang('lang.text_Warning') <strong>{{$doc->title}}</strong>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('lang.text_Cancel')</button>
        
        <form action="{{ route('documents.destroy', $doc->id) }}" method="POST">
            @csrf
            @method('delete')
            <button type="submit" class="btn btn-secondary btn-danger">@lang('lang.text_Delete')</button>
        </form>
      </div>
    </div>
    </div>
    </div>
    @endforeach
</table>
{{$documents}}

@endsection