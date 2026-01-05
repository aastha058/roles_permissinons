<x-app-layout>
    <x-slot name="header">
          <div class="flex justify-between ">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Permissions/Edit') }}
        </h2>
        <br>
        <a href="{{ route('permissions.index') }}" class="btn-primary">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="page-wrapper  ">
                    <form action="{{ route('permissions.update', $permission->id) }}" method="POST" class="permission-form">
                        @csrf
                        @method('POST')

                        <div class="form-group">
                            <label for="name">Name</label>
                            <input value="{{ old('name', $permission->name) }}" type="text" id="name" name="name" placeholder="Enter Name">
                            @error('name')
                                <p  style="color"class="error-message text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-submit">
                            Update
                        </button>
                    </form>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>

<style>
    .permission-form {
        background-color: #ffffff;
        padding: 20px;
        max-width: 420px;
        border-radius: 6px;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
    }

    .form-group {
        margin-bottom: 14px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        color: #4a5568;
        margin-bottom: 6px;
    }

    .form-group input {
        width: 100%;
        padding: 9px 12px;
        font-size: 14px;
        border: 1px solid #e2e8f0;
        border-radius: 5px;
    }

    .form-group input::placeholder {
        color: #a0aec0;
    }

    .form-group input:focus {
        outline: none;
        border-color: #cbd5e0;
    }

    .btn-submit {
        background-color: #2d3748;
        color: #ffffff;
        padding: 7px 18px;
        border: none;
        border-radius: 5px;
        font-size: 14px;
        cursor: pointer;
    }

    .btn-submit:hover {
        background-color: #1a202c;
    }
     .btn-primary {
        background-color: #2d3748;
        color:#ffffff;
        padding: 7px 18px;
        border: none;
        border-radius: 5px;
        font-size: 14px;
        cursor: pointer;
    }
    .btn-primary:hover {
        background-color:  #1a202c;
    }
</style>