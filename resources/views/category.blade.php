@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-8 ms-auto me-auto">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>Category List</h3>
                    <a href="{{ route('category.add') }}" class="inline-block btn btn-primary">Add New Category</a>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>SL</th>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Image</th>
                            <th>Action</th>
                        </tr>
                        @foreach ($categories as $index => $category)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->slug }}</td>
                            <td>
                                @if ($category->media_id)
                                    <img src="{{ Storage::url($category->media->src) }}" class="img-fluid" width="50" alt="{{ $category->media->src}}">
                                @else
                                    <img src="{{asset('assets/default.jpg')}}" class="img-fluid" width="50" alt="">
                                @endif
                               
                            </td>
                            <td>
                                <a href="{{ route('category.edit', $category->id) }}" class="btn btn-info">Edit</a>
                                <a href="#" class="btn btn-danger deleteConfirm">Delete</a>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection
