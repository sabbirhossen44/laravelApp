@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-6 ms-auto me-auto">
            <div class="card">
                <div class="card-header">
                    <h3>Add New Category</h3>
                </div>
                <div class="card-body">
                    <form action="{{route('category.store')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Category Name</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter category name">
                            @error('name')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="slug" class="form-label">Category Slug</label>
                            <input type="text" class="form-control" id="slug" name="slug" placeholder="Enter category slug">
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
                            <img src="" class="img-fluid w-25" id="showImage" alt="">
                        </div>
                        <button type="submit" class="btn btn-primary">Add Category</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection