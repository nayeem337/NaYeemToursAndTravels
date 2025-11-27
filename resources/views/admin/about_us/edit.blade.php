@extends('Backend.main')

@section('title')
    About Us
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

        .about-container {
            padding: 20px;
            width: 100%;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            padding: 12px;
            font-size: 1rem;
            width: 100%;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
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

        .caption {
            color: #495057;
            font-weight: 600;
            margin: 20px 0;
            font-size: 1.8rem;
        }

        .current-image {
            margin-top: 10px;
            max-width: 200px;
            border-radius: 8px;
        }
    </style>

    <div class="page-content-wrapper">
        <div class="page-content">
            <div class="row">
                <div class="col-6 offset-3">
                    <div class="portlet light bordered">
                        <div class="portlet-title">
                            <div class="caption font-red-sunglo">
                                <i class="icon-settings font-red-sunglo"></i>
                                <span class="caption-subject bold uppercase">
                                    Update About Us
                                </span>
                            </div>
                        </div>
                        <div class="portlet-body form">
                            @if (session('message'))
                                <h4 class="text-center text-success">{{ session('message') }}</h4>
                            @endif

                            <form action="{{ route('about-us.update', $about->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf




                                <!-- Title -->
                                <div class="form-group">
                                    <label for="aboutTitle">Title</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                                        id="aboutTitle" name="title"
                                        value="{{ isset($about) ? $about->title : old('title') }}" placeholder="Enter title"
                                        required>
                                    @error('title')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Slug -->
                                <div class="form-group">
                                    <label for="aboutSlug">Slug</label>
                                    <input type="text" class="form-control @error('slug') is-invalid @enderror"
                                        id="aboutSlug" name="slug"
                                        value="{{ isset($about) ? $about->slug : old('slug') }}"
                                        placeholder="Auto-generated slug" readonly>
                                    @error('slug')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>


                                <!-- Image -->
                                <div class="form-group">
                                    <label for="aboutImage">Image</label>
                                    <input type="file" class="form-control @error('image') is-invalid @enderror"
                                        id="aboutImage" name="image" accept="image/*">
                                    <small class="form-text text-muted">Recommended size: 1148px × 756px</small>
                                    @error('image')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    @if (isset($about) && $about->image)
                                        <p>Current image:</p>
                                        <img src="{{ asset($about->image) }}" alt="About Image" class="current-image">
                                    @endif
                                </div>


                                <!-- Description -->
                                <div class="form-group">
                                    <label for="aboutDescription">Description</label>
                                    <textarea class="form-control summernote @error('description') is-invalid @enderror" id="aboutDescription"
                                        name="description" rows="4" placeholder="Enter description">{{ isset($about) ? $about->description : old('description') }}</textarea>
                                    @error('description')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Service Title -->
                                <div class="form-group">
                                    <label for="serviceTitle">Service Title</label>
                                    <input type="text" class="form-control @error('service_title') is-invalid @enderror"
                                        id="serviceTitle" name="service_title"
                                        value="{{ isset($about) ? $about->service_title : old('service_title') }}"
                                        placeholder="Enter service title">
                                    @error('service_title')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>


                                <!-- Service Description -->
                                <div class="form-group">
                                    <label for="serviceDescription">Service Description</label>
                                    <textarea class="form-control summernote @error('service_description') is-invalid @enderror" id="serviceDescription"
                                        name="service_description" rows="4" placeholder="Enter service description">{{ isset($about) ? $about->service_description : old('service_description') }}</textarea>
                                    @error('service_description')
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const titleInput = document.getElementById('aboutTitle');
            const slugInput = document.getElementById('aboutSlug');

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
        });
    </script>
@endsection
