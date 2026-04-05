@extends('mylayout.adminlayout')

@section('admin_dash')
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="row">
                <div class="col-12 grid-margin stretch-card">
                    <div class="card bg-dark text-white">
                        <div class="card-body">
                            <h4 class="card-title">Update Book Details</h4>

                            <form action="{{ url('/edit_book_confirm', $book->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="form-group mb-3">
                                    <label>Book Title</label>
                                    <input type="text" name="title" class="form-control text-white"
                                        value="{{ $book->title }}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Author</label>
                                    <input type="text" name="author" class="form-control text-white"
                                        value="{{ $book->author }}" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Price</label>
                                    <input type="number" name="price" class="form-control text-white"
                                        value="{{ $book->price }}">
                                </div>

                                <div class="form-group mb-3">
                                    <label>Change Category (Current: {{ $book->category }})</label>
                                    <select name="category" class="form-control text-white"
                                        style="background-color: #2A3038;">
                                        <option value="{{ $book->category }}" selected>Keep Current</option>

                                        @foreach ($category as $cat)
                                            <option value="{{ $cat->cat_title }}">{{ $cat->cat_title }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Current Cover Image</label>
                                    <br>
                                    <img src="/book_covers/{{ $book->cover_image }}" width="100" class="mb-2"
                                        style="border-radius: 5px;">
                                </div>

                                <div class="form-group mb-3">
                                    <label>Change Cover Image (Optional)</label>
                                    <input type="file" name="image" class="form-control">
                                </div>

                                <div class="form-group mb-3">
                                    <label>Change PDF File (Optional)</label>
                                    <input type="file" name="pdf" class="form-control">
                                </div>

                                <button type="submit" class="btn btn-primary mr-2">Update Now</button>
                                <a href="{{ url('/show_book') }}" class="btn btn-dark">Cancel</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
