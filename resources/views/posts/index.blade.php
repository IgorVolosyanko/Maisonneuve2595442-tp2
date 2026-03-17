@extends('layout')
@section('title', 'Ajouter un étudiant')
@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>@lang('lang.text_Post_List')</h2>
</div>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>@lang('lang.text_Post')</th>
            <th width="180">@lang('lang.text_Actions')</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($posts as $post)
        <tr>    
            @if($post->lang == app()->getLocale())
                <td><p><strong>{{$post->user->name}}</strong> [ {{$post->created_at}} ] </p>
                    <strong>{{ $post->title }}</strong>
                    <p>{{$post->contenu}}</p>
                </td>
                <td class="flex gap-1">
                    @if(Auth::user()->name == $post->user->name)
                        <a href="{{route('posts.edit', $post->id)}}" class="btn btn-warning btn-sm">@lang('lang.text_Edit')</a>
                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal-{{$post->id}}"
                            >
                            @lang('lang.text_Delete')
                        </button>
                    @endif
                </td>
            @endif
        </tr>
        <!-- Modal -->
<div class="modal fade" id="deleteModal-{{$post->id}}" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="deleteModalLabel">@lang('lang.text_Delete')</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Annuler"></button>
      </div>
      <div class="modal-body">
      @lang('lang.text_Warning') <strong>{{$post->title}}</strong>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('lang.text_Cancel')</button>
        
        <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
            @csrf
            @method('delete')
            <button type="submit" class="btn btn-secondary btn-danger">@lang('lang.text_Delete')</button>
        </form>
      </div>
    </div>
  </div>
</div>
        @endforeach
    </tbody>
</table>

<div class="container my-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white fw-bold">
            @lang('lang.text_Write_Post')
        </div>
        <div class="card-body">
            <form method="POST" action="{{ isset($edit) ? route('posts.update', $post->id) : route('posts.store') }}">
            @csrf
            @if(isset($edit))
                @method('PUT')
            @endif
            <div class="mb-3">
                <label class="form-label">@lang('lang.text_Title_Post')</label>
                <input type="text" name="title" class="form-control" placeholder="Entrer le titre"
                value="@isset($edit){{$post->title}}@endisset">
                @if($errors->has('title'))
                    <div class="text-danger mt-2">
                        {{$errors->first('title')}}
                    </div>
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label">@lang('lang.text_Content')</label>
                <textarea class="form-control" name="contenu" rows="5" placeholder="Écrire votre message..." 
                >@isset($edit){{$post->contenu}}@endisset</textarea>
                @if($errors->has('contenu'))
                    <div class="text-danger mt-2">
                        {{$errors->first('contenu')}}
                    </div>
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label">@lang('lang.text_Language')</label>                
                <select name="lang" class="form-select">
                <option value="fr">@isset($edit){{$post->lang == 'en' ? 'English' : 'Français'}} @else Français @endisset</option>
                <option value="en">English</option>
                </select>
            </div>

            

            @if(isset($edit))
                <button class="btn btn-primary">@lang('lang.text_Update')</button>
            @else    
                <button type="submit" class="btn btn-success">
                @lang('lang.text_Publish')
                </button>
            @endif

            </form>
        </div>
    </div>
</div>

@endsection