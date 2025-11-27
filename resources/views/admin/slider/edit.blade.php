@extends('Backend.main')

@section('title')
    Slider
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

        .slider-container {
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

        .form-control[readonly] {
            background: #e9ecef;
            cursor: not-allowed;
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

        .portlet {
            margin-bottom: 20px;
        }

        .current-image {
            margin-top: 10px;
            max-width: 200px;
            border-radius: 8px;
        }

        @media (min-width: 1200px) {
            .page-content {
                padding: 30px;
            }

            .slider-container {
                padding: 25px;
            }

            .caption {
                margin: 30px 0;
            }
        }

        @media (max-width: 992px) {
            .slider-container {
                padding: 15px;
            }

            .form-control,
            .form-select {
                padding: 10px;
                font-size: 0.95rem;
            }

            .btn-primary {
                padding: 8px 15px;
                font-size: 0.95rem;
            }

            .caption {
                font-size: 1.6rem;
            }
        }

        @media (max-width: 768px) {
            .slider-container {
                padding: 12px;
            }

            .form-control,
            .form-select {
                padding: 9px;
                font-size: 0.9rem;
            }

            .btn-primary {
                padding: 7px 12px;
                font-size: 0.9rem;
            }

            .caption {
                font-size: 1.4rem;
            }
        }

        @media (max-width: 576px) {
            .slider-container {
                padding: 10px;
            }

            .form-control,
            .form-select {
                padding: 8px;
                font-size: 0.85rem;
            }

            .btn-primary {
                padding: 6px 10px;
                font-size: 0.85rem;
            }

            .caption {
                font-size: 1.3rem;
            }
        }

        @media (max-width: 360px) {
            .slider-container {
                padding: 8px;
            }

            .form-control,
            .form-select {
                padding: 6px;
                font-size: 0.8rem;
            }

            .btn-primary {
                padding: 5px 8px;
                font-size: 0.8rem;
            }

            .caption {
                font-size: 1.2rem;
            }
        }
    </style>

    <div class="page-content-wrapper">
        <div class="page-content">
            <div class="row">
                <!-- Form Column -->
                <div class="col-6 offset-3">
                    <div class="portlet light bordered">
                        <div class="portlet-title">
                            <div class="caption font-red-sunglo">
                                <i class="icon-settings font-red-sunglo"></i>
                                <span
                                    class="caption-subject bold uppercase">{{ isset($slider) ? 'Edit Slider' : 'Add Slider' }}</span>
                            </div>
                        </div>
                        <div class="portlet-body form">
                            @if (session('message'))
                                <h4 class="text-center text-success">{{ session('message') }}</h4>
                            @endif

                            <form action="{{ route('slider.update', $slider->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf


                                <div class="form-group">
                                    <label for="sliderTitle">Title</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                                        id="sliderTitle" name="title"
                                        value="{{ isset($slider) ? $slider->title : old('title') }}"
                                        placeholder="Enter slider title" required>
                                    @error('title')
                                        <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="sliderSlug">Slug</label>
                                    <input type="text" class="form-control @error('slug') is-invalid @enderror"
                                        id="sliderSlug" name="slug"
                                        value="{{ isset($slider) ? $slider->slug : old('slug') }}"
                                        placeholder="Auto-generated slug" readonly>
                                    @error('slug')
                                        <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="shortDescription">Short Description</label>
                                    <textarea class="form-control @error('short_description') is-invalid @enderror" id="shortDescription"
                                        name="short_description" rows="4" placeholder="Enter short description">{{ isset($slider) ? $slider->short_description : old('short_description') }}</textarea>
                                    @error('short_description')
                                        <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="sliderImage">Image</label>
                                    <input type="file" class="form-control @error('image') is-invalid @enderror"
                                        id="sliderImage" name="image" accept="image/*">
                                    <small class="form-text text-muted mb-2" style="display:block; margin-bottom:8px;">
                                        Recommended size: 1148px width × 756px height
                                    </small>
                                    @error('image')
                                        <span class="invalid-feedback" role="alert">{{ $message }}</span>
                                    @enderror

                                    @if (isset($slider) && $slider->image)
                                        <p style="margin-top:5px;">Current image:</p>
                                        <img src="{{ asset($slider->image) }}" alt="Current Slider Image"
                                            class="current-image" height="150" width="300">
                                    @endif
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
            const sliderInput = document.getElementById('sliderTitle');
            const slugInput = document.getElementById('sliderSlug');

            // Auto-generate slug for add form
            sliderInput.addEventListener('input', function() {
                slugInput.value = generateSlug(this.value);
            });

            sliderInput.addEventListener('change', function() {
                if (!this.value) {
                    slugInput.value = '';
                }
            });

            // Generate slug function
            function generateSlug(text) {
                return text.toLowerCase()
                    .replace(/\s+/g, '-')
                    .replace(/[^\w\-]+/g, '')
                    .replace(/\-\-+/g, '-')
                    .replace(/^-+|-+$/g, '');
            }
        });
    </script>
@endsection
