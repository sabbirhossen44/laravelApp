@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-md-6 m-auto">
            <div class="card">
                <div class="card-header">
                    <h3>Add New Category</h3>
                </div>
                <div class="card-body">
                    <form action="{{route('category.update', $category->id)}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Category Name</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter category name" value="{{$category->name}}"> 
                            @error('name')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="slug" class="form-label">Category Slug</label>
                            <input type="text" class="form-control" id="slug" name="slug" placeholder="Enter category slug" value="{{$category->slug}}">
                            @error('slug')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <input type="file" name="image" id="" onchange="document.getElementById('showImage').src = window.URL.createObjectURL(this.files[0])">
                        </div>
                         @error('image')
                                <strong class="text-danger">{{$message}}</strong>
                            @enderror
                        <div class="mb-3">
                            @if ($category->media_id)
                                 <img src="{{Storage::url($category->media->src)}}" class="img-fluid w-25" id="showImage" alt="">
                            @else
                                 <img src="{{asset('assets/default.jpg')}}" class="img-fluid w-25" id="showImage" alt="">
                            @endif
                        </div>
                        <button type="submit" class="btn btn-primary">Add Category</button>
                        <a href="{{route('category')}}" class="btn btn-info">Back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection