@extends('layout')
@section('title', 'Liste des étudiants')
@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>@lang('lang.text_Student_List')</h2>
    <a href="{{route('students.create')}}" class="btn btn-success">
    @lang('lang.text_New_Student')
    </a>
</div>

<table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>@lang('lang.text_Name')</th>
            <th>@lang('lang.text_Email')</th>
            <th>@lang('lang.text_City')</th>
            <th width="220">@lang('lang.text_Actions')</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($students as $student)
        <tr>
            <td>{{ $student->user->name }}</td>
            <td>{{ $student->user->email }}</td>
            <td>{{ $student->city->name }}</td>
            <td class="d-flex gap-1">
                <a href="{{route('students.show', $student->id)}}" class="btn btn-info btn-sm">@lang('lang.text_See')</a>
                <a href="{{route('students.edit', $student->id)}}" class="btn btn-warning btn-sm">@lang('lang.text_Edit')</a>

                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal-{{$student->id}}"
                        >
                        @lang('lang.text_Delete')
                    </button>
            </td>
        </tr>
        <!-- Modal -->
<div class="modal fade" id="deleteModal-{{$student->id}}" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="deleteModalLabel">@lang('lang.text_Delete')</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Annuler"></button>
      </div>
      <div class="modal-body">
      @lang('lang.text_Warning') <strong>{{$student->user->name}}</strong>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">@lang('lang.text_Cancel')</button>
        
        <form action="{{ route('students.destroy', $student->id) }}" method="POST">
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

@endsection
