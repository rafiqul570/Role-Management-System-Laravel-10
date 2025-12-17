@extends('layouts.admin-template')
@section('title','Create New Project')
@section('content')
<div class="container">
    <h2>Create Post</h2>
    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
        	<label class="">Category</label>
              <select class="form-control select2" name="category_id" data-placeholder="Choose one"
              data-parsley-class-handler="#slWrapper"
              data-parsley-errors-container="#slErrorContainer" required>
              <option selected="" disabled="">Select Category</option>
              @foreach($categories as $category)
              <option value="{{$category->id}}">{{$category->category_name}}</option>
              @endforeach
              </select>
        </div>

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        
        <div class="mb-3">
            <label>Description</label>
            <textarea name="short_description" class="form-control" rows="5" required></textarea>
        </div>
        <div class="mb-3">
            <label>Link Name</label>
            <input type="text" name="link_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Post Image</label>
            <input type="file" name="post_image" class="form-control">
        </div>
        <button class="btn btn-primary" style="cursor: pointer;">Submit</button>
    </form>
</div>

@endsection