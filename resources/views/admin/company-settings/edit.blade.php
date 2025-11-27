@extends('Backend.main')

@section('title')
    Company Setting
@endsection

@section('content')
    <div class="page-content-wrapper">
        <div class="page-content">
            <div class="row">
                <div class="col-6 offset-3">
                    <div class="portlet light bordered">
                        <div class="portlet-title">
                            <div class="caption font-red-sunglo">
                                <i class="icon-settings font-red-sunglo"></i>
                                <span class="caption-subject bold uppercase">
                                    Update Company Setting
                                </span>
                            </div>
                        </div>

                        <br>
                        <br>
                        <div class="portlet-body form">
                            @if (session('message'))
                                <h4 class="text-center text-success">{{ session('message') }}</h4>
                            @endif




                            <form action="{{ route('company-settings.update', $setting->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')


                                <!-- Phone -->
                                <div class="form-group">
                                    <label for="phone">Phone Number</label>
                                    <input type="text" class="form-control @error('phone_number') is-invalid @enderror"
                                        id="phone" name="phone_number"
                                        value="{{ old('phone_number', $setting->phone_number) }}"
                                        placeholder="Enter phone number">
                                    @error('phone_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email', $setting->email) }}"
                                        placeholder="Enter email">
                                    @error('email')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Logo -->
                                <div class="form-group">
                                    <label for="logo">Logo</label>
                                    <input type="file" class="form-control @error('logo') is-invalid @enderror"
                                        id="logo" name="logo" accept="image/*">
                                    <small class="form-text text-muted">Recommended size: 200px × 200px</small>
                                    @error('logo')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                    @if ($setting->logo)
                                        <p>Current logo:</p>
                                        <img src="{{ asset($setting->logo) }}" alt="Company Logo" class="current-image"
                                            height="100" width="150">
                                    @endif
                                </div>



                                <!-- Address -->
                                <div class="form-group">
                                    <label for="address">Address</label>
                                    <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3"
                                        placeholder="Enter address">{{ old('address', $setting->address) }}</textarea>
                                    @error('address')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Website -->
                                <div class="form-group">
                                    <label for="website">Website</label>
                                    <input type="text" class="form-control @error('website_link') is-invalid @enderror"
                                        id="website" name="website_link"
                                        value="{{ old('website_link', $setting->website_link) }}"
                                        placeholder="Enter Website">
                                    @error('website_link')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <hr>
                                <h5>Social Links</h5>

                                <!-- Facebook -->
                                <div class="form-group">
                                    <label for="facebook">Facebook</label>
                                    <input type="text" class="form-control @error('facebook_link') is-invalid @enderror"
                                        id="facebook" name="facebook_link"
                                        value="{{ old('facebook_link', $setting->facebook_link) }}"
                                        placeholder="Enter Facebook">
                                    @error('facebook_link')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Twitter -->
                                <div class="form-group">
                                    <label for="twitter">Twitter</label>
                                    <input type="text" class="form-control @error('twitter_link') is-invalid @enderror"
                                        id="twitter" name="twitter_link"
                                        value="{{ old('twitter_link', $setting->twitter_link) }}"
                                        placeholder="Enter Twitter">
                                    @error('twitter_link')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Instagram -->
                                <div class="form-group">
                                    <label for="instagram">Instagram</label>
                                    <input type="text" class="form-control @error('instagram_link') is-invalid @enderror"
                                        id="instagram" name="instagram_link"
                                        value="{{ old('instagram_link', $setting->instagram_link) }}"
                                        placeholder="Enter Instagram">
                                    @error('instagram_link')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- LinkedIn -->
                                <div class="form-group">
                                    <label for="linkedin">LinkedIn</label>
                                    <input type="text" class="form-control @error('linkedin_link') is-invalid @enderror"
                                        id="linkedin" name="linkedin_link"
                                        value="{{ old('linkedin_link', $setting->linkedin_link) }}"
                                        placeholder="Enter LinkedIn">
                                    @error('linkedin_link')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary">Update</button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
