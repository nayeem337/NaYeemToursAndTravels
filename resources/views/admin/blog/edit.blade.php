@extends('Backend.main')

@section('title')
    Blog
@endsection

@section('content')
    <style>
        body {
            background-color: #f8f9fa;
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .page-content {
            padding: 20px;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-control {
            border-radius: 8px;
            padding: 12px;
            font-size: 1rem;
            width: 100%;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #6c757d;
            box-shadow: 0 0 0 0.2rem rgba(108, 117, 125, 0.25);
        }

        .btn-primary {
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 1rem;
            transition: all 0.3s ease;
            margin: 15px 10px;
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-primary:hover {
            background-color: #5a6268;
            border-color: #545b62;
        }

        .current-image {
            margin-top: 10px;
            max-width: 200px;
            border-radius: 8px;
        }
    </style>




    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">


    {{-- <script src="{{ asset('Backend/assets/css/flatpickr.min.css') }}"></script> --}}



    <div class="page-content-wrapper">
        <div class="page-content">
            <div class="row">
                <div class="col-8 offset-2">
                    <div class="portlet light bordered">
                        <div class="portlet-title">
                            <div class="caption font-red-sunglo">
                                <i class="icon-note font-red-sunglo"></i>
                                <span class="caption-subject bold uppercase">
                                    Update Blog
                                </span>
                            </div>
                        </div>
                        <br><br>
                        <div class="portlet-body form">
                            @if (session('message'))
                                <h4 class="text-center text-success">{{ session('message') }}</h4>
                            @endif

                            <form action="{{ route('blogs.update', $blog->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                <!-- Blog Title -->
                                <div class="form-group">
                                    <label for="blogTitle">Blog Title</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                                        id="blogTitle" name="title"
                                        value="{{ isset($blog) ? $blog->title : old('title') }}"
                                        placeholder="Enter blog title" required>
                                    @error('title')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Slug -->
                                <div class="form-group">
                                    <label for="blogSlug">Slug</label>
                                    <input type="text" class="form-control @error('slug') is-invalid @enderror"
                                        id="blogSlug" name="slug" value="{{ isset($blog) ? $blog->slug : old('slug') }}"
                                        placeholder="Auto-generated slug" readonly>
                                    @error('slug')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Author -->
                                <div class="form-group">
                                    <label for="blogAuthor">Author Name</label>
                                    <input type="text" class="form-control @error('author') is-invalid @enderror"
                                        id="blogAuthor" name="author"
                                        value="{{ isset($blog) ? $blog->author : old('author') }}"
                                        placeholder="Enter author name" required>
                                    @error('author')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Publication Date -->
                                <div class="form-group">
                                    <label for="publicationDate">Publication Date</label>
                                    <input type="text"
                                        class="form-control @error('publication_date') is-invalid @enderror"
                                        id="publicationDate" name="publication_date"
                                        value="{{ isset($blog) ? $blog->publication_date : old('publication_date') }}"
                                        placeholder="Select publication date">
                                    @error('publication_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Blog Content -->
                                <div class="form-group">
                                    <label for="blogContent">Blog Content</label>
                                    <textarea class="form-control summernote @error('content') is-invalid @enderror" id="blogContent" name="content"
                                        rows="6" placeholder="Enter blog content">{{ isset($blog) ? $blog->content : old('content') }}</textarea>
                                    @error('content')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Blog Image -->
                                <div class="form-group">
                                    <label for="blogImage">Blog Image</label>
                                    <input type="file" class="form-control @error('image') is-invalid @enderror"
                                        id="blogImage" name="image" accept="image/*">
                                    @if (isset($blog) && $blog->image)
                                        <img src="{{ asset('upload/blogs/' . $blog->image) }}" alt="Blog Image"
                                            class="current-image">
                                    @endif
                                    @error('image')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary"> Update </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Flatpickr JS -->

    {{-- <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script> --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Slug generation
            const titleInput = document.getElementById('blogTitle');
            const slugInput = document.getElementById('blogSlug');

            titleInput.addEventListener('input', function() {
                slugInput.value = generateSlug(this.value);
            });

            function generateSlug(text) {
                return text.toLowerCase()
                    .replace(/\s+/g, '-') // spaces to dashes
                    .replace(/[^\w\-]+/g, '') // remove invalid chars
                    .replace(/\-\-+/g, '-') // collapse multiple dashes
                    .replace(/^-+|-+$/g, ''); // trim
            }

            // Flatpickr date picker
            flatpickr("#publicationDate", {
                dateFormat: "Y-m-d",
                allowInput: true
            });
        });
    </script>
@endsection
