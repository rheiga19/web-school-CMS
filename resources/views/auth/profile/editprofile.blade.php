@extends('backend.layouts.app')

@section('title', 'Edit Profile')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Edit Profile</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
            <div class="breadcrumb-item">Profile</div>
        </div>
    </div>

    <div class="section-body">
        <div class="row mt-sm-4">
            <div class="col-12 col-md-12 col-lg-12">
                <div class="card">
                    <form method="post" action="{{ route('profile.update') }}" class="needs-validation" novalidate="">
                        @csrf
                        @method('patch')
                        <div class="card-header">
                            <h4>Edit Profile</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-6 col-12">
                                    <label>Name</label>
                                    <input type="text" class="form-control" name="name" value="{{ old('name', Auth::user()->name) }}" required>
                                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                                </div>
                                <div class="form-group col-md-6 col-12">
                                    <label>Email</label>
                                    <input type="email" class="form-control" name="email" value="{{ old('email', Auth::user()->email) }}" required>
                                    <x-input-error class="mt-2" :messages="$errors->get('email')" />
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-right">
                            <button type="submit" class="btn btn-danger">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-12 col-md-12 col-lg-12">
                <div class="card">
                    <form method="post" action="{{ route('password.update') }}" class="needs-validation" novalidate="">
                        @csrf
                        @method('put')
                        <div class="card-header">
                            <h4>Update Password</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-12">
                                    <label>Current Password</label>
                                    <input type="password" class="form-control" name="current_password" required>
                                    <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                                </div>
                                <div class="form-group col-12">
                                    <label>New Password</label>
                                    <input type="password" class="form-control" name="password" required>
                                    <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                                </div>
                                <div class="form-group col-12">
                                    <label>Confirm Password</label>
                                    <input type="password" class="form-control" name="password_confirmation" required>
                                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-right">
                            <button type="submit" class="btn btn-danger">Update Password</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-12 col-md-12 col-lg-12">
                <div class="card card-danger">
                    <div class="card-header">
                        <h4>Delete Account</h4>
                    </div>
                    <div class="card-body">
                        <p>Once your account is deleted, all of its resources and data will be permanently deleted.</p>
                        <div class="mt-3">
                            <button class="btn btn-danger" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
                                Delete Account
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
    <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
        @csrf
        @method('delete')
        <h2 class="text-lg font-medium">Are you sure you want to delete your account?</h2>
        <p class="mt-1 text-sm text-gray-600">
            Once your account is deleted, all of its resources and data will be permanently deleted.
        </p>
        <div class="mt-6 flex justify-end">
            <x-secondary-button x-on:click="$dispatch('close')">
                Cancel
            </x-secondary-button>
            <x-danger-button class="ml-3">
                Delete Account
            </x-danger-button>
        </div>
    </form>
</x-modal>
@endsection
