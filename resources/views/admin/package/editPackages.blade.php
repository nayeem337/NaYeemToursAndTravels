@extends('Backend.main')

@section('title')
    Packages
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

        .package-container {
            padding: 20px;
            width: 100%;
        }

        .form-group {
            margin-bottom: 1.5rem;
            /* Form element spacing */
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
            /* Button spacing */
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

        @media (min-width: 1200px) {
            .page-content {
                padding: 30px;
                /* More padding for large screens */
            }

            .package-container {
                padding: 25px;
            }

            .caption {
                margin: 30px 0;
                /* More margin for caption */
            }
        }

        @media (max-width: 992px) {
            .package-container {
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
            .package-container {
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
            .package-container {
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
            .package-container {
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
                                <span class="caption-subject bold uppercase">Update Package</span>
                            </div>
                        </div>
                        <div class="portlet-body form">
                            <h4 class="text-center text-success">{{ session('message') }}</h4>

                            <form action="{{ route('package.update', $package->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="form-group">
                                    <label for="categoryId">Package Category</label>
                                    <select class="" id="categoryId" name="category_id" required>
                                        <option value="" disabled {{ !isset($package) ? 'selected' : '' }}>Select a
                                            category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ isset($package) && $package->category_id == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="packageName">Package Name</label>
                                    <input type="text" class="form-control" id="packageName" name="name"
                                        value="{{ isset($package) ? $package->name : old('name') }}"
                                        placeholder="Enter package name" required>
                                </div>

                                <div class="form-group">
                                    <label for="packageSlug">Slug</label>
                                    <input type="text" class="form-control" id="packageSlug" name="slug"
                                        value="{{ isset($package) ? $package->slug : old('slug') }}"
                                        placeholder="Auto-generated slug" readonly>
                                </div>

                                <div class="form-group">
                                    <label for="packageTitle">Title</label>
                                    <input type="text" class="form-control" id="packageTitle" name="title"
                                        value="{{ isset($package) ? $package->title : old('title') }}"
                                        placeholder="Enter package title" required>
                                </div>

                                <div class="form-group">
                                    <label for="packageDuration">Package Duration</label>
                                    <input type="text" class="form-control" id="packageDuration" name="duration"
                                        value="{{ isset($package) ? $package->duration : old('duration') }}"
                                        placeholder="Enter package duration (e.g., 3 days)" required>
                                </div>

                                <div class="form-group">
                                    <label for="packagePrice">Package Price</label>
                                    <input type="number" step="0.01" class="form-control" id="packagePrice"
                                        name="price" value="{{ isset($package) ? $package->price : old('price') }}"
                                        placeholder="Enter package price" required>
                                </div>

                                <div class="form-group">
                                    <label for="discount">Discount</label>
                                    <input type="number" step="0.01" class="form-control" id="discount" name="discount"
                                        value="{{ isset($package) ? $package->discount : old('discount') }}"
                                        placeholder="Enter discount amount (if any)">
                                </div>

                                <div class="form-group">
                                    <label for="hotelName">Hotel Name</label>
                                    <input type="text" class="form-control" id="hotelName" name="hotel_name"
                                        value="{{ isset($package) ? $package->hotel_name : old('hotel_name') }}"
                                        placeholder="Enter hotel name">
                                </div>

                                <div class="form-group">
                                    <label for="facilities">Facilities</label>
                                    <textarea class="form-control" id="facilities" name="facilities" rows="4" placeholder="Enter facilities">{{ isset($package) ? $package->facilities : old('facilities') }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label for="shortDescription">Short Description</label>
                                    <textarea class="form-control" id="shortDescription" name="short_description" rows="4"
                                        placeholder="Enter short description">{{ isset($package) ? $package->short_description : old('short_description') }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label for="longDescription">Long Description</label>
                                    <textarea class="form-control summernote" id="longDescription" name="long_description" rows="6"
                                        placeholder="Enter long description">{{ isset($package) ? $package->long_description : old('long_description') }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label for="iconicPhoto">Iconic Photo</label>
                                    <small class="form-text text-muted">Recommended size: 900px width × 610px
                                        height</small>
                                    <input type="file" class="form-control" id="iconicPhoto" name="iconic_photo"
                                        accept="image/*">

                                    @if (isset($package) && $package->iconic_photo)
                                        <p>Current image: {{ $package->iconic_photo }}</p>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label for="packageCoverImage">Package Cover Image</label>
                                    <small class="form-text text-muted">Recommended size: 1148px width × 756px
                                        height</small>
                                    <input type="file" class="form-control" id="packageCoverImage" name="cover_image"
                                        accept="image/*">
                                    @if (isset($package) && $package->cover_image)
                                        <p>Current image: {{ $package->cover_image }}</p>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label for="otherImage1">Other Image 1</label>
                                    <small class="form-text text-muted">Recommended size: 1148px width × 756px
                                        height</small>
                                    <input type="file" class="form-control" id="otherImage1" name="other_image_1"
                                        accept="image/*">
                                    @if (isset($package) && $package->other_image_1)
                                        <p>Current image: {{ $package->other_image_1 }}</p>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label for="otherImage2">Other Image 2</label>
                                    <small class="form-text text-muted">Recommended size: 1148px width × 756px
                                        height</small>
                                    <input type="file" class="form-control" id="otherImage2" name="other_image_2"
                                        accept="image/*">
                                    @if (isset($package) && $package->other_image_2)
                                        <p>Current image: {{ $package->other_image_2 }}</p>
                                    @endif
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    {{ isset($package) ? 'Update' : 'Save' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const packageInput = document.getElementById('packageName');
            const slugInput = document.getElementById('packageSlug');

            // Auto-generate slug for add form
            packageInput.addEventListener('input', function() {
                slugInput.value = generateSlug(this.value);
            });

            packageInput.addEventListener('change', function() {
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
